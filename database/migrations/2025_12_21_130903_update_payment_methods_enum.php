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
            DROP CONSTRAINT IF EXISTS transactions_status_check
        ");

        // Tambah status UNPAID
        DB::statement("
            ALTER TABLE transactions
            ADD CONSTRAINT transactions_status_check
            CHECK (
                status IN (
                    'PAID',
                    'PENDING',
                    'CANCELLED',
                    'UNPAID'
                )
            )
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE transactions
            DROP CONSTRAINT IF EXISTS transactions_status_check
        ");

        DB::statement("
            ALTER TABLE transactions
            ADD CONSTRAINT transactions_status_check
            CHECK (
                status IN (
                    'PAID',
                    'PENDING',
                    'CANCELLED'
                )
            )
        ");
    }
};
