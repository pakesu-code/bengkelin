<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $accounts = [
            // ASSETS
            ['code' => '101.01', 'name' => 'Kas Koperasi', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'is_system' => true],
            ['code' => '101.02', 'name' => 'Bank BCA', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'is_system' => false],
            ['code' => '102.01', 'name' => 'Piutang Pinjaman Anggota', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'is_system' => true],
            // NEW: Akun Piutang Toko/Kasbon
            ['code' => '102.02', 'name' => 'Piutang Kasbon Toko', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'is_system' => true], 
            ['code' => '103.01', 'name' => 'Persediaan Barang Toko', 'type' => 'ASSET', 'normal_balance' => 'DEBIT', 'is_system' => true],
            
            // LIABILITIES
            ['code' => '201.01', 'name' => 'Simpanan Pokok', 'type' => 'LIABILITY', 'normal_balance' => 'CREDIT', 'is_system' => true],
            ['code' => '201.02', 'name' => 'Simpanan Wajib', 'type' => 'LIABILITY', 'normal_balance' => 'CREDIT', 'is_system' => true],
            ['code' => '201.03', 'name' => 'Simpanan Sukarela', 'type' => 'LIABILITY', 'normal_balance' => 'CREDIT', 'is_system' => true],
            ['code' => '202.01', 'name' => 'Utang Konsinyasi', 'type' => 'LIABILITY', 'normal_balance' => 'CREDIT', 'is_system' => true],
            
            // EQUITY
            ['code' => '301.01', 'name' => 'Modal Awal', 'type' => 'EQUITY', 'normal_balance' => 'CREDIT', 'is_system' => true],
            ['code' => '302.01', 'name' => 'SHU Tahun Berjalan', 'type' => 'EQUITY', 'normal_balance' => 'CREDIT', 'is_system' => true],
            
            // REVENUE
            ['code' => '401.01', 'name' => 'Pendapatan Penjualan Toko', 'type' => 'REVENUE', 'normal_balance' => 'CREDIT', 'is_system' => true],
            ['code' => '401.02', 'name' => 'Pendapatan Penjualan Kantin', 'type' => 'REVENUE', 'normal_balance' => 'CREDIT', 'is_system' => true],
            ['code' => '402.01', 'name' => 'Pendapatan Jasa Bunga Pinjaman', 'type' => 'REVENUE', 'normal_balance' => 'CREDIT', 'is_system' => true],
            ['code' => '403.01', 'name' => 'Pendapatan Layanan Jasa', 'type' => 'REVENUE', 'normal_balance' => 'CREDIT', 'is_system' => true],
            
            // EXPENSES
            ['code' => '501.01', 'name' => 'HPP Toko', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'is_system' => true],
            ['code' => '501.02', 'name' => 'HPP Kantin', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'is_system' => true],
            ['code' => '502.01', 'name' => 'Beban Komisi Staf', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'is_system' => true],
            ['code' => '503.01', 'name' => 'Beban Operasional', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'is_system' => false],
            // NEW: Beban Admin Bank (Untuk potongan QRIS)
            ['code' => '503.02', 'name' => 'Beban Administrasi Bank', 'type' => 'EXPENSE', 'normal_balance' => 'DEBIT', 'is_system' => true],
        ];

        DB::table('accounts')->insert($accounts);
    }
}
