<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Models\Account;
use App\Models\JournalEntry;
use Illuminate\Support\Facades\DB;

class TransactionObserver
{
    /**
     * Handle the Transaction "created" event.
     * Jantung otomatisasi akuntansi koperasi.
     */
    public function created(Transaction $transaction): void
    {
        // JIKA STATUS PENDING, JANGAN DIJURNAL DULU
        if ($transaction->status === 'PENDING') {
            return;
        }

        $this->processJournalEntry($transaction);

        // Trigger HPP Khusus Toko (Direct Sale / POS)
        // Kantin tidak perlu karena HPP diakui saat belanja bahan (CANTEEN_PURCHASE)
        if ($transaction->type === 'STORE_SALE') {
            $transaction->load('items.product');
            foreach ($transaction->items as $item) {
                $this->processHppEntry($transaction, $item);
            }
        }
    }

    /**
     * Handle the Transaction "updated" event.
     */
    public function updated(Transaction $transaction): void
    {
        // Memicu jurnal saat status berubah dari PENDING ke PAID
        if ($transaction->wasChanged('status') && $transaction->status === 'PAID') {
            $this->processJournalEntry($transaction);

            // Trigger HPP Khusus Toko (Online Order Approved)
            // KANTIN DIHAPUS DARI SINI
            if ($transaction->type === 'STORE_SALE') {
                $transaction->load('items.product');
                foreach ($transaction->items as $item) {
                    $this->processHppEntry($transaction, $item);
                }
            }
        }
    }

