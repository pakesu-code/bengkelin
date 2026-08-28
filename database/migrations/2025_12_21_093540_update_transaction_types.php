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
            DROP CONSTRAINT IF EXISTS transactions_type_check
        ");

        // Buat constraint baru (dengan SAVING_WITHDRAWAL)
        DB::statement("
            ALTER TABLE transactions
            ADD CONSTRAINT transactions_type_check
            CHECK (
                type IN (
                    'STORE_SALE',
                    'CANTEEN_SALE',
                    'SAVING_DEPOSIT',
                    'SAVING_WITHDRAWAL',
                    'LOAN_PAYMENT',
                    'SERVICE_FEE',
                    'EXPENSE'
                )
            )
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE transactions
            DROP CONSTRAINT IF EXISTS transactions_type_check
        ");

        DB::statement("
            ALTER TABLE transactions
            ADD CONSTRAINT transactions_type_check
            CHECK (
                type IN (
                    'STORE_SALE',
                    'CANTEEN_SALE',
                    'SAVING_DEPOSIT',
                    'LOAN_PAYMENT',
                    'SERVICE_FEE',
                    'EXPENSE'
                )
            )
        ");
    }
};
