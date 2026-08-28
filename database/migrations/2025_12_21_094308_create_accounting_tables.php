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
        // 1. Chart of Accounts (COA)
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Contoh: 101.01 (Kas Besar)
            $table->string('name');
            $table->enum('type', ['ASSET', 'LIABILITY', 'EQUITY', 'REVENUE', 'EXPENSE']);
            $table->enum('normal_balance', ['DEBIT', 'CREDIT']); // Saldo Normal
            $table->boolean('is_system')->default(false); // Akun bawaan sistem, tidak boleh dihapus
            $table->timestamps();
        });

        // 2. Jurnal Umum
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->cascadeOnDelete(); // Link ke Transaksi Asal
            $table->foreignId('account_id')->constrained();
            
            $table->enum('type', ['DEBIT', 'CREDIT']);
            $table->decimal('amount', 15, 2);
            
            $table->date('entry_date'); // Tanggal pembukuan
            $table->text('description')->nullable();
            
            $table->timestamps();
            
            $table->index(['account_id', 'entry_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journal_entries');
        Schema::dropIfExists('accounts');
    }
};
