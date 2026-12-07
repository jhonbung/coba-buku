<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('products', 'ebook_cover_image')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('ebook_cover_image')->nullable()->after('cover_image');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'ebook_cover_image')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('ebook_cover_image');
            });
        }
    }
};