    /**
     * Logika Utama Penjurnalan
     */
    private function processJournalEntry(Transaction $transaction)
    {
        // 1. Tentukan Akun Kas/Bank Default (Debit/Credit)
        $cashBankCode = '101.01'; // Default Kas
        
        // Auto-switch ke Bank jika QRIS/Transfer
        if (in_array($transaction->payment_method, ['TRANSFER', 'QRIS'])) {
            $cashBankCode = '101.02';
        }
        
        // Override jika ada tag [Target: ...] di notes
        if (preg_match('/\[Target:\s*([\d\.]+)\]/', $transaction->notes, $matches)) {
            $cashBankCode = $matches[1];
        }

        // Cek status hutang (Kasbon/Potong Gaji)
        $isDebt = in_array($transaction->payment_method, ['DEBT', 'POTONG_GAJI']);

        // --- MULAI LOGIKA PENJURNALAN (Hanya satu blok per tipe transaksi) ---

        // --- NEW LOGIC: PENERBITAN VOUCHER (ISSUANCE) ---
        if ($transaction->type === 'VOUCHER_ISSUANCE') {
            // Kredit: Selalu menambah Utang Voucher (203.01)
            $this->createEntry($transaction, '203.01', 'CREDIT', $transaction->final_amount, "Penerbitan Voucher");

            // Debit: Tergantung tipe (PROMO, SOLD, atau SHU)
            if (str_contains($transaction->notes, '[Type: SHU]')) {
                // JIKA DARI SHU: Debet akun SHU Tahun Berjalan (302.01)
                $this->createEntry($transaction, '302.01', 'DEBIT', $transaction->final_amount, "Distribusi SHU ke Voucher Anggota");
            } elseif (str_contains($transaction->notes, '[Type: PROMO]')) {
                // Jika Promo -> Masuk Beban Promosi
                $this->createEntry($transaction, '503.05', 'DEBIT', $transaction->final_amount, "Beban Voucher Promo");
            } else {
                // JIKA DIJUAL (SOLD): Cek Metode Pembayaran
                if (in_array($transaction->payment_method, ['TRANSFER', 'QRIS'])) {
                    // Potong MDR 0.7% jika via Bank/QRIS
                    $feeAmount = (float) $transaction->final_amount * 0.007;
                    $netToBank = $transaction->final_amount - $feeAmount;
                    
                    $this->createEntry($transaction, '101.02', 'DEBIT', $netToBank, "Penjualan Voucher (Bank Net)");
                    if ($feeAmount > 0) {
                        $this->createEntry($transaction, '503.02', 'DEBIT', $feeAmount, "Beban MDR Penjualan Voucher");
                    }
                } else {
                    // Jika Tunai
                    $this->createEntry($transaction, '101.01', 'DEBIT', $transaction->final_amount, "Penjualan Voucher (Tunai)");
                }
            }
        }

        // --- NEW LOGIC: VOUCHER KADALUARSA (EXPIRY) ---
        elseif ($transaction->type === 'VOUCHER_EXPIRY') {
            // Debit: Utang Voucher Berkurang (203.01)
            $this->createEntry($transaction, '203.01', 'DEBIT', $transaction->final_amount, "Penghapusan Utang Voucher Kadaluarsa");
            // Kredit: Pendapatan Lain-lain (405.01)
            $this->createEntry($transaction, '405.01', 'CREDIT', $transaction->final_amount, "Pendapatan Voucher Hangus");
        }

        // A. TRANSAKSI PENJUALAN, JASA, & SEWA (PENDAPATAN)
        elseif (in_array($transaction->type, ['STORE_SALE', 'CANTEEN_SALE', 'SERVICE_FEE', 'RENTAL_REVENUE'])) {
            
            // 1. KREDIT: Pendapatan (Revenue)
            if ($isDebt) {
                $creditAcc = '204.01'; // Pendapatan Ditangguhkan
                $descRevenue = "Pendapatan Ditangguhkan (" . $transaction->type . ")";
            } else {
                $creditAcc = match($transaction->type) {
                    'STORE_SALE'   => '401.01',
                    'CANTEEN_SALE' => '401.02',
                    'SERVICE_FEE'  => '403.01',
                    'RENTAL_REVENUE' => '404.01',
                    default        => '401.01'
                };
                $descRevenue = "Pendapatan " . ucwords(strtolower(str_replace('_', ' ', $transaction->type)));
            }
            $this->createEntry($transaction, $creditAcc, 'CREDIT', $transaction->final_amount, $descRevenue);

            // 2. DEBIT: Penerimaan Dana (Asset)
            if ($transaction->payment_method === 'VOUCHER') {
                // Debit: Utang Voucher Berkurang (203.01)
                $this->createEntry($transaction, '203.01', 'DEBIT', $transaction->final_amount, "Redeem Voucher");
            } 
            elseif (in_array($transaction->payment_method, ['TRANSFER', 'QRIS'])) {
                $feeAmount = (float) $transaction->final_amount * 0.007; // MDR 0.7%
                $netToBank = $transaction->final_amount - $feeAmount;
                
                $this->createEntry($transaction, '101.02', 'DEBIT', $netToBank, "Penerimaan Bank (Net)");
                if ($feeAmount > 0) {
                    $this->createEntry($transaction, '503.02', 'DEBIT', $feeAmount, "Beban Admin MDR");
                }
            } 
            elseif ($transaction->payment_method === 'CASH') {
                $this->createEntry($transaction, '101.01', 'DEBIT', $transaction->final_amount, "Penerimaan Kas Tunai");
            } 
            else {
                // Kasus Piutang/Kasbon
                $this->createEntry($transaction, '102.02', 'DEBIT', $transaction->final_amount, "Piutang Anggota");
            }

            // 3. KHUSUS JASA: Jurnal Beban Komisi (Bagi Hasil)
            if ($transaction->type === 'SERVICE_FEE') {
                if (preg_match('/\[Commission:\s*([\d\.]+)\]/', $transaction->notes, $matches)) {
                    $commAmount = (float) $matches[1];
                    if ($commAmount > 0) {
                        // Debit: Beban Komisi
                        $this->createEntry($transaction, '502.01', 'DEBIT', $commAmount, "Beban Komisi Pelaksana");
                        
                        // Kredit: Utang Komisi (jika kasbon) atau Keluar Kas (jika tunai)
                        if ($isDebt) {
                            $this->createEntry($transaction, '202.02', 'CREDIT', $commAmount, "Hutang Komisi Staf");
                        } else {
                            $this->createEntry($transaction, $cashBankCode, 'CREDIT', $commAmount, "Penyisihan Komisi");
                        }
                    }
                }
            }
        }

        // B. PEMBAYARAN PINJAMAN (Angsuran)
        elseif ($transaction->type === 'LOAN_PAYMENT') {
            $interestAmount = 0;
            if (preg_match('/\[Interest:\s*([\d\.]+)\]/', $transaction->notes, $matches)) {
                $interestAmount = (float) $matches[1];
            }
            $principalAmount = $transaction->final_amount - $interestAmount;

            // Debit: Kas Masuk
            $this->createEntry($transaction, $cashBankCode, 'DEBIT', $transaction->final_amount, "Penerimaan Angsuran");
            // Kredit: Piutang Berkurang (Pokok)
            if ($principalAmount > 0) {
                $this->createEntry($transaction, '102.01', 'CREDIT', $principalAmount, "Pokok Pinjaman");
            }
            // Kredit: Pendapatan Bunga (Jasa)
            if ($interestAmount > 0) {
                $this->createEntry($transaction, '402.01', 'CREDIT', $interestAmount, "Pendapatan Bunga");
            }
        }

        // C. PENGGAJIAN & BIAYA UMUM (EXPENSE)
        elseif ($transaction->type === 'EXPENSE') {
            $expenseAcc = '503.02'; // Default Umum
            if (str_contains($transaction->notes, '[Category: SALARY]')) {
                $expenseAcc = '503.03';
            } elseif (str_contains($transaction->notes, '[Category: UTILITY]')) {
                $expenseAcc = '503.01';
            }
            
            $this->createEntry($transaction, $expenseAcc, 'DEBIT', $transaction->final_amount, "Beban Operasional");
            $this->createEntry($transaction, $cashBankCode, 'CREDIT', $transaction->final_amount, "Pembayaran Biaya");
        }

        // D. SIMPANAN (Setoran)
        elseif ($transaction->type === 'SAVING_DEPOSIT') {
            $this->createEntry($transaction, $cashBankCode, 'DEBIT', $transaction->final_amount, "Setoran Simpanan");
            $liabAcc = '201.03';
            if (str_contains(strtoupper($transaction->notes), 'PRINCIPAL')) $liabAcc = '201.01';
            elseif (str_contains(strtoupper($transaction->notes), 'MANDATORY')) $liabAcc = '201.02';
            $this->createEntry($transaction, $liabAcc, 'CREDIT', $transaction->final_amount);
        }

        // E. PENARIKAN SIMPANAN
        elseif ($transaction->type === 'SAVING_WITHDRAWAL') {
            $this->createEntry($transaction, '201.03', 'DEBIT', $transaction->final_amount, "Penarikan Simpanan");
            $this->createEntry($transaction, $cashBankCode, 'CREDIT', $transaction->final_amount, "Pengeluaran Kas");
        }

        // F. PEMBELIAN STOK / HPP LANGSUNG
        elseif (in_array($transaction->type, ['STORE_PURCHASE', 'CANTEEN_PURCHASE'])) {
            $debitAcc = ($transaction->type === 'STORE_PURCHASE') ? '103.01' : '501.02';
            $this->createEntry($transaction, $debitAcc, 'DEBIT', $transaction->final_amount, "Pembelian Stok/Bahan");
            $this->createEntry($transaction, $cashBankCode, 'CREDIT', $transaction->final_amount, "Pengeluaran Kas");
        }

        // G. PENCAIRAN PINJAMAN
        elseif ($transaction->type === 'LOAN_DISBURSEMENT') {
            $this->createEntry($transaction, '102.01', 'DEBIT', $transaction->final_amount, "Pencairan Pinjaman");
            $this->createEntry($transaction, $cashBankCode, 'CREDIT', $transaction->final_amount, "Pengeluaran Kas");
        }

        // H. PENYESUAIAN STOK (Opname, Awal, Rusak)
        elseif (in_array($transaction->type, ['INITIAL_STOCK', 'STOCK_DAMAGE', 'INVENTORY_ADJUSTMENT'])) {
            if ($transaction->type === 'INITIAL_STOCK') {
                $isAsset = str_contains($transaction->notes, '[Type: ASSET]');
                $debitAcc = $isAsset ? '104.01' : '103.01';
                $this->createEntry($transaction, $debitAcc, 'DEBIT', $transaction->final_amount, "Saldo Awal Aset/Stok");
                $this->createEntry($transaction, '301.01', 'CREDIT', $transaction->final_amount, "Modal Awal");
            } 
            elseif ($transaction->type === 'STOCK_DAMAGE') {
                $this->createEntry($transaction, '501.01', 'DEBIT', $transaction->final_amount, "Beban Barang Rusak");
                $this->createEntry($transaction, '103.01', 'CREDIT', $transaction->final_amount, "Pengurangan Stok");
            } 
            elseif ($transaction->type === 'INVENTORY_ADJUSTMENT') {
                if (str_contains($transaction->notes, '[Dir: PLUS]')) {
                    $this->createEntry($transaction, '103.01', 'DEBIT', $transaction->final_amount, "Koreksi Stok (Tambah)");
                    $this->createEntry($transaction, '301.01', 'CREDIT', $transaction->final_amount, "Penyesuaian Modal");
                } else {
                    $this->createEntry($transaction, '501.01', 'DEBIT', $transaction->final_amount, "Koreksi Stok (Kurang)");
                    $this->createEntry($transaction, '103.01', 'CREDIT', $transaction->final_amount, "Pengurangan Stok");
                }
            }
        }
        
        // I. PENYUSUTAN ASET
        elseif ($transaction->type === 'ASSET_DEPRECIATION') {
            $this->createEntry($transaction, '601.01', 'DEBIT', $transaction->final_amount, "Beban Penyusutan");
            $this->createEntry($transaction, '104.02', 'CREDIT', $transaction->final_amount, "Akumulasi Penyusutan");
        }
    }

