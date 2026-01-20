<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            // Tambah kolom untuk snapshot produk
            if (!Schema::hasColumn('carts', 'product_name')) {
                $table->string('product_name')->nullable()->after('product_id');
            }
            if (!Schema::hasColumn('carts', 'product_image')) {
                $table->string('product_image')->nullable()->after('product_name');
            }
            if (!Schema::hasColumn('carts', 'original_price')) {
                $table->decimal('original_price', 10, 2)->nullable()->after('product_image');
            }
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn(['product_name', 'product_image', 'original_price']);
        });
    }
};