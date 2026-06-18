<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom role & branch_id ke tabel users bawaan Laravel.
     * - owner       : Pak Jayusman, akses semua cabang (branch_id = NULL)
     * - manager     : Manajer Toko, akses 1 cabang
     * - supervisor  : Mengawasi transaksi di cabangnya
     * - cashier     : Input transaksi penjualan
     * - warehouse   : Kelola stok masuk/keluar
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['owner', 'manager', 'supervisor', 'cashier', 'warehouse'])
                  ->default('cashier')
                  ->after('email');

            $table->foreignId('branch_id')
                  ->nullable()
                  ->after('role')
                  ->constrained()
                  ->nullOnDelete();           // NULL = Owner (akses semua cabang)

            $table->boolean('is_active')->default(true)->after('branch_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
            $table->dropColumn(['role', 'branch_id', 'is_active']);
        });
    }
};
