<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Drop constraint lama
        DB::statement("
            ALTER TABLE transactions
            DROP CONSTRAINT IF EXISTS transactions_payment_method_check
        ");

        // 2. Tambah constraint baru (tambah OTHER)
        DB::statement("
            ALTER TABLE transactions
            ADD CONSTRAINT transactions_payment_method_check
            CHECK (
                payment_method IN (
                    'CASH',
                    'TRANSFER',
                    'POTONG_GAJI',
                    'DEBT',
                    'QRIS',
                    'VOUCHER',
                    'OTHER'
                )
            )
        ");

        // 3. Pastikan default
        DB::statement("
            ALTER TABLE transactions
            ALTER COLUMN payment_method SET DEFAULT 'CASH'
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
                    'POTONG_GAJI',
                    'DEBT',
                    'QRIS',
                    'VOUCHER'
                )
            )
        ");
    }
};
