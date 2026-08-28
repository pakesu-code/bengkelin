<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code')->unique();
            
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained();
            
            $table->enum('type', [
                'STORE_SALE',
                'SERVICE_FEE',
                'EXPENSE',
                'STORE_PURCHASE',
                'PURCHASE_RETURN',
                'INITIAL_STOCK',
                'STOCK_DAMAGE',
                'INVENTORY_ADJUSTMENT',
                'ASSET_DEPRECIATION',
            ]);
            $table->enum('payment_method', ['CASH', 'TRANSFER', 'DEBT', 'QRIS', 'POTONG_GAJI'])->default('CASH');
            $table->enum('status', ['PAID', 'PENDING', 'CANCELLED'])->default('PAID');
            
            $table->decimal('total_amount', 15, 2);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('final_amount', 15, 2);
            
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['customer_id', 'created_at']);
            $table->index(['type', 'created_at']);
        });

        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('item_name');
            $table->integer('quantity');
            $table->decimal('price', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_items');
        Schema::dropIfExists('transactions');
    }
};
