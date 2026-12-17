<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\DuitkuService;
use App\Services\OrderMailService;
use App\Services\ShippingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index(ShippingService $shippingService)
    {
        if (!Auth::guard('web')->check()) {
            return redirect()->guest(route('login'))
                ->with('warning', 'Untuk melakukan checkout, silakan masuk ke akun Anda atau daftar akun baru terlebih dahulu.');
        }

        $userId = Auth::guard('web')->id();
        $cart = [];

        if ($userId) {
            $with = \Illuminate\Support\Facades\Schema::hasTable('bundle_items')
                ? ['product.bundleItems.product']
                : ['product'];
            $dbCartItems = CartItem::with($with)->where('user_id', $userId)->get();
            foreach ($dbCartItems as $item) {
                if (!$item->product) continue;
                $cart[$item->product->id] = $item->product->toCartItemArray((int) $item->quantity);
            }
        }

        if (empty($cart)) {
            $cart = session()->get('cart', []);
        }

        if (empty($cart)) {
            return redirect()->route('novels.index')->with('warning', 'Keranjang belanja Anda masih kosong.');
        }

        // Pre-validate published status, price > 0, and stock availability before rendering checkout
        foreach ($cart as $itemKey => $item) {
            $prodCheck = Product::published()->find($item['id']);
            if (!$prodCheck || (int) $prodCheck->price <= 0) {
                return redirect()->route('cart.index')->with('error', "Produk \"{$item['title']}\" belum tersedia untuk checkout.");
            }
            if ($prodCheck->category !== 'ebook' && !$prodCheck->is_preorder && (int) $prodCheck->stock < (int) $item['quantity']) {
                $avail = max(0, (int) $prodCheck->stock);
                $msg = $avail === 0
                    ? "Maaf, stok \"{$prodCheck->title}\" baru saja habis. Silakan hapus dari keranjang."
                    : "Maaf, stok \"{$prodCheck->title}\" hanya tersisa {$avail} unit. Silakan kurangi jumlah di keranjang.";
                return redirect()->route('cart.index')->with('error', $msg);
            }
            $cart[$itemKey]['is_preorder'] = (bool) $prodCheck->is_preorder;
            $cart[$itemKey]['preorder_estimate'] = $prodCheck->preorder_estimate;
        }

        $subtotal = 0;
        $totalWeight = 0;
        $hasPhysicalItems = false;
        $hasDigitalItems = false;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $itemIsPhysical = array_key_exists('has_physical', $item)
                ? (bool) $item['has_physical']
                : in_array($item['category'] ?? '', ['novel', 'merchandise'], true);

            if ($itemIsPhysical) {
                $hasPhysicalItems = true;
                $totalWeight += ($item['weight_grams'] ?? 350) * $item['quantity'];
            } else {
                $hasDigitalItems = true;
            }
        }

        $weightInKg = (int) ceil(max(1000, $totalWeight) / 1000);
        $billingWeight = $weightInKg * 1000;
        $originDesc = $shippingService->getOriginDescription();
        $isLiveApi = $shippingService->isApiKeySet();

        // Provinces and Cities dictionary
        $provincesAndCities = $hasPhysicalItems ? $shippingService->getProvincesAndCities() : [];
        $defaultDestinationId = 26022; // Cinere, Kota Depok
        $initialCourierRates = $hasPhysicalItems ? $shippingService->calculateCost($defaultDestinationId, $billingWeight) : [];

        // Coupon Handling
        $appliedCoupon = session()->get('applied_coupon', null);
        $discountAmount = 0;
        if ($appliedCoupon) {
            $couponModel = Coupon::where('code', $appliedCoupon['code'])->first();
            if ($couponModel) {
                $check = $couponModel->checkValidity($subtotal, 0);
                if ($couponModel->type === 'shipping' && !$hasPhysicalItems) {
                    session()->forget('applied_coupon');
                    $appliedCoupon = null;
                } elseif (!$check['valid'] && $couponModel->type !== 'shipping') {
                    session()->forget('applied_coupon');
                    $appliedCoupon = null;
                } else {
                    $discountAmount = $couponModel->calculateDiscount($subtotal, 0);
                    $appliedCoupon['discount_amount'] = $discountAmount;
                    session()->put('applied_coupon', $appliedCoupon);
                }
            } else {
                session()->forget('applied_coupon');
                $appliedCoupon = null;
            }
        }

        $availableCoupons = Coupon::public()->get();

        return view('checkout.index', compact(
            'cart',
            'subtotal',
            'totalWeight',
            'weightInKg',
            'hasPhysicalItems',
            'hasDigitalItems',
            'originDesc',
            'isLiveApi',
            'provincesAndCities',
            'initialCourierRates',
            'appliedCoupon',
            'discountAmount',
            'availableCoupons'
        ));
    }

    /**
     * AJAX endpoint: Calculate real-time shipping costs based on destination ID and cart weight
     */
    public function calculateShipping(Request $request, ShippingService $shippingService)
    {
        $destinationId = (int) $request->input('destination_id');
        $province = $request->input('province');
        $city = $request->input('city');

        if (!$destinationId && empty($province)) {
            return response()->json(['error' => 'Destination required'], 422);
        }

        $totalWeight = 0;
        if (Auth::guard('web')->check()) {
            $with = \Illuminate\Support\Facades\Schema::hasTable('bundle_items')
                ? ['product.bundleItems.product']
                : ['product'];
            $dbItems = CartItem::with($with)->where('user_id', Auth::guard('web')->id())->get();
            foreach ($dbItems as $item) {
                if ($item->product && $item->product->hasPhysicalContent()) {
                    $cartItem = $item->product->toCartItemArray((int) $item->quantity);
                    $totalWeight += ($cartItem['weight_grams'] ?? 350) * $item->quantity;
                }
            }
        }

        if ($totalWeight === 0) {
            $cart = session()->get('cart', []);
            foreach ($cart as $item) {
                $itemIsPhysical = array_key_exists('has_physical', $item)
                    ? (bool) $item['has_physical']
                    : in_array($item['category'] ?? '', ['novel', 'merchandise'], true);
                if ($itemIsPhysical) {
                    $totalWeight += ($item['weight_grams'] ?? 350) * ($item['quantity'] ?? 1);
                }
            }
        }

        $weightInKg = (int) ceil(max(1000, $totalWeight) / 1000);
        $billingWeight = $weightInKg * 1000;
        $rates = $shippingService->calculateCost($destinationId, $billingWeight, $province, $city);

        return response()->json([
            'weight_grams' => $totalWeight,
            'weight_kg' => $weightInKg,
            'rates' => $rates,
            'is_live_api' => $shippingService->isApiKeySet(),
        ]);
    }

    public function store(Request $request, DuitkuService $duitkuService, ShippingService $shippingService)
    {
        if (!Auth::guard('web')->check()) {
            return redirect()->guest(route('login'))
                ->with('warning', 'Untuk melakukan checkout, silakan masuk ke akun Anda atau daftar akun baru terlebih dahulu.');
        }

        $userId = Auth::guard('web')->id();
        $cart = [];

        if ($userId) {
            $with = \Illuminate\Support\Facades\Schema::hasTable('bundle_items')
                ? ['product.bundleItems.product']
                : ['product'];
            $dbCartItems = CartItem::with($with)->where('user_id', $userId)->get();
            foreach ($dbCartItems as $item) {
                if (!$item->product) continue;
                $cart[$item->product->id] = $item->product->toCartItemArray((int) $item->quantity);
            }
        }

        if (empty($cart)) {
            $cart = session()->get('cart', []);
        }

        if (empty($cart)) {
            return redirect()->route('novels.index')->with('warning', 'Keranjang belanja Anda kosong.');
        }

        $subtotal = 0;
        $totalWeight = 0;
        $hasPhysicalItems = false;
        $hasDigitalItems = false;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $itemIsPhysical = array_key_exists('has_physical', $item)
                ? (bool) $item['has_physical']
                : in_array($item['category'] ?? '', ['novel', 'merchandise'], true);
            if ($itemIsPhysical) {
                $hasPhysicalItems = true;
                $totalWeight += ($item['weight_grams'] ?? 350) * max(1, (int) ($item['quantity'] ?? 1));
            } else {
                $hasDigitalItems = true;
            }
        }

        // Base validation for essential customer data
        $rules = [
            'customer_name' => 'required|string|max:100',
            'customer_email' => 'required|email|max:100',
            'customer_phone' => 'required|string|max:25',
            'payment_method' => 'required|string',
        ];

        // Address & courier are ONLY required if there are physical items
        if ($hasPhysicalItems) {
            $rules['shipping_address'] = 'required|string|max:500';
            $rules['province'] = 'required|string|max:100';
            $rules['city'] = 'required|string|max:100';
            $rules['district'] = 'nullable|string|max:100';
            $rules['postal_code'] = 'required|string|max:10';
            $rules['courier'] = 'required|string';
        }

        $request->validate($rules);

        $prov = trim((string) $request->input('province', ''));
        $rawCity = trim((string) $request->input('city', ''));
        $cityParts = explode('|', $rawCity);
        $cityName = count($cityParts) > 1 ? trim($cityParts[1]) : $rawCity;
        $dist = trim((string) $request->input('district', ''));
        $fullLocation = $dist ? "{$cityName}, {$prov} (Kec. {$dist})" : "{$cityName}, {$prov}";

        $courierName = 'Digital Delivery (Email Langsung)';
        $shippingCost = 0;

        if ($hasPhysicalItems) {
            $selectedCourier = trim((string) $request->input('courier', ''));
            $destinationId = (count($cityParts) > 1 && is_numeric($cityParts[0]))
                ? (int) $cityParts[0]
                : (int) $request->input('destination_id', 0);
            if ($destinationId <= 0) {
                $destinationId = $shippingService->resolveDestinationId($prov, $cityName);
            }

            $weightInKg = (int) ceil(max(1000, $totalWeight) / 1000);
            $billingWeight = $weightInKg * 1000;
            $rates = $shippingService->calculateCost($destinationId, $billingWeight, $prov, $cityName);

            // Verifikasi tarif kurir di sisi server agar ongkos kirim tidak dapat dimanipulasi dari klien
            $matchedRate = collect($rates)->first(fn ($rate) => ($rate['name'] ?? '') === $selectedCourier);
            if (!$matchedRate) {
                $selectedPrefix = trim(explode('—', $selectedCourier)[0]);
                if ($selectedPrefix !== '') {
                    $matchedRate = collect($rates)->first(
                        fn ($rate) => str_starts_with((string) ($rate['name'] ?? ''), $selectedPrefix)
                    );
                }
            }

            if (!$matchedRate) {
                return back()->withInput()->withErrors([
                    'courier' => 'Pilihan kurir pengiriman tidak valid. Silakan pilih ulang layanan kurir yang tersedia.',
                ]);
            }

            $courierName = (string) $matchedRate['name'];
            $shippingCost = max(0, (int) ($matchedRate['cost'] ?? 0));
        }

        try {
            $order = DB::transaction(function () use ($request, $cart, $hasPhysicalItems, $courierName, $shippingCost, $userId, $fullLocation) {
                $lockedProducts = [];
                $computedSubtotal = 0;
                foreach ($cart as $item) {
                    $product = Product::where('id', $item['id'])->lockForUpdate()->first();
                    if (!$product || !($product->is_published ?? true)) {
                        throw new \RuntimeException("Produk \"{$item['title']}\" sudah tidak tersedia.");
                    }

                    if ((int) $product->price <= 0) {
                        throw new \RuntimeException("Maaf, produk \"{$product->title}\" belum memiliki harga aktif dan tidak dapat di-checkout.");
                    }

                    $qty = max(1, (int) $item['quantity']);
                    if ($product->category !== 'ebook' && !$product->is_preorder && (int) $product->stock < $qty) {
                        $avail = max(0, (int) $product->stock);
                        $msg = $avail === 0
                            ? "Maaf, stok \"{$product->title}\" baru saja habis. Silakan perbarui keranjang Anda."
                            : "Maaf, stok \"{$product->title}\" hanya tersisa {$avail} unit. Silakan kurangi jumlah di keranjang.";
                        throw new \RuntimeException($msg);
                    }

                    $lockedProducts[$item['id']] = $product;
                    $computedSubtotal += ((int) $product->price) * $qty;
                }

                $subtotal = $computedSubtotal;

                // Hitung diskon voucher dari sesi jika ada
                $appliedCoupon = session()->get('applied_coupon', null);
                $couponCode = null;
                $discountAmount = 0;

                if ($appliedCoupon) {
                    $couponModel = Coupon::where('code', $appliedCoupon['code'])->lockForUpdate()->first();
                    if ($couponModel && $couponModel->checkValidity($subtotal, $shippingCost)['valid']) {
                        $couponCode = $couponModel->code;
                        $discountAmount = $couponModel->calculateDiscount($subtotal, $shippingCost);
                        $couponModel->increment('usage_count');
                    }
                }

                $totalAmount = max(0, ($subtotal + $shippingCost) - $discountAmount);
                $orderNumber = 'BV-' . date('Ymd') . '-' . strtoupper(Str::random(5));

                $order = Order::create([
                    'user_id' => $userId,
                    'order_number' => $orderNumber,
                    'customer_name' => $request->input('customer_name'),
                    'customer_email' => $request->input('customer_email'),
                    'customer_phone' => $request->input('customer_phone'),
                    'shipping_address' => $hasPhysicalItems
                        ? $request->input('shipping_address')
                        : 'Pengiriman Digital (Akses dikirim via Email & WhatsApp)',
                    'city' => $hasPhysicalItems ? $fullLocation : 'Online / Digital Delivery',
                    'postal_code' => $hasPhysicalItems ? $request->input('postal_code') : '-',
                    'courier' => $courierName,
                    'coupon_code' => $couponCode,
                    'discount_amount' => $discountAmount,
                    'shipping_cost' => $shippingCost,
                    'subtotal' => $subtotal,
                    'total_amount' => $totalAmount,
                    'payment_method' => $request->input('payment_method', 'Duitku Payment Gateway (QRIS / VA / E-Wallet)'),
                    'payment_status' => 'pending',
                    'order_status' => 'pending',
                    'tracking_number' => $hasPhysicalItems ? $orderNumber : 'DIGITAL-ACCESS',
                    'digital_delivered' => false,
                    'notes' => $request->input('notes'),
                ]);

                foreach ($cart as $item) {
                    $product = $lockedProducts[$item['id']] ?? null;
                    $qty = max(1, (int) $item['quantity']);
                    $accessUrl = null;
                    if ($product) {
                        if ($product->category === 'ebook') {
                            $accessUrl = $product->digital_file_url;
                        } elseif ($product->category === 'bundle') {
                            $bundleEbook = $product->getBundleEbooks()->first(fn ($eb) => !empty($eb->digital_file_url));
                            $accessUrl = $bundleEbook?->digital_file_url;
                        }
                    }

                    $linePrice = $product ? (int) $product->price : (int) $item['price'];

                    $itemCategory = $product ? $product->category : ($item['category'] ?? 'novel');

                    $orderItemData = [
                        'order_id' => $order->id,
                        'product_id' => $item['id'],
                        'product_title' => $product ? $product->title : $item['title'],
                        'category' => $itemCategory,
                        'price' => $linePrice,
                        'quantity' => $qty,
                        'subtotal' => $linePrice * $qty,
                        'digital_access_url' => $accessUrl,
                    ];

                    if (!\Illuminate\Support\Facades\Schema::hasColumn('order_items', 'category')) {
                        unset($orderItemData['category']);
                    }

                    OrderItem::create($orderItemData);

                    // Deduct stock safely if physical (never allow negative stock)
                    if ($product && $product->category !== 'ebook') {
                        $deduct = min($qty, max(0, (int) $product->stock));
                        if ($deduct > 0) {
                            $product->decrement('stock', $deduct);
                        }
                    }
                }

                return $order;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        // Generate Invoice Reference via Duitku POP
        $invoice = $duitkuService->createInvoice($order);
        $order->update(['snap_token' => $invoice['reference'] ?? null]);

        if ($userId) {
            CartItem::where('user_id', $userId)->delete();
        } else {
            $guestOrders = session()->get('guest_order_numbers', []);
            if (!in_array($order->order_number, $guestOrders, true)) {
                $guestOrders[] = $order->order_number;
                session()->put('guest_order_numbers', $guestOrders);
            }
        }
        session()->forget('cart');
        session()->forget('applied_coupon');

        OrderMailService::sendOrderCreated($order);

        return redirect()->route('checkout.payment', ['order_number' => $order->order_number]);
    }

    /**
     * Duitku POP Payment Gateway Page
     */
    public function payment(string $order_number, DuitkuService $duitkuService)
    {
        $with = \Illuminate\Support\Facades\Schema::hasTable('bundle_items')
            ? ['items.product.bundleItems.product']
            : ['items.product'];
        $order = Order::with($with)->where('order_number', $order_number)->firstOrFail();

        if ($redirect = $this->authorizeOrderAccess($order)) {
            return $redirect;
        }

        // If already paid, redirect straight to invoice success
        if ($order->payment_status === 'paid') {
            return redirect()->route('checkout.success', ['order_number' => $order->order_number]);
        }

        // Cek kedaluwarsa pembayaran (24 jam)
        if ($order->is_expired) {
            $order->cancelOrder('expired');
        }

        $isConfigured = $duitkuService->isConfigured();

        // Sync live transaction status from Duitku if still pending
        if ($isConfigured && $order->payment_status === 'pending' && $order->order_status !== 'cancelled') {
            $statusData = $duitkuService->checkTransactionStatus($order->order_number);
            $statusCode = (string) ($statusData['statusCode'] ?? '');

            if ($statusCode === '00') {
                $this->markOrderPaid($order, $statusData['paymentCode'] ?? null);
                return redirect()->route('checkout.success', ['order_number' => $order->order_number]);
            } elseif ($statusCode === '02') {
                $order->cancelOrder('expired');
                $order->refresh();
            }
        }

        if ((empty($order->snap_token) || ($isConfigured && str_starts_with($order->snap_token, 'demo-'))) && $order->order_status !== 'cancelled') {
            $invoice = $duitkuService->createInvoice($order);
            if (!empty($invoice['reference'])) {
                $order->update(['snap_token' => $invoice['reference']]);
            }
        }

        $duitkuReference = $order->snap_token;
        $popJsUrl = $duitkuService->getPopJsUrl();
        $isProduction = $duitkuService->isProduction();

        return view('checkout.payment', compact(
            'order',
            'duitkuReference',
            'popJsUrl',
            'isProduction',
            'isConfigured'
        ));
    }

    /**
     * Handle Redirect Return from Duitku Hosted Payment Page
     */
    public function handleReturn(Request $request, string $order_number, DuitkuService $duitkuService)
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();

        if ($redirect = $this->authorizeOrderAccess($order)) {
            return $redirect;
        }

        if ($order->payment_status === 'paid') {
            return redirect()->route('checkout.success', ['order_number' => $order->order_number]);
        }

        if ($duitkuService->isConfigured()) {
            $statusData = $duitkuService->checkTransactionStatus($order->order_number);
            if (($statusData['statusCode'] ?? '') === '00') {
                $this->markOrderPaid($order, $statusData['paymentCode'] ?? null);
                return redirect()->route('checkout.success', ['order_number' => $order->order_number])
                    ->with('success', 'Pembayaran berhasil dikonfirmasi via Duitku!');
            }
        }

        return redirect()->route('checkout.payment', ['order_number' => $order->order_number]);
    }

    /**
     * Finish / Confirm Payment (Called on Duitku POP successEvent or simulation test)
     */
    public function finishPayment(Request $request, string $order_number, DuitkuService $duitkuService)
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();

        if ($redirect = $this->authorizeOrderAccess($order, true)) {
            return $redirect;
        }

        if ($order->payment_status === 'paid') {
            if ($request->wantsJson() || $request->isJson()) {
                return response()->json(['success' => true, 'redirect' => route('checkout.success', $order->order_number)]);
            }
            return redirect()->route('checkout.success', ['order_number' => $order->order_number]);
        }

        if ($duitkuService->isConfigured()) {
            $statusData = $duitkuService->checkTransactionStatus($order->order_number);
            if (($statusData['statusCode'] ?? '') === '00') {
                $this->markOrderPaid($order, $statusData['paymentCode'] ?? $request->input('paymentCode'));
            } else {
                if ($request->wantsJson() || $request->isJson()) {
                    return response()->json([
                        'success' => false,
                        'redirect' => route('checkout.payment', $order->order_number),
                    ]);
                }
                return redirect()->route('checkout.payment', ['order_number' => $order->order_number])
                    ->with('info', 'Pembayaran sedang diverifikasi oleh Duitku. Silakan tunggu beberapa detik.');
            }
        } else {
            $this->markOrderPaid($order);
        }

        if ($request->wantsJson() || $request->isJson()) {
            return response()->json(['success' => true, 'redirect' => route('checkout.success', $order->order_number)]);
        }

        return redirect()->route('checkout.success', ['order_number' => $order->order_number])
            ->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    /**
     * Duitku Asynchronous Callback / Webhook Notification Handler
     */
    public function handleNotification(Request $request, DuitkuService $duitkuService)
    {
        if ($request->isMethod('get')) {
            return response()->json([
                'status' => 'ok',
                'message' => 'Duitku callback endpoint is active.',
            ]);
        }

        $payload = $request->all();
        $merchantCode = (string) ($payload['merchantCode'] ?? '');
        $amount = (string) ($payload['amount'] ?? '');
        $merchantOrderId = (string) ($payload['merchantOrderId'] ?? '');
        $signature = (string) ($payload['signature'] ?? '');
        $resultCode = (string) ($payload['resultCode'] ?? '');
        $paymentCode = trim((string) ($payload['paymentCode'] ?? '')) ?: null;

        if (!$merchantCode || !$amount || !$merchantOrderId || !$signature) {
            return response('Bad Parameter', 400);
        }

        if (!$duitkuService->verifyCallbackSignature($merchantCode, $amount, $merchantOrderId, $signature)) {
            Log::warning("Duitku Invalid Signature for Order {$merchantOrderId}", [
                'merchantCode' => $merchantCode,
                'amount' => $amount,
            ]);
            return response('Bad Signature', 403);
        }

        $order = Order::where('order_number', $merchantOrderId)->first();
        if (!$order) {
            return response('Order not found', 404);
        }

        if ($order->payment_status === 'paid') {
            if ($paymentCode) {
                $resolvedMethod = DuitkuService::formatOrderPaymentMethod($paymentCode, $order->payment_method);
                if ($order->payment_method !== $resolvedMethod) {
                    $order->update(['payment_method' => $resolvedMethod]);
                }
            }
            return response('OK', 200);
        }

        if ($resultCode === '00') {
            if ((int) $amount < (int) $order->total_amount) {
                Log::warning("Duitku Underpaid Callback for Order {$merchantOrderId}", [
                    'paid_amount' => $amount,
                    'expected_amount' => $order->total_amount,
                ]);
                return response('Invalid Amount', 400);
            }
            $this->markOrderPaid($order, $paymentCode);
        } elseif (in_array($resultCode, ['01', '02'], true)) {
            $order->cancelOrder('expired');
        }

        return response('OK', 200);
    }

    /**
     * Helper to update order status to paid consistently
     */
    protected function markOrderPaid(Order $order, ?string $paymentCode = null): void
    {
        $wasAlreadyPaid = $order->payment_status === 'paid';
        $isDigital = str_contains($order->shipping_address, 'Digital') || $order->courier === 'Digital Delivery (Email Langsung)';

        $updatePayload = [
            'payment_status' => 'paid',
            'order_status' => $isDigital ? 'completed' : 'processing',
            'digital_delivered' => true,
        ];

        if ($paymentCode !== null && trim($paymentCode) !== '') {
            $updatePayload['payment_method'] = DuitkuService::formatOrderPaymentMethod($paymentCode, $order->payment_method);
        }

        $order->update($updatePayload);

        if (!$wasAlreadyPaid) {
            OrderMailService::sendOrderPaid($order);
        }
    }

    public function success(string $order_number, DuitkuService $duitkuService)
    {
        $with = \Illuminate\Support\Facades\Schema::hasTable('bundle_items')
            ? ['items.product.bundleItems.product']
            : ['items.product'];
        $order = Order::with($with)->where('order_number', $order_number)->firstOrFail();

        if ($redirect = $this->authorizeOrderAccess($order)) {
            return $redirect;
        }

        // 1. Cek jika pesanan sudah kedaluwarsa (24 jam)
        if ($order->is_expired) {
            $order->cancelOrder('expired');
            $order->refresh();
        }

        // 2. Jika pesanan belum dibayar dan belum dibatalkan (masih pending), arahkan ke halaman pembayaran
        if ($order->payment_status === 'pending' && $order->order_status !== 'cancelled') {
            return redirect()->route('checkout.payment', $order->order_number)
                ->with('warning', 'Pesanan ini belum dibayar. Silakan selesaikan pembayaran terlebih dahulu.');
        }

        $duitkuService->syncOrderPaymentMethod($order);

        return view('checkout.success', compact('order'));
    }

    public function resi(string $order_number, DuitkuService $duitkuService)
    {
        $with = \Illuminate\Support\Facades\Schema::hasTable('bundle_items')
            ? ['items.product.bundleItems.product']
            : ['items.product'];
        $order = Order::with($with)->where('order_number', $order_number)->firstOrFail();

        if ($redirect = $this->authorizeOrderAccess($order)) {
            return $redirect;
        }

        $duitkuService->syncOrderPaymentMethod($order);

        return view('admin.resi', compact('order'));
    }

    /**
     * Batalkan pesanan langsung dari halaman checkout / pembayaran
     */
    public function cancelOrder(Request $request, string $order_number)
    {
        $with = \Illuminate\Support\Facades\Schema::hasTable('bundle_items')
            ? ['items.product.bundleItems.product']
            : ['items.product'];
        $order = Order::with($with)->where('order_number', $order_number)->firstOrFail();

        if ($redirect = $this->authorizeOrderAccess($order, true)) {
            return $redirect;
        }

        if ($order->payment_status === 'paid') {
            return back()->with('error', 'Pesanan yang sudah dibayar tidak dapat dibatalkan.');
        }

        if ($order->order_status === 'cancelled' || in_array($order->payment_status, ['cancelled', 'expired'])) {
            return back()->with('info', 'Pesanan ini sudah dibatalkan atau kedaluwarsa.');
        }

        if (in_array($order->order_status, ['shipped', 'completed'])) {
            return back()->with('error', 'Pesanan yang sudah dikirim atau selesai tidak dapat dibatalkan.');
        }

        $order->cancelOrder('customer');

        if (\Illuminate\Support\Facades\Auth::guard('web')->check()) {
            return redirect()->route('account.orders')->with('success', "Pesanan #{$order->order_number} berhasil dibatalkan.");
        }

        return redirect()->route('home')->with('success', "Pesanan #{$order->order_number} berhasil dibatalkan.");
    }

    /**
     * Verifikasi kepemilikan pesanan agar invoice, resi, pembayaran, dan pembatalan tidak dapat diakses pihak lain (anti-IDOR).
     */
    protected function authorizeOrderAccess(Order $order, bool $strictAbort = false)
    {
        if (Auth::guard('admin')->check()) {
            return null;
        }

        if (!Auth::guard('web')->check()) {
            if ($strictAbort || request()->wantsJson() || request()->isJson()) {
                abort(403, 'Silakan masuk ke akun pemilik pesanan terlebih dahulu.');
            }

            return redirect()->guest(route('login'))
                ->with('warning', 'Silakan masuk ke akun Anda terlebih dahulu untuk mengakses pesanan ini.');
        }

        $user = Auth::guard('web')->user();
        $matchesUserId = $order->user_id && (int) $order->user_id === (int) $user->id;
        $matchesEmail = !empty($user->email)
            && !empty($order->customer_email)
            && strtolower((string) $order->customer_email) === strtolower((string) $user->email);

        if (!$matchesUserId && !$matchesEmail) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses pesanan ini.');
        }

        return null;
    }
}
