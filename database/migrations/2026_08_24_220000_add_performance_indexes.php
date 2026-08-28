<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Use IF NOT EXISTS for PostgreSQL to avoid duplicate
        $indexes = [
            "CREATE INDEX IF NOT EXISTS products_barcode_index ON products (barcode)",
            "CREATE INDEX IF NOT EXISTS products_part_number_index ON products (part_number)",
            "CREATE INDEX IF NOT EXISTS products_is_active_type_index ON products (is_active, type)",
            "CREATE INDEX IF NOT EXISTS stock_ledgers_product_warehouse_index ON stock_ledgers (product_id, warehouse_id)",
            "CREATE INDEX IF NOT EXISTS stock_ledgers_created_at_index ON stock_ledgers (created_at)",
            "CREATE INDEX IF NOT EXISTS transactions_invoice_code_index ON transactions (invoice_code)",
            "CREATE INDEX IF NOT EXISTS transactions_created_at_index ON transactions (created_at)",
            "CREATE INDEX IF NOT EXISTS transactions_type_created_at_index ON transactions (type, created_at)",
            "CREATE INDEX IF NOT EXISTS inventory_logs_product_created_index ON inventory_logs (product_id, created_at)",
        ];
        foreach ($indexes as $sql) {
            try { \Illuminate\Support\Facades\DB::statement($sql); } catch (\Throwable $e) {}
        }
    }
    public function down(): void {}
};
