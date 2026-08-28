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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // Relasi ke Master Data
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained(); // Satuan (Pcs/Box)
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete(); // Bisa null jika supplier dihapus/unknown
            
            // Identitas Produk
            $table->string('name');
            $table->string('sku')->unique(); // Barcode / Kode Unik Barang
            
            // Harga & Stok
            $table->decimal('price_capital', 15, 2)->default(0); // Harga Beli / HPP
            $table->decimal('price_selling', 15, 2)->default(0); // Harga Jual Konsumen
            $table->integer('stock_current')->default(0); // Stok berjalan
            $table->integer('stock_min_alert')->default(5); // Batas minimum untuk notifikasi belanja
            
            // Logic Bisnis (Konsinyasi)
            $table->enum('ownership_type', ['owned', 'consignment'])->default('owned');
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
