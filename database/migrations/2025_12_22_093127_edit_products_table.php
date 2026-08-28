<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Nilai buku saat ini (setelah penyusutan)
            $table->decimal('current_value', 15, 2)->nullable()->after('price_capital')
                ->comment('Nilai buku aset saat ini setelah penyusutan');
            
            // Tarif penyusutan tahunan dalam persen (misal: 12.5 untuk 8 tahun)
            $table->decimal('depreciation_rate', 5, 2)->default(0)->after('current_value')
                ->comment('Tarif penyusutan tahunan dalam persen (%)');
            
            // Tanggal terakhir dilakukan proses penyusutan
            $table->date('last_depreciation_date')->nullable()->after('depreciation_rate');
        });

        // Inisialisasi current_value = price_capital untuk aset yang sudah ada
        DB::statement("UPDATE products SET current_value = price_capital WHERE type = 'ASSET'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['current_value', 'depreciation_rate', 'last_depreciation_date']);
        });
    }
};
