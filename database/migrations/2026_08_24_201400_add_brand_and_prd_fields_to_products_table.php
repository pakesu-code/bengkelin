<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'brand_id')) {
                $table->foreignId('brand_id')->nullable()->after('category_id')->constrained()->nullOnDelete();
            }
            if (!Schema::hasColumn('products', 'barcode')) {
                $table->string('barcode')->nullable()->after('sku')->index();
            }
            if (!Schema::hasColumn('products', 'part_number')) {
                $table->string('part_number')->nullable()->after('barcode')->index();
            }
            if (!Schema::hasColumn('products', 'stock_max')) {
                $table->integer('stock_max')->nullable()->after('stock_min_alert')->comment('Stok maksimum PRD');
            }
            if (!Schema::hasColumn('products', 'description')) {
                $table->text('description')->nullable()->after('name');
            }
        });
        // Index tambahan PRD#31
        Schema::table('products', function (Blueprint $table) {
            try { $table->index(['name']); } catch (\Throwable $e) {}
            try { $table->index(['sku']); } catch (\Throwable $e) {}
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'brand_id')) {
                try { $table->dropForeign(['brand_id']); } catch (\Throwable $e) {}
                $table->dropColumn('brand_id');
            }
            foreach (['barcode','part_number','stock_max','description'] as $col) {
                if (Schema::hasColumn('products', $col)) $table->dropColumn($col);
            }
        });
    }
};
