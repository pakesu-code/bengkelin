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

        // Tambah constraint baru dengan tipe transaksi retur & penukaran barang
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
                    'ASSET_DEPRECIATION',
                    'VOUCHER_ISSUANCE',
                    'VOUCHER_EXPIRY',
                    'PURCHASE_RETURN',
                    'OPENING_BALANCE',
                    'INTERNAL_TRANSFER',
                    'SALES_RETURN',
                    'ITEM_EXCHANGE',
                    'WARRANTY_CLAIM'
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
                    'RENTAL_REVENUE',
                    'ASSET_DEPRECIATION',
                    'VOUCHER_ISSUANCE',
                    'VOUCHER_EXPIRY',
                    'PURCHASE_RETURN',
                    'OPENING_BALANCE',
                    'INTERNAL_TRANSFER'
                )
            )
        ");
    }
};
