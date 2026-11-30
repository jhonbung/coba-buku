<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\KiPayService;
use App\Services\MidtransService;
use App\Services\ShippingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index(ShippingService $shippingService)
    {
        if (!Auth::guard('web')->check()) {
            session()->put('url.intended', route('checkout.index'));
            return redirect()->route('login')->with('warning', 'Silakan masuk ke akun Anda terlebih dahulu sebelum melanjutkan ke checkout.');
        }

        $userId = Auth::guard('web')->id();
        $dbCartItems = CartItem::with('product')->where('user_id', $userId)->get();

        $cart = [];
        foreach ($dbCartItems as $item) {
            if (!$item->product) continue;
            $p = $item->product;
            $weight = ($p->category === 'ebook') ? 0 : ($p->weight_grams ?? 350);
            $cart[$p->id] = [
                'id' => $p->id,
                'title' => $p->title,
                'series_name' => $p->series_name,
                'category' => $p->category,
                'price' => $p->price,
                'cover_image' => $p->cover_image,
                'quantity' => $item->quantity,
                'weight_grams' => $weight,
                'is_preorder' => (bool) $p->is_preorder,
            ];
        }

        if (empty($cart)) {
            // Fallback ke session cart jika database kosong
            $cart = session()->get('cart', []);
        }

        if (empty($cart)) {
            return redirect()->route('novels.index')->with('warning', 'Keranjang belanja Anda masih kosong.');
        }

        $subtotal = 0;
        $totalWeight = 0;
        $hasPhysicalItems = false;
        $hasDigitalItems = false;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            if ($item['category'] === 'novel' || $item['category'] === 'merchandise') {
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
        $defaultDestinationId = 17589; // Jakarta Selatan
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
            $dbItems = CartItem::with('product')->where('user_id', Auth::guard('web')->id())->get();
            foreach ($dbItems as $item) {
                if ($item->product && ($item->product->category === 'novel' || $item->product->category === 'merchandise')) {
                    $totalWeight += ($item->product->weight_grams ?? 350) * $item->quantity;
                }
            }
        }

        if ($totalWeight === 0) {
            $cart = session()->get('cart', []);
            foreach ($cart as $item) {
                if (($item['category'] ?? '') === 'novel' || ($item['category'] ?? '') === 'merchandise') {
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

    public function store(Request $request, KiPayService $kipayService)
    {
        if (!Auth::guard('web')->check()) {
            return redirect()->route('login')->with('warning', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        $userId = Auth::guard('web')->id();
        $dbCartItems = CartItem::with('product')->where('user_id', $userId)->get();

        $cart = [];
        foreach ($dbCartItems as $item) {
            if (!$item->product) continue;
            $p = $item->product;
            $weight = ($p->category === 'ebook') ? 0 : ($p->weight_grams ?? 350);
            $cart[$p->id] = [
                'id' => $p->id,
                'title' => $p->title,
                'series_name' => $p->series_name,
                'category' => $p->category,
                'price' => $p->price,
                'cover_image' => $p->cover_image,
                'quantity' => $item->quantity,
                'weight_grams' => $weight,
                'is_preorder' => (bool) $p->is_preorder,
            ];
        }

        if (empty($cart)) {
            $cart = session()->get('cart', []);
        }

        if (empty($cart)) {
            return redirect()->route('novels.index');
        }

        $subtotal = 0;
        $hasPhysicalItems = false;
        $hasDigitalItems = false;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            if ($item['category'] === 'novel' || $item['category'] === 'merchandise') {
                $hasPhysicalItems = true;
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
            $rules['shipping_cost'] = 'required|numeric|min:0';
        }

        $request->validate($rules);

        $courierName = $hasPhysicalItems ? $request->input('courier') : 'Digital Delivery (Email Langsung)';
        $shippingCost = $hasPhysicalItems ? (int) $request->input('shipping_cost', 10000) : 0;

        // Hitung diskon voucher dari sesi jika ada
        $appliedCoupon = session()->get('applied_coupon', null);
        $couponCode = null;
        $discountAmount = 0;

        if ($appliedCoupon) {
            $couponModel = Coupon::where('code', $appliedCoupon['code'])->first();
            if ($couponModel && $couponModel->checkValidity($subtotal, $shippingCost)['valid']) {
                $couponCode = $couponModel->code;
                $discountAmount = $couponModel->calculateDiscount($subtotal, $shippingCost);
                $couponModel->increment('usage_count');
            }
        }

        $totalAmount = max(0, ($subtotal + $shippingCost) - $discountAmount);

        $orderNumber = 'BV-' . date('Ymd') . '-' . strtoupper(Str::random(5));
        
        $prov = $request->input('province', '');
        $rawCity = $request->input('city', '');
        $cityParts = explode('|', $rawCity);
        $cityName = count($cityParts) > 1 ? $cityParts[1] : $rawCity;
        $dist = $request->input('district', '');
        $fullLocation = $dist ? "{$cityName}, {$prov} (Kec. {$dist})" : "{$cityName}, {$prov}";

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
            'payment_method' => $request->input('payment_method', 'KiPay QRIS (Semua Bank & E-Wallet)'),
            'payment_status' => 'pending',
            'order_status' => 'pending',
            'tracking_number' => $hasPhysicalItems ? $orderNumber : 'DIGITAL-ACCESS',
            'digital_delivered' => false,
            'notes' => $request->input('notes'),
        ]);

        foreach ($cart as $item) {
            $product = Product::find($item['id']);
            $accessUrl = ($product && $product->category === 'ebook') ? $product->digital_file_url : null;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'product_title' => $item['title'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['price'] * $item['quantity'],
                'digital_access_url' => $accessUrl,
            ]);

            // Deduct stock if physical
            if ($product && $product->category !== 'ebook') {
                $product->decrement('stock', $item['quantity']);
            }
        }

        // Generate Transaction via KiPay QRIS
        $trx = $kipayService->createTransaction($order);
        $snapToken = $trx['trx_id'] ?? null;
        $order->update(['snap_token' => $snapToken]);

        CartItem::where('user_id', $userId)->delete();
        session()->forget('cart');
        session()->forget('applied_coupon');

        return redirect()->route('checkout.payment', ['order_number' => $order->order_number]);
    }

    /**
     * KiPay QRIS Payment Gateway Page
     */
    public function payment(string $order_number, KiPayService $kipayService)
    {
        $order = Order::with('items.product')->where('order_number', $order_number)->firstOrFail();

        // If already paid, redirect straight to invoice success
        if ($order->payment_status === 'paid') {
            return redirect()->route('checkout.success', ['order_number' => $order->order_number]);
        }

        // Cek kedaluwarsa pembayaran (24 jam)
        if ($order->is_expired) {
            $order->cancelOrder('expired');
        }

        // Regenerate real KiPay production transaction if empty or if previously saved as sandbox/simulation token
        if ((empty($order->snap_token) || str_starts_with($order->snap_token, 'SBX-')) && $order->order_status !== 'cancelled') {
            $trx = $kipayService->createTransaction($order);
            if (!empty($trx['trx_id'])) {
                $order->update(['snap_token' => $trx['trx_id']]);
            }
        }

        $trxId = $order->snap_token;
        $qrUrl = route('checkout.payment.qr', $order->order_number);
        $isProduction = $kipayService->isProduction();
        $isConfigured = $kipayService->isConfigured();

        $qrPayload = null;
        if (!empty($trxId) && !str_starts_with($trxId, 'SBX-SIM-')) {
            $statusData = $kipayService->checkStatus($trxId);
            $qrPayload = $statusData['qr_payload'] ?? null;
        }

        return view('checkout.payment', compact(
            'order',
            'trxId',
            'qrUrl',
            'qrPayload',
            'isProduction',
            'isConfigured'
        ));
    }

    /**
     * Proxy KiPay QRIS PNG Image to avoid Browser CORP (Cross-Origin Resource Policy) restrictions
     */
    public function getQrisImage(string $order_number, KiPayService $kipayService)
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();
        if (empty($order->snap_token)) {
            abort(404, 'Transaksi QRIS belum tersedia');
        }

        $imageBinary = $kipayService->getQrImageBinary($order->snap_token);
        if (!$imageBinary) {
            if (empty($kipayService->getApiKey()) || str_starts_with($order->snap_token, 'SBX-SIM-')) {
                return redirect()->away("https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($order->order_number));
            }
            return redirect()->away($kipayService->getQrUrl($order->snap_token));
        }

        return response($imageBinary)
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'public, max-age=600');
    }

    /**
     * Finish / Confirm Payment (Called on Snap onSuccess or simulation test)
     */
    public function finishPayment(Request $request, string $order_number)
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();

        $isDigital = str_contains($order->shipping_address, 'Digital') || $order->courier === 'Digital Delivery (Email Langsung)';

        $order->update([
            'payment_status' => 'paid',
            'order_status' => $isDigital ? 'completed' : 'processing',
            'digital_delivered' => true,
        ]);

        if ($request->wantsJson() || $request->isJson()) {
            return response()->json(['success' => true, 'redirect' => route('checkout.success', $order->order_number)]);
        }

        return redirect()->route('checkout.success', ['order_number' => $order->order_number])
            ->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    /**
     * Real-time payment status polling endpoint for KiPay QRIS frontend
     */
    public function checkPaymentStatus(string $order_number, KiPayService $kipayService)
    {
        $order = Order::where('order_number', $order_number)->first();

        if (!$order) {
            return response()->json(['status' => 'not_found'], 404);
        }

        if ($order->payment_status === 'paid') {
            return response()->json([
                'status' => 'paid',
                'redirect' => route('checkout.success', $order->order_number),
            ]);
        }

        if ($order->order_status === 'cancelled' || in_array($order->payment_status, ['cancelled', 'expired'])) {
            return response()->json([
                'status' => $order->payment_status,
                'message' => 'Pesanan dibatalkan atau kedaluwarsa.',
            ]);
        }

        // Live check directly with KiPay API if trx_id is stored
        if (!empty($order->snap_token)) {
            $apiData = $kipayService->checkStatus($order->snap_token);
            if ($apiData && isset($apiData['status'])) {
                $apiStatus = strtolower($apiData['status']);
                if (in_array($apiStatus, ['paid', 'success', 'completed'])) {
                    $isDigital = str_contains($order->shipping_address, 'Digital') || $order->courier === 'Digital Delivery (Email Langsung)';
                    $order->update([
                        'payment_status' => 'paid',
                        'order_status' => $isDigital ? 'completed' : 'processing',
                        'digital_delivered' => true,
                    ]);

                    return response()->json([
                        'status' => 'paid',
                        'redirect' => route('checkout.success', $order->order_number),
                    ]);
                } elseif ($apiStatus === 'expired') {
                    $order->cancelOrder('expired');
                    return response()->json([
                        'status' => 'expired',
                        'message' => 'Waktu pembayaran QRIS telah kedaluwarsa.',
                    ]);
                }
            }
        }

        return response()->json([
            'status' => $order->payment_status,
        ]);
    }

    /**
     * KiPay Asynchronous Webhook Notification Handler
     */
    public function handleKiPayWebhook(Request $request, KiPayService $kipayService)
    {
        // Immediate response for health checks or GET pings from KiPay
        if ($request->isMethod('get')) {
            return response()->json([
                'status' => 'ok',
                'message' => 'KiPay webhook endpoint is ready and active.',
            ]);
        }

        $rawBody = $request->getContent();
        $signature = $request->header('X-Webhook-Signature', '');
        $timestamp = $request->header('X-Webhook-Timestamp', '');
        $deliveryId = $request->header('X-Webhook-Delivery') ?: $request->header('X-Webhook-Delivery-Id', '');
        $event = $request->header('X-Webhook-Event', '');

        // Respond OK to test pings from dashboard
        if ($event === 'ping' || $event === 'test' || empty($rawBody) || $rawBody === '{}') {
            return response()->json([
                'status' => 'ok',
                'message' => 'KiPay webhook test ping received successfully.',
            ]);
        }

        if (!$kipayService->verifyWebhookSignature($rawBody, $timestamp, $deliveryId, $signature)) {
            Log::warning('KiPay Webhook Invalid Signature', [
                'sig' => $signature,
                'time' => $timestamp,
                'delivery' => $deliveryId,
            ]);
            return response()->json(['error' => 'Invalid signature'], 403);
        }

        $payload = json_decode($rawBody, true) ?: $request->all();
        Log::info('KiPay Webhook Received', $payload);

        $trxId = $payload['trx_id'] ?? $payload['id'] ?? null;
        $orderNumber = $payload['note'] ?? $payload['order_number'] ?? null;
        $status = strtolower($payload['status'] ?? $payload['event'] ?? '');

        $order = null;
        if ($orderNumber) {
            $order = Order::where('order_number', $orderNumber)->first();
        }
        if (!$order && $trxId) {
            $order = Order::where('snap_token', $trxId)->first();
        }

        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        $isDigital = str_contains($order->shipping_address, 'Digital') || $order->courier === 'Digital Delivery (Email Langsung)';

        if (in_array($status, ['paid', 'success', 'completed', 'payment.paid'])) {
            $order->update([
                'payment_status' => 'paid',
                'order_status' => $isDigital ? 'completed' : 'processing',
                'digital_delivered' => true,
            ]);
        } elseif (in_array($status, ['expired', 'cancelled', 'payment.expired'])) {
            $order->cancelOrder('expired');
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Midtrans Asynchronous Webhook Notification Handler
     */
    public function handleNotification(Request $request, MidtransService $midtransService)
    {
        $payload = $request->all();
        $orderNumber = $payload['order_id'] ?? null;
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');
        $transactionStatus = $payload['transaction_status'] ?? '';
        $fraudStatus = $payload['fraud_status'] ?? 'accept';

        if (!$orderNumber) {
            return response()->json(['error' => 'Missing order_id'], 400);
        }

        $order = Order::where('order_number', $orderNumber)->first();
        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        if (!$midtransService->verifySignature($orderNumber, $statusCode, $grossAmount, $signatureKey)) {
            Log::warning("Midtrans Invalid Signature for Order {$orderNumber}");
            return response()->json(['error' => 'Invalid signature'], 403);
        }

        $isDigital = str_contains($order->shipping_address, 'Digital') || $order->courier === 'Digital Delivery (Email Langsung)';

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'accept') {
                $order->update([
                    'payment_status' => 'paid',
                    'order_status' => $isDigital ? 'completed' : 'processing',
                    'digital_delivered' => true,
                ]);
            }
        } elseif ($transactionStatus === 'settlement') {
            $order->update([
                'payment_status' => 'paid',
                'order_status' => $isDigital ? 'completed' : 'processing',
                'digital_delivered' => true,
            ]);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $reason = ($transactionStatus === 'expire') ? 'expired' : 'cancelled';
            $order->cancelOrder($reason);
        } elseif ($transactionStatus === 'pending') {
            $order->update(['payment_status' => 'pending']);
        }

        return response()->json(['status' => 'ok']);
    }

    public function success(string $order_number)
    {
        $order = Order::with('items.product')->where('order_number', $order_number)->firstOrFail();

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

        return view('checkout.success', compact('order'));
    }

    public function resi(string $order_number)
    {
        $order = Order::with('items.product')->where('order_number', $order_number)->firstOrFail();
        return view('admin.resi', compact('order'));
    }

    /**
     * Batalkan pesanan langsung dari halaman checkout / pembayaran
     */
    public function cancelOrder(Request $request, string $order_number)
    {
        $order = Order::with('items.product')->where('order_number', $order_number)->firstOrFail();

        if (\Illuminate\Support\Facades\Auth::guard('web')->check()) {
            $user = \Illuminate\Support\Facades\Auth::guard('web')->user();
            if ($order->user_id && $order->user_id !== $user->id && $order->customer_email !== $user->email) {
                abort(403, 'Akses tidak diizinkan.');
            }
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
}
