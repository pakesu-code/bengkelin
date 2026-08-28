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
        Schema::create('inventory_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained(); // Siapa yang ubah (Audit Trail)
            
            $table->enum('type', ['initial', 'adjustment', 'purchase', 'sale', 'return', 'damage']);
            
            $table->integer('qty_change'); // Bisa positif (+) atau negatif (-)
            $table->integer('stock_before');
            $table->integer('stock_after');
            
            $table->text('note')->nullable(); // Alasan perubahan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_logs');
    }
};
