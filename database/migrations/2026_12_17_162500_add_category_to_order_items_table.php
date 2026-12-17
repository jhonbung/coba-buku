<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('order_items') && !Schema::hasColumn('order_items', 'category')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->string('category', 32)->nullable()->after('product_title');
            });
        }

        if (Schema::hasTable('order_items') && Schema::hasColumn('order_items', 'category')) {
            $items = DB::table('order_items')
                ->leftJoin('products', 'order_items.product_id', '=', 'products.id')
                ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
                ->select(
                    'order_items.id',
                    'order_items.product_title',
                    'order_items.digital_access_url',
                    'order_items.category as current_category',
                    'products.category as product_category',
                    'orders.courier',
                    'orders.shipping_address'
                )
                ->get();

            foreach ($items as $row) {
                if (!empty($row->current_category)) {
                    continue;
                }

                $isDigitalOrder = str_contains((string) $row->shipping_address, 'Digital')
                    || $row->courier === 'Digital Delivery (Email Langsung)';
                $title = (string) ($row->product_title ?? '');

                $cat = $row->product_category;
                if (!$cat || ($cat === 'novel' && ($isDigitalOrder || !empty($row->digital_access_url)))) {
                    if ($isDigitalOrder || !empty($row->digital_access_url) || preg_match('/\b(e-?book|part(\s*\d*)?|bab\s*\d+)\b|—\s*part/iu', $title)) {
                        $cat = 'ebook';
                    } elseif (preg_match('/\bbundle|paket\b/iu', $title)) {
                        $cat = 'bundle';
                    } elseif (preg_match('/\bmerchandise|bookmark|candle|tote\s*bag\b/iu', $title)) {
                        $cat = 'merchandise';
                    } else {
                        $cat = $cat ?: 'novel';
                    }
                }

                DB::table('order_items')->where('id', $row->id)->update(['category' => $cat]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('order_items') && Schema::hasColumn('order_items', 'category')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }
    }
};
