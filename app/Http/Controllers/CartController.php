<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Tampilkan halaman keranjang belanja
     */
    public function index()
    {
        if (!Auth::guard('web')->check()) {
            return redirect()->route('login')->with('warning', 'Silakan masuk ke akun Anda terlebih dahulu untuk melihat keranjang belanja.');
        }

        $cart = $this->getUserCartArray(Auth::guard('web')->id());
        $subtotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $appliedCoupon = session()->get('applied_coupon', null);
        $discountAmount = 0;
        if ($appliedCoupon) {
            $couponModel = Coupon::where('code', $appliedCoupon['code'])->first();
            if ($couponModel && $couponModel->checkValidity($subtotal, 0)['valid']) {
                $discountAmount = $couponModel->calculateDiscount($subtotal, 0);
            } else {
                session()->forget('applied_coupon');
                $appliedCoupon = null;
            }
        }
        $availableCoupons = Coupon::public()->get();

        return view('cart.index', compact('cart', 'subtotal', 'appliedCoupon', 'discountAmount', 'availableCoupons'));
    }

    /**
     * Tambahkan buku/produk ke keranjang belanja akun customer
     */
    public function add(Request $request)
    {
        if (!Auth::guard('web')->check()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'redirect' => route('login'),
                    'message' => 'Silakan masuk ke akun Anda terlebih dahulu untuk berbelanja.',
                ], 401);
            }

            session()->put('url.intended', url()->previous());
            return redirect()->route('login')->with('warning', 'Silakan masuk ke akun Anda terlebih dahulu untuk menambahkan produk ke keranjang belanja.');
        }

        $productId = (int) $request->input('product_id');
        $quantity = max(1, (int) $request->input('quantity', 1));

        $product = Product::findOrFail($productId);
        $userId = Auth::guard('web')->id();

        // Cari atau buat item keranjang akun ini
        $cartItem = CartItem::firstOrNew([
            'user_id' => $userId,
            'product_id' => $productId,
        ]);

        $desiredQty = ($cartItem->exists ? $cartItem->quantity : 0) + $quantity;
        $stockError = $this->validateProductStock($product, $desiredQty);
        if ($stockError !== null) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $stockError,
                ], 422);
            }

            return back()->with('error', $stockError);
        }

        $cartItem->quantity = $desiredQty;
        $cartItem->save();

        $cart = $this->getUserCartArray($userId);
        session()->put('cart', $cart);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan ke keranjang akun Anda!',
                'cart_count' => array_sum(array_column($cart, 'quantity')),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang akun Anda!');
    }

    /**
     * Perbarui jumlah item di keranjang
     */
    public function update(Request $request)
    {
        if (!Auth::guard('web')->check()) {
            return redirect()->route('login');
        }

        $productId = (int) $request->input('product_id');
        $quantity = (int) $request->input('quantity', 1);
        $userId = Auth::guard('web')->id();

        if ($quantity > 0) {
            $product = Product::findOrFail($productId);
            $stockError = $this->validateProductStock($product, $quantity);
            if ($stockError !== null) {
                return redirect()->route('cart.index')->with('error', $stockError);
            }

            CartItem::updateOrCreate(
                ['user_id' => $userId, 'product_id' => $productId],
                ['quantity' => $quantity]
            );
        } else {
            CartItem::where('user_id', $userId)->where('product_id', $productId)->delete();
        }

        $cart = $this->getUserCartArray($userId);
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Keranjang belanja berhasil diperbarui.');
    }

    /**
     * Hapus item dari keranjang
     */
    public function remove(int $id)
    {
        if (!Auth::guard('web')->check()) {
            return redirect()->route('login');
        }

        $userId = Auth::guard('web')->id();
        CartItem::where('user_id', $userId)->where('product_id', $id)->delete();

        $cart = $this->getUserCartArray($userId);
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    /**
     * Kosongkan seluruh isi keranjang belanja akun ini
     */
    public function clear()
    {
        if (!Auth::guard('web')->check()) {
            return redirect()->route('login');
        }

        $userId = Auth::guard('web')->id();
        CartItem::where('user_id', $userId)->delete();
        session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'Keranjang belanja Anda telah dikosongkan.');
    }

    /**
     * Helper untuk mengambil array keranjang belanja dari database
     */
    private function getUserCartArray(int $userId): array
    {
        $with = \Illuminate\Support\Facades\Schema::hasTable('bundle_items')
            ? ['product.bundleItems.product']
            : ['product'];
        $items = CartItem::with($with)->where('user_id', $userId)->get();
        $cart = [];

        foreach ($items as $item) {
            if (!$item->product) continue;
            $cart[$item->product->id] = $item->product->toCartItemArray((int) $item->quantity);
        }

        return $cart;
    }

    private function validateProductStock(Product $product, int $desiredQty): ?string
    {
        if ($product->category === 'ebook' || $product->is_preorder) {
            return null;
        }

        $available = (int) $product->stock;
        if ($available <= 0) {
            return "Maaf, stok \"{$product->title}\" saat ini sedang habis.";
        }

        if ($desiredQty > $available) {
            return "Maaf, stok \"{$product->title}\" hanya tersisa {$available} unit.";
        }

        return null;
    }
}
