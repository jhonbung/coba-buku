<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'preorder_days')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('preorder_days', 80)->nullable()->after('is_preorder');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'preorder_days')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('preorder_days');
            });
        }
    }
};
