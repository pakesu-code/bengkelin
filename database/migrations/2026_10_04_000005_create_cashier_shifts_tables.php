<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cashier_shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('shift_name')->default('PAGI');
            $table->dateTime('opened_at');
            $table->dateTime('closed_at')->nullable();
            $table->string('status')->default('OPEN'); // OPEN, CLOSED
            
            // Modal & Kas Awal Pagi
            $table->decimal('opening_cash', 12, 2)->default(0.00);
            $table->text('opening_notes')->nullable();

            // Rangkuman Transaksi Sistem (dihitung otomatis)
            $table->decimal('system_cash_sales', 12, 2)->default(0.00);
            $table->decimal('system_non_cash_sales', 12, 2)->default(0.00);
            $table->decimal('cash_additions', 12, 2)->default(0.00);
            $table->decimal('cash_subtractions', 12, 2)->default(0.00);
            $table->decimal('system_expected_cash', 12, 2)->default(0.00);

            // Rekonsiliasi Uang Fisik saat Closing
            $table->decimal('physical_cash', 12, 2)->default(0.00);
            $table->decimal('physical_non_cash', 12, 2)->default(0.00);
            $table->decimal('cash_difference', 12, 2)->default(0.00); // physical_cash - system_expected_cash
            $table->string('reconciliation_status')->nullable(); // MATCH, SURPLUS, SHORTAGE
            $table->json('denominations')->nullable(); // Rincian pecahan lembar/koin
            $table->text('closing_notes')->nullable();

            $table->timestamps();
        });

        Schema::create('cashier_shift_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cashier_shift_id')->constrained('cashier_shifts')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('type'); // ADD (Tambah Kas), SUBTRACT (Kurang Kas)
            $table->string('payment_method')->default('CASH'); // CASH, TRANSFER
            $table->decimal('amount', 12, 2);
            $table->string('notes');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cashier_shift_adjustments');
        Schema::dropIfExists('cashier_shifts');
    }
};
