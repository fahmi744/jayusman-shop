<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel produk master. Satu produk berlaku untuk semua cabang,
     * tapi jumlah stoknya dipisah di tabel inventories.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('sku', 50)->unique();          // Kode unik produk
            $table->decimal('cost_price', 12, 2)->default(0);     // Harga beli
            $table->decimal('selling_price', 12, 2)->default(0);  // Harga jual
            $table->string('unit', 20)->default('pcs');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
