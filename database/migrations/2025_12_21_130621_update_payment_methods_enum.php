<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus constraint lama
        DB::statement("
            ALTER TABLE transactions
            DROP CONSTRAINT IF EXISTS transactions_payment_method_check
        ");

        // Tambah constraint baru (DEBT, QRIS)
        DB::statement("
            ALTER TABLE transactions
            ADD CONSTRAINT transactions_payment_method_check
            CHECK (
                payment_method IN (
                    'CASH',
                    'TRANSFER',
                    'POTONG_GAJI',
                    'DEBT',
                    'QRIS'
                )
            )
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE transactions
            DROP CONSTRAINT IF EXISTS transactions_payment_method_check
        ");

        DB::statement("
            ALTER TABLE transactions
            ADD CONSTRAINT transactions_payment_method_check
            CHECK (
                payment_method IN (
                    'CASH',
                    'TRANSFER',
                    'POTONG_GAJI'
                )
            )
        ");
    }
};
