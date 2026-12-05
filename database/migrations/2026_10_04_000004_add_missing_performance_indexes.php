<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $indexes = [
            "CREATE INDEX IF NOT EXISTS journal_entries_transaction_id_index ON journal_entries (transaction_id)",
            "CREATE INDEX IF NOT EXISTS journal_entries_account_type_index ON journal_entries (account_id, type)",
            "CREATE INDEX IF NOT EXISTS service_orders_status_index ON service_orders (status)",
            "CREATE INDEX IF NOT EXISTS service_orders_customer_id_index ON service_orders (customer_id)",
            "CREATE INDEX IF NOT EXISTS service_orders_created_at_index ON service_orders (created_at)",
            "CREATE INDEX IF NOT EXISTS service_orders_status_created_at_index ON service_orders (status, created_at)",
            "CREATE INDEX IF NOT EXISTS transactions_type_period_index ON transactions (type, period)",
            "CREATE INDEX IF NOT EXISTS transactions_user_id_index ON transactions (user_id)",
            "CREATE INDEX IF NOT EXISTS accounts_code_index ON accounts (code)",
            "CREATE INDEX IF NOT EXISTS accounts_type_index ON accounts (type)",
        ];

        foreach ($indexes as $sql) {
            try {
                DB::statement($sql);
            } catch (\Throwable $e) {}
        }
    }

    public function down(): void
    {
    }
};

