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
            DROP CONSTRAINT IF EXISTS transactions_type_check
        ");

        // 2. Buat constraint baru (tambah ASSET_DEPRECIATION)
        DB::statement("
            ALTER TABLE transactions
            ADD CONSTRAINT transactions_type_check
            CHECK (
                type IN (
                    'STORE_SALE',
                    'CANTEEN_SALE',
                    'LOAN_PAYMENT',
                    'SERVICE_FEE',
                    'SAVING_DEPOSIT',
                    'SAVING_WITHDRAWAL',
                    'EXPENSE',
                    'LOAN_DISBURSEMENT',
                    'STORE_PURCHASE',
                    'CANTEEN_PURCHASE',
                    'INITIAL_STOCK',
                    'STOCK_DAMAGE',
                    'INVENTORY_ADJUSTMENT',
                    'RENTAL_REVENUE',
                    'ASSET_DEPRECIATION'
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
                    'LOAN_PAYMENT',
                    'SERVICE_FEE',
                    'SAVING_DEPOSIT',
                    'SAVING_WITHDRAWAL',
                    'EXPENSE',
                    'LOAN_DISBURSEMENT',
                    'STORE_PURCHASE',
                    'CANTEEN_PURCHASE',
                    'INITIAL_STOCK',
                    'STOCK_DAMAGE',
                    'INVENTORY_ADJUSTMENT',
                    'RENTAL_REVENUE'
                )
            )
        ");
    }
};
