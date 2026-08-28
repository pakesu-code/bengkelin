<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Kolom periode khusus untuk transaksi rutin (Simpanan Wajib / Gaji)
            // Disimpan dalam format YYYY-MM-01
            $table->date('period')->nullable()->after('type');
            
            // Indexing agar query pengecekan "Sudah Bayar Belum?" cepat
            $table->index(['customer_id', 'type', 'period']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('period');
        });
    }
};