    /**
     * Logic HPP (HANYA UNTUK STORE_SALE)
     */
    private function processHppEntry($transaction, $item)
    {
        $buyPrice = $item->product ? $item->product->price_capital : 0;
        $hppValue = $buyPrice * $item->quantity;

        // Pastikan hanya STORE_SALE yang diproses di sini
        if ($hppValue > 0 && $transaction->type === 'STORE_SALE') {
            $hppAccCode = '501.01'; // HPP Toko
            $inventoryAccCode = '103.01'; // Persediaan Toko
            
            $isConsignment = ($item->product && $item->product->ownership_type === 'consignment');
            $creditAcc = $isConsignment ? '202.01' : $inventoryAccCode;
            $desc = $isConsignment ? "Utang Konsinyasi" : "Stok Keluar";

            $this->createEntry($transaction, $hppAccCode, 'DEBIT', $hppValue, "HPP: " . ($item->product->name ?? 'Item'));
            $this->createEntry($transaction, $creditAcc, 'CREDIT', $hppValue, $desc);
        }
    }

    private function createEntry($trx, $accCode, $type, $amount, $description = null)
    {
        $acc = Account::where('code', $accCode)->first();
        // Fallback safety
        if (!$acc) $acc = Account::where('code', '101.01')->first(); 
        
        if ($acc && $amount > 0) {
            JournalEntry::create([
                'transaction_id' => $trx->id,
                'account_id' => $acc->id,
                'type' => $type,
                'amount' => $amount,
                'entry_date' => $trx->created_at->format('Y-m-d'),
                'description' => $description ?? explode(' [', $trx->notes)[0] ?? 'Auto Journal'
            ]);
        }
    }
}