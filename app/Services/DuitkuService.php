<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DuitkuService
{
    protected string $merchantCode;
    protected string $apiKey;
    protected bool $isProduction;
    protected string $popApiUrl;
    protected string $statusApiUrl;
    protected string $popJsUrl;

    public function __construct()
    {
        $this->merchantCode = (string) (config('services.duitku.merchant_code') ?: env('DUITKU_MERCHANT_CODE', ''));
        $this->apiKey = (string) (config('services.duitku.api_key') ?: env('DUITKU_API_KEY', ''));

        $envProd = config('services.duitku.is_production', env('DUITKU_IS_PRODUCTION', false));
        $this->isProduction = filter_var($envProd, FILTER_VALIDATE_BOOLEAN);

        if ($this->isProduction) {
            $this->popApiUrl = 'https://api-prod.duitku.com/api/merchant';
            $this->statusApiUrl = 'https://passport.duitku.com/webapi/api/merchant';
            $this->popJsUrl = 'https://app-prod.duitku.com/lib/js/duitku.js';
        } else {
            $this->popApiUrl = 'https://api-sandbox.duitku.com/api/merchant';
            $this->statusApiUrl = 'https://sandbox.duitku.com/webapi/api/merchant';
            $this->popJsUrl = 'https://app-sandbox.duitku.com/lib/js/duitku.js';
        }
    }

    public function isConfigured(): bool
    {
        return !empty($this->merchantCode) && !empty($this->apiKey);
    }

    public function getMerchantCode(): string
    {
        return $this->merchantCode;
    }

    public function getPopJsUrl(): string
    {
        return $this->popJsUrl;
    }

    public function isProduction(): bool
    {
        return $this->isProduction;
    }

    /**
     * Create Duitku POP Invoice and return ['reference' => ..., 'paymentUrl' => ...]
     */
    public function createInvoice(Order $order): array
    {
        $items = [];
        $calculatedGross = 0;

        foreach ($order->items as $item) {
            $price = (int) $item->price;
            $qty = (int) $item->quantity;
            $calculatedGross += $price * $qty;

            $items[] = [
                'name' => mb_substr($item->product_title, 0, 48, 'UTF-8'),
                'price' => $price * $qty,
                'quantity' => $qty,
            ];
        }

        if ((int) $order->shipping_cost > 0) {
            $shippingPrice = (int) $order->shipping_cost;
            $calculatedGross += $shippingPrice;

            $items[] = [
                'name' => mb_substr('Ongkir: ' . $order->courier, 0, 48, 'UTF-8'),
                'price' => $shippingPrice,
                'quantity' => 1,
            ];
        }

        if ((int) $order->discount_amount > 0) {
            $discountPrice = -(int) $order->discount_amount;
            $calculatedGross += $discountPrice;

            $items[] = [
                'name' => mb_substr('Diskon: ' . ($order->coupon_code ?: 'Promo'), 0, 48, 'UTF-8'),
                'price' => $discountPrice,
                'quantity' => 1,
            ];
        }

        $paymentAmount = (int) $order->total_amount;
        if ($calculatedGross !== $paymentAmount) {
            $items = [
                [
                    'name' => mb_substr('Total Pesanan #' . $order->order_number, 0, 48, 'UTF-8'),
                    'price' => $paymentAmount,
                    'quantity' => 1,
                ],
            ];
        }

        $nameParts = preg_split('/\s+/', trim((string) $order->customer_name), 2);
        $firstName = $nameParts[0] ?: 'Customer';
        $lastName = $nameParts[1] ?? $firstName;
        $phone = $this->formatIndonesianPhone((string) $order->customer_phone);
        $address = mb_substr((string) ($order->shipping_address ?: 'Indonesia'), 0, 190, 'UTF-8');
        $city = mb_substr((string) ($order->city ?: 'Jakarta'), 0, 50, 'UTF-8');
        $postalCode = preg_replace('/[^0-9]/', '', (string) $order->postal_code) ?: '12820';

        $callbackUrl = config('services.duitku.callback_url') ?: route('duitku.callback');
        $returnUrl = route('checkout.return', ['order_number' => $order->order_number]);

        $payload = [
            'paymentAmount' => $paymentAmount,
            'merchantOrderId' => $order->order_number,
            'productDetails' => 'Pesanan #' . $order->order_number . ' - BIANCA VEANA',
            'additionalParam' => '',
            'merchantUserInfo' => (string) ($order->user_id ?? $order->customer_email),
            'customerVaName' => mb_substr((string) $order->customer_name, 0, 20, 'UTF-8'),
            'email' => (string) $order->customer_email,
            'phoneNumber' => $phone,
            'itemDetails' => $items,
            'customerDetail' => [
                'firstName' => $firstName,
                'lastName' => $lastName,
                'email' => (string) $order->customer_email,
                'phoneNumber' => $phone,
                'billingAddress' => [
                    'firstName' => $firstName,
                    'lastName' => $lastName,
                    'address' => $address,
                    'city' => $city,
                    'postalCode' => $postalCode,
                    'phone' => $phone,
                    'countryCode' => 'ID',
                ],
                'shippingAddress' => [
                    'firstName' => $firstName,
                    'lastName' => $lastName,
                    'address' => $address,
                    'city' => $city,
                    'postalCode' => $postalCode,
                    'phone' => $phone,
                    'countryCode' => 'ID',
                ],
            ],
            'callbackUrl' => $callbackUrl,
            'returnUrl' => $returnUrl,
            'expiryPeriod' => Order::EXPIRY_HOURS * 60,
        ];

        if ($this->isConfigured()) {
            try {
                $timestamp = (string) round(microtime(true) * 1000);
                $signature = hash('sha256', $this->merchantCode . $timestamp . $this->apiKey);

                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'x-duitku-signature' => $signature,
                    'x-duitku-timestamp' => $timestamp,
                    'x-duitku-merchantcode' => $this->merchantCode,
                ])->timeout(15)->post("{$this->popApiUrl}/createInvoice", $payload);

                if ($response->successful()) {
                    $data = $response->json();
                    if (!empty($data['reference'])) {
                        return [
                            'reference' => $data['reference'],
                            'paymentUrl' => $data['paymentUrl'] ?? null,
                        ];
                    }
                }

                Log::warning('Duitku createInvoice failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'order' => $order->order_number,
                ]);
            } catch (\Throwable $e) {
                Log::error('Duitku createInvoice exception: ' . $e->getMessage(), [
                    'order' => $order->order_number,
                ]);
            }
        }

        return [
            'reference' => 'demo-duitku-ref-' . md5($order->order_number . time()),
            'paymentUrl' => null,
        ];
    }

    /**
     * Check Duitku Transaction Status via WebAPI
     */
    public function checkTransactionStatus(string $orderNumber): ?array
    {
        if (!$this->isConfigured()) {
            return null;
        }

        try {
            $signature = md5($this->merchantCode . $orderNumber . $this->apiKey);

            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->timeout(12)->post("{$this->statusApiUrl}/transactionStatus", [
                'merchantCode' => $this->merchantCode,
                'merchantOrderId' => $orderNumber,
                'signature' => $signature,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::warning('Duitku transactionStatus check failed', [
                'status' => $response->status(),
                'body' => $response->body(),
                'order' => $orderNumber,
            ]);
        } catch (\Throwable $e) {
            Log::error('Duitku transactionStatus exception: ' . $e->getMessage(), [
                'order' => $orderNumber,
            ]);
        }

        return null;
    }

    /**
     * Verify Duitku Callback Signature: md5(merchantCode + amount + merchantOrderId + apiKey)
     */
    public function verifyCallbackSignature(string $merchantCode, string $amount, string $merchantOrderId, string $signature): bool
    {
        if (empty($this->apiKey) || empty($this->merchantCode)) {
            return false;
        }

        if ($merchantCode !== $this->merchantCode) {
            return false;
        }

        $expected = md5($merchantCode . $amount . $merchantOrderId . $this->apiKey);
        return hash_equals(strtolower($expected), strtolower($signature));
    }

    /**
     * Normalize Indonesian phone numbers to 62xxx so Duitku displays (+62) instead of (+1).
     */
    protected function formatIndonesianPhone(string $rawPhone): string
    {
        $trimmed = trim($rawPhone);
        $digits = preg_replace('/[^0-9]/', '', $trimmed);

        if ($digits === '') {
            return '6281234567890';
        }

        // Preserve explicit non-Indonesian international numbers (e.g. +65..., +1...)
        if (str_starts_with($trimmed, '+') && !str_starts_with($digits, '62')) {
            return $digits;
        }

        if (str_starts_with($digits, '62')) {
            return $digits;
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return '62' . $digits;
    }
}
