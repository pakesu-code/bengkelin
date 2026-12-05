<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $accounts = [
            ['code' => '401.02', 'name' => 'RETUR PENJUALAN TOKO', 'type' => 'REVENUE', 'normal_balance' => 'DEBIT', 'is_system' => false],
            ['code' => '102.02', 'name' => 'PIUTANG KLAIM SUPPLIER', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'is_system' => false],
            ['code' => '201.04', 'name' => 'HUTANG SUPPLIER', 'type' => 'LIABILITY', 'normal_balance' => 'CREDIT', 'is_system' => false],
            ['code' => '506.02', 'name' => 'KERUGIAN BARANG RUSAK/RETUR', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'is_system' => false],
            ['code' => '506.04', 'name' => 'KERUGIAN BARANG GARANSI', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'is_system' => false],
        ];

        foreach ($accounts as $acc) {
            $exists = DB::table('accounts')->where('code', $acc['code'])->exists();
            if (!$exists) {
                DB::table('accounts')->insert(array_merge($acc, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }
    }

    public function down(): void
    {
        // No destruct needed
    }
};
