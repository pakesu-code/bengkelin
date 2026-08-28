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
        // 1. Tentukan Akun Kas/Bank Utama (Debit/Credit)
        // Default: 101.01 (Kas Koperasi). Bisa diarahkan via tag di notes: [Target: 101.02]
        $cashBankCode = '101.01';
        if ($transaction->payment_method === 'QRIS' || $transaction->payment_method === 'TRANSFER') {
            $cashBankCode = '101.02'; // Arahkan ke Bank BCA
        }
        
        if (preg_match('/\[Target:\s*([\d\.]+)\]/', $transaction->notes, $matches)) {
            $cashBankCode = $matches[1];
        }

        // --- MULAI LOGIKA PENJURNALAN (Hanya satu blok per tipe transaksi) ---

        // Cek apakah metode pembayaran adalah hutang (Kasbon/Potong Gaji)
        $isDebt = in_array($transaction->payment_method, ['DEBT', 'POTONG_GAJI']);

        // A. TRANSAKSI PENJUALAN & JASA (STORE, CANTEEN, SERVICE)
        if (in_array($transaction->type, ['STORE_SALE', 'CANTEEN_SALE', 'SERVICE_FEE', 'RENTAL_REVENUE'])) {
            
            // 1. KREDIT: Penentuan Akun Pendapatan
            if ($isDebt) {
                $creditAcc = '204.01'; // Pendapatan Belum Terealisasi
                $descRevenue = "Pendapatan Ditangguhkan (" . $transaction->type . ")";
            } else {
                $creditAcc = match($transaction->type) {
                    'STORE_SALE'   => '401.01',
                    'CANTEEN_SALE' => '401.02',
                    'SERVICE_FEE'  => '403.01',
                    'RENTAL_REVENUE' => '404.01', // Akun Pendapatan Sewa
                    default        => '401.01'
                };
                $descRevenue = "Pendapatan " . ucwords(strtolower(str_replace('_', ' ', $transaction->type)));
            }
            $this->createEntry($transaction, $creditAcc, 'CREDIT', $transaction->final_amount, $descRevenue);

            // 2. DEBIT: Penerimaan Dana
            if ($transaction->payment_method === 'QRIS' || $transaction->payment_method === 'TRANSFER') {
                // Potong Biaya MDR 0.7% untuk Transaksi QRIS/Bank
                $feeAmount = (float) $transaction->final_amount * 0.007;
                $netToBank = $transaction->final_amount - $feeAmount;
                
                // Debit Bank (Net)
                $this->createEntry($transaction, '101.02', 'DEBIT', $netToBank, "Penerimaan Bank (Net QRIS)");
                
                // Debit Beban Administrasi Bank/MDR
                if ($feeAmount > 0) {
                    $this->createEntry($transaction, '503.02', 'DEBIT', $feeAmount, "Beban MDR QRIS");
                }
            } 
            elseif ($transaction->payment_method === 'CASH') {
                $this->createEntry($transaction, '101.01', 'DEBIT', $transaction->final_amount, "Penerimaan Kas Tunai");
            } 
            else {
                $this->createEntry($transaction, '102.02', 'DEBIT', $transaction->final_amount, "Piutang Sewa/Kasbon");
            }

            // 3. Jurnal Komisi (Hanya jika tipe SERVICE_FEE)
            if ($transaction->type === 'SERVICE_FEE' && preg_match('/\[Commission:\s*([\d\.]+)\]/', $transaction->notes, $matches)) {
                $commAmount = (float) $matches[1];
                if ($commAmount > 0) {
                    $this->createEntry($transaction, '502.01', 'DEBIT', $commAmount, "Beban Komisi Staf");
                    $creditComm = $isDebt ? '202.02' : $cashBankCode;
                    $this->createEntry($transaction, $creditComm, 'CREDIT', $commAmount, "Penyisihan Komisi");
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
                $this->createEntry($transaction, '102.01', 'CREDIT', $principalAmount, "Angsuran Pokok Pinjaman");
            }
            // Kredit: Pendapatan Bunga (Jasa)
            if ($interestAmount > 0) {
                $this->createEntry($transaction, '402.01', 'CREDIT', $interestAmount, "Pendapatan Bunga");
            }
        }

        // C. SIMPANAN (Setoran)
        elseif ($transaction->type === 'SAVING_DEPOSIT') {
            $this->createEntry($transaction, $cashBankCode, 'DEBIT', $transaction->final_amount, "Penerimaan Setoran");
            
            $liabAcc = '201.03'; // Default Sukarela
            if (str_contains(strtoupper($transaction->notes), 'PRINCIPAL')) $liabAcc = '201.01';
            elseif (str_contains(strtoupper($transaction->notes), 'MANDATORY')) $liabAcc = '201.02';
            
            $this->createEntry($transaction, $liabAcc, 'CREDIT', $transaction->final_amount, "Kewajiban Simpanan");
        }

        // D. PENARIKAN SIMPANAN (Withdrawal)
        elseif ($transaction->type === 'SAVING_WITHDRAWAL') {
            $this->createEntry($transaction, '201.03', 'DEBIT', $transaction->final_amount, "Penarikan Simpanan");
            $this->createEntry($transaction, $cashBankCode, 'CREDIT', $transaction->final_amount, "Pengeluaran Kas");
        }

        // E. PENGGAJIAN & BIAYA UMUM (EXPENSE)
        elseif ($transaction->type === 'EXPENSE') {
            // Logika Pemetaan Beban Operasional yang Lebih Spesifik
            $expenseAcc = '503.02'; // Default: Operasional Lainnya
            
            if (str_contains($transaction->notes, '[Category: SALARY]')) {
                $expenseAcc = '503.03'; // Beban Gaji
            } elseif (str_contains($transaction->notes, '[Category: UTILITY]')) {
                $expenseAcc = '503.01'; // Beban Listrik, Air, & Internet
            }
            
            $this->createEntry($transaction, $expenseAcc, 'DEBIT', $transaction->final_amount, "Beban Operasional");
            $this->createEntry($transaction, $cashBankCode, 'CREDIT', $transaction->final_amount, "Pembayaran Kas/Bank");
        }

        // F. PEMBELIAN STOK / HPP LANGSUNG
        elseif (in_array($transaction->type, ['STORE_PURCHASE', 'CANTEEN_PURCHASE'])) {
            $debitAcc = ($transaction->type === 'STORE_PURCHASE') ? '103.01' : '501.02';
            $this->createEntry($transaction, $debitAcc, 'DEBIT', $transaction->final_amount);
            $this->createEntry($transaction, $cashBankCode, 'CREDIT', $transaction->final_amount);
        }

        // G. PENCAIRAN PINJAMAN (Disbursement)
        elseif ($transaction->type === 'LOAN_DISBURSEMENT') {
            $this->createEntry($transaction, '102.01', 'DEBIT', $transaction->final_amount, "Pemberian Pinjaman");
            $this->createEntry($transaction, $cashBankCode, 'CREDIT', $transaction->final_amount, "Pengeluaran Kas/Bank");
        }

        // H. PENYESUAIAN STOK (Opname)
        elseif (in_array($transaction->type, ['INITIAL_STOCK', 'STOCK_DAMAGE', 'INVENTORY_ADJUSTMENT'])) {
            if ($transaction->type === 'INITIAL_STOCK') {
                // Cek apakah ini Aset Tetap atau Persediaan Dagang
                $isAsset = str_contains($transaction->notes, '[Type: ASSET]');
                $debitAcc = $isAsset ? '104.01' : '103.01'; // 104.01 Inventaris, 103.01 Persediaan
                $label = $isAsset ? 'Saldo Awal Inventaris' : 'Saldo Awal Persediaan';

                $this->createEntry($transaction, $debitAcc, 'DEBIT', $transaction->final_amount, $label);
                $this->createEntry($transaction, '301.01', 'CREDIT', $transaction->final_amount, "Modal Awal (Equitas)");
            } elseif ($transaction->type === 'STOCK_DAMAGE') {
                $this->createEntry($transaction, '501.01', 'DEBIT', $transaction->final_amount, "Beban Barang Rusak");
                $this->createEntry($transaction, '103.01', 'CREDIT', $transaction->final_amount, "Pengurangan Stok");
            } elseif ($transaction->type === 'INVENTORY_ADJUSTMENT') {
                if (str_contains($transaction->notes, '[Dir: PLUS]')) {
                    $this->createEntry($transaction, '103.01', 'DEBIT', $transaction->final_amount);
                    $this->createEntry($transaction, '301.01', 'CREDIT', $transaction->final_amount);
                } else {
                    $this->createEntry($transaction, '501.01', 'DEBIT', $transaction->final_amount);
                    $this->createEntry($transaction, '103.01', 'CREDIT', $transaction->final_amount);
                }
            }
        }

        // --- LOGIKA BARU UNTUK PENYUSUTAN ---
        elseif ($transaction->type === 'ASSET_DEPRECIATION') {
            // Ambil kode akun dari notes (Contoh notes: "... [Debit: 601.01] [Credit: 104.02]")
            $debitAccCode = '601.01'; // Default: Beban Penyusutan
            $creditAccCode = '104.02'; // Default: Akumulasi Penyusutan

            if (preg_match('/\[Debit:\s*([\d\.]+)\]/', $transaction->notes, $matchesDebit)) {
                $debitAccCode = $matchesDebit[1];
            }
            if (preg_match('/\[Credit:\s*([\d\.]+)\]/', $transaction->notes, $matchesCredit)) {
                $creditAccCode = $matchesCredit[1];
            }

            // DEBIT: Akun Beban Penyusutan (Expense)
            $this->createEntry($transaction, $debitAccCode, 'DEBIT', $transaction->final_amount, 'Beban Penyusutan Periode Ini');
            
            // CREDIT: Akun Akumulasi Penyusutan (Contra Asset) -> Nilainya akan mengurangi total aset
            $this->createEntry($transaction, $creditAccCode, 'CREDIT', $transaction->final_amount, 'Akumulasi Penyusutan Aset');
        }
    }

    /**
     * Helper untuk membuat baris jurnal di tabel journal_entries.
     */
    private function createEntry($trx, $accCode, $type, $amount, $description = null)
    {
        $acc = Account::where('code', $accCode)->first();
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