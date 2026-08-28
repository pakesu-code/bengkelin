<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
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
                    'STORE_PURCHASE',
                    'CANTEEN_SALE',
                    'CANTEEN_PURCHASE',
                    'SAVING_DEPOSIT',
                    'SAVING_WITHDRAWAL',
                    'LOAN_PAYMENT',
                    'LOAN_DISBURSEMENT',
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
                    'STORE_PURCHASE',
                    'CANTEEN_SALE',
                    'SAVING_DEPOSIT',
                    'SAVING_WITHDRAWAL',
                    'LOAN_PAYMENT',
                    'LOAN_DISBURSEMENT',
                    'SERVICE_FEE',
                    'EXPENSE'
                )
            )
        ");
    }
};
