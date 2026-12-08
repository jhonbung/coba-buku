<?php

namespace App\Services;

use App\Mail\OrderCreatedMail;
use App\Mail\OrderPaidMail;
use App\Mail\OrderShippedMail;
use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class OrderMailService
{
    public static function sendOrderCreated(Order $order): void
    {
        self::sendSafely($order, new OrderCreatedMail(self::loadOrderRelations($order)), 'order_created');
    }

    public static function sendOrderPaid(Order $order): void
    {
        self::sendSafely($order, new OrderPaidMail(self::loadOrderRelations($order)), 'order_paid');
    }

    public static function sendOrderShipped(Order $order): void
    {
        self::sendSafely($order, new OrderShippedMail(self::loadOrderRelations($order)), 'order_shipped');
    }

    protected static function loadOrderRelations(Order $order): Order
    {
        $relations = Schema::hasTable('bundle_items')
            ? ['items.product.bundleItems.product']
            : ['items.product'];

        return $order->loadMissing($relations);
    }

    protected static function sendSafely(Order $order, Mailable $mailable, string $type): void
    {
        $recipient = trim((string) $order->customer_email);
        if ($recipient === '' || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        try {
            Mail::to($recipient)->send($mailable);
        } catch (\Throwable $e) {
            Log::warning("OrderMailService [{$type}] failed for {$order->order_number}: " . $e->getMessage());
        }
    }
}
