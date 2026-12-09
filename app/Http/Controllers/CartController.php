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
     * Tampilkan halaman keranjang belanja (mendukung tamu & akun login)
     */
    public function index()
    {
        $cart = $this->resolveCurrentCart();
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
     * Tambahkan buku/produk ke keranjang belanja (tamu lewat session, akun login lewat DB)
     */
    public function add(Request $request)
    {
        $productId = (int) $request->input('product_id');
        $quantity = max(1, (int) $request->input('quantity', 1));

        $product = Product::published()->findOrFail($productId);

        if ($product->hasNovelSeries()) {
            $msg = 'Silakan pilih varian/seri novel terlebih dahulu pada halaman detail produk.';
            return $this->cartErrorResponse($request, $msg, 422);
        }

        if ((int) $product->price <= 0) {
            $msg = "Maaf, produk \"{$product->title}\" belum memiliki harga aktif dan belum dapat dibeli.";
            return $this->cartErrorResponse($request, $msg, 422);
        }

        if (Auth::guard('web')->check()) {
            $userId = Auth::guard('web')->id();
            $cartItem = CartItem::firstOrNew([
                'user_id' => $userId,
                'product_id' => $productId,
            ]);

            $desiredQty = ($cartItem->exists ? $cartItem->quantity : 0) + $quantity;
            $stockError = $this->validateProductStock($product, $desiredQty);
            if ($stockError !== null) {
                return $this->cartErrorResponse($request, $stockError, 422);
            }

            $cartItem->quantity = $desiredQty;
            $cartItem->save();

            $cart = $this->getUserCartArray($userId);
        } else {
            $cart = $this->resolveSessionCart();
            $existingQty = (int) ($cart[$productId]['quantity'] ?? 0);
            $desiredQty = $existingQty + $quantity;
            $stockError = $this->validateProductStock($product, $desiredQty);
            if ($stockError !== null) {
                return $this->cartErrorResponse($request, $stockError, 422);
            }

            $cart[$productId] = $product->toCartItemArray($desiredQty);
        }

        session()->put('cart', $cart);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan ke keranjang belanja!',
                'cart_count' => array_sum(array_column($cart, 'quantity')),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang belanja!');
    }

    /**
     * Perbarui jumlah item di keranjang
     */
    public function update(Request $request)
    {
        $productId = (int) $request->input('product_id');
        $quantity = (int) $request->input('quantity', 1);

        if ($quantity > 0) {
            $product = Product::published()->findOrFail($productId);
            if ((int) $product->price <= 0) {
                return redirect()->route('cart.index')->with('error', "Produk \"{$product->title}\" belum memiliki harga aktif dan telah dikeluarkan dari keranjang.");
            }
            $stockError = $this->validateProductStock($product, $quantity);
            if ($stockError !== null) {
                return redirect()->route('cart.index')->with('error', $stockError);
            }

            if (Auth::guard('web')->check()) {
                CartItem::updateOrCreate(
                    ['user_id' => Auth::guard('web')->id(), 'product_id' => $productId],
                    ['quantity' => $quantity]
                );
                $cart = $this->getUserCartArray(Auth::guard('web')->id());
            } else {
                $cart = $this->resolveSessionCart();
                $cart[$productId] = $product->toCartItemArray($quantity);
            }
        } else {
            if (Auth::guard('web')->check()) {
                CartItem::where('user_id', Auth::guard('web')->id())->where('product_id', $productId)->delete();
                $cart = $this->getUserCartArray(Auth::guard('web')->id());
            } else {
                $cart = $this->resolveSessionCart();
                unset($cart[$productId]);
            }
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Keranjang belanja berhasil diperbarui.');
    }

    /**
     * Hapus item dari keranjang
     */
    public function remove(int $id)
    {
        if (Auth::guard('web')->check()) {
            $userId = Auth::guard('web')->id();
            CartItem::where('user_id', $userId)->where('product_id', $id)->delete();
            $cart = $this->getUserCartArray($userId);
        } else {
            $cart = $this->resolveSessionCart();
            unset($cart[$id]);
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    /**
     * Kosongkan seluruh isi keranjang belanja
     */
    public function clear()
    {
        if (Auth::guard('web')->check()) {
            CartItem::where('user_id', Auth::guard('web')->id())->delete();
        }
        session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'Keranjang belanja Anda telah dikosongkan.');
    }

    private function resolveCurrentCart(): array
    {
        if (Auth::guard('web')->check()) {
            $cart = $this->getUserCartArray(Auth::guard('web')->id());
            session()->put('cart', $cart);
            return $cart;
        }

        $cart = $this->resolveSessionCart();
        session()->put('cart', $cart);
        return $cart;
    }

    private function resolveSessionCart(): array
    {
        $rawCart = session()->get('cart', []);
        if (empty($rawCart)) {
            return [];
        }

        $with = \Illuminate\Support\Facades\Schema::hasTable('bundle_items') ? ['bundleItems.product'] : [];
        $products = Product::published()->with($with)->whereIn('id', array_keys($rawCart))->get()->keyBy('id');
        $cleanCart = [];

        foreach ($rawCart as $prodId => $item) {
            $product = $products->get((int) $prodId);
            if (!$product || (int) $product->price <= 0) {
                continue;
            }
            $cleanCart[$product->id] = $product->toCartItemArray(max(1, (int) ($item['quantity'] ?? 1)));
        }

        return $cleanCart;
    }

    private function getUserCartArray(int $userId): array
    {
        $with = \Illuminate\Support\Facades\Schema::hasTable('bundle_items')
            ? ['product.bundleItems.product']
            : ['product'];
        $items = CartItem::with($with)->where('user_id', $userId)->get();
        $cart = [];

        foreach ($items as $item) {
            if (!$item->product || !($item->product->is_published ?? true) || (int) $item->product->price <= 0) {
                continue;
            }
            $cart[$item->product->id] = $item->product->toCartItemArray((int) $item->quantity);
        }

        return $cart;
    }

    private function cartErrorResponse(Request $request, string $message, int $status = 422)
    {
        if ($request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], $status);
        }

        return back()->with('error', $message);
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
