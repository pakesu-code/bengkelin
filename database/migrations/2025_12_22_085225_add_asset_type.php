<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus constraint lama jika ada
        DB::statement("
            ALTER TABLE products
            DROP CONSTRAINT IF EXISTS products_type_check
        ");

        // Tambahkan constraint baru
        DB::statement("
            ALTER TABLE products
            ADD CONSTRAINT products_type_check
            CHECK (
                type IN ('GOODS', 'FOOD', 'SERVICE', 'ASSET')
            )
        ");

        // Set default
        DB::statement("
            ALTER TABLE products
            ALTER COLUMN type SET DEFAULT 'GOODS'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE products
            DROP CONSTRAINT IF EXISTS products_type_check
        ");
    }
};
