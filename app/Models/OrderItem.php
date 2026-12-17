<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_title',
        'category',
        'price',
        'quantity',
        'subtotal',
        'digital_access_url',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Resolve accurate item category even when the referenced product was edited/deleted later.
     */
    public function resolveCategory(?Order $parentOrder = null): string
    {
        $valid = ['novel', 'ebook', 'merchandise', 'bundle'];
        $order = $parentOrder ?: $this->order;
        $isDigitalOrder = $order && (
            str_contains((string) $order->shipping_address, 'Digital')
            || $order->courier === 'Digital Delivery (Email Langsung)'
        );
        $title = (string) ($this->product_title ?? '');

        if ($this->product && in_array($this->product->category, $valid, true)) {
            if ($this->product->category === 'novel' && ($isDigitalOrder || !empty($this->digital_access_url) || preg_match('/\b(e-?book|part(\s*\d*)?|bab\s*\d+)\b|—\s*part/iu', $title))) {
                return 'ebook';
            }
            return $this->product->category;
        }

        if (!empty($this->category) && in_array($this->category, $valid, true)) {
            if ($this->category === 'novel' && ($isDigitalOrder || !empty($this->digital_access_url) || preg_match('/\b(e-?book|part(\s*\d*)?|bab\s*\d+)\b|—\s*part/iu', $title))) {
                return 'ebook';
            }
            return $this->category;
        }

        if ($isDigitalOrder || !empty($this->digital_access_url) || preg_match('/\b(e-?book|part(\s*\d*)?|bab\s*\d+)\b|—\s*part/iu', $title)) {
            return 'ebook';
        }

        if (preg_match('/\bbundle|paket\b/iu', $title)) {
            return 'bundle';
        }

        if (preg_match('/\bmerchandise|bookmark|candle|tote\s*bag\b/iu', $title)) {
            return 'merchandise';
        }

        return 'novel';
    }
}
