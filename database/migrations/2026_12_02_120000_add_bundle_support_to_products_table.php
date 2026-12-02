<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE products MODIFY COLUMN category VARCHAR(50) NOT NULL DEFAULT 'novel'");
        } else {
            Schema::table('products', function (Blueprint $table) {
                $table->string('category', 50)->default('novel')->change();
            });
        }

        if (!Schema::hasTable('bundle_items')) {
            Schema::create('bundle_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('bundle_id')->constrained('products')->cascadeOnDelete();
                $table->foreignId('item_product_id')->constrained('products')->cascadeOnDelete();
                $table->integer('quantity')->default(1);
                $table->timestamps();

                $table->unique(['bundle_id', 'item_product_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bundle_items');
    }
};
