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
        // 1. Tambah kolom komisi di Master Produk
        Schema::table('products', function (Blueprint $table) {
            // Komisi untuk petugas (nominal fix per layanan)
            $table->decimal('commission_fee', 15, 2)->default(0)->after('price_selling');
        });

        // 2. Tambah kolom pelaksana di Detail Transaksi
        Schema::table('transaction_items', function (Blueprint $table) {
            // Siapa yang mengerjakan jasa ini? (Bisa null jika beli barang biasa)
            $table->foreignId('executor_id')->nullable()->constrained('users')->nullOnDelete()->after('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaction_items', function (Blueprint $table) {
            $table->dropForeign(['executor_id']);
            $table->dropColumn('executor_id');
        });
        
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('commission_fee');
        });
    }
};
