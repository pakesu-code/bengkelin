<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Models\Account;
use App\Models\JournalEntry;
use Illuminate\Support\Facades\DB;

class TransactionObserver
{
    public function created(Transaction $transaction): void
    {
        if ($transaction->status === 'PENDING') return;

        $cashBankCode = '101.01'; 
        if (preg_match('/\[Target:\s*([\d\.]+)\]/', $transaction->notes, $matches)) {
            $cashBankCode = $matches[1];
        }

        // --- NEW LOGIC: PENERBITAN VOUCHER (ISSUANCE) ---
        if ($transaction->type === 'VOUCHER_ISSUANCE') {
            // Kredit: Selalu menambah Utang Voucher (203.01)
            $this->createEntry($transaction, '203.01', 'CREDIT', $transaction->final_amount, "Kewajiban Voucher");

            // Debit: Tergantung tipe (PROMO, SOLD, atau SHU)
            if (str_contains($transaction->notes, '[Type: SHU]')) {
                // JIKA DARI SHU: Debet akun SHU Tahun Berjalan (302.01)
                $this->createEntry($transaction, '302.01', 'DEBIT', $transaction->final_amount, "Distribusi SHU ke Voucher Anggota");
            } elseif (str_contains($transaction->notes, '[Type: PROMO]')) {
                $this->createEntry($transaction, '503.05', 'DEBIT', $transaction->final_amount, "Beban Voucher Promo");
            } else {
                // JIKA DIJUAL (SOLD): Cek Metode Pembayaran (Tetap seperti sebelumnya)
                if (in_array($transaction->payment_method, ['TRANSFER', 'QRIS'])) {
                    $feeAmount = (float) $transaction->final_amount * 0.007;
                    $netToBank = $transaction->final_amount - $feeAmount;
                    $this->createEntry($transaction, '101.02', 'DEBIT', $netToBank, "Penjualan Voucher (Bank Net)");
                    if ($feeAmount > 0) $this->createEntry($transaction, '503.02', 'DEBIT', $feeAmount, "Beban MDR Voucher");
                } else {
                    $this->createEntry($transaction, '101.01', 'DEBIT', $transaction->final_amount, "Penjualan Voucher (Tunai)");
                }
            }
        }
        
        // ... (Logika VOUCHER_EXPIRY dan Penjualan Toko/Kantin/Jasa tetap sama di bawah)
        elseif ($transaction->type === 'VOUCHER_EXPIRY') {
            $this->createEntry($transaction, '203.01', 'DEBIT', $transaction->final_amount, "Penghapusan Utang Voucher Kadaluarsa");
            $this->createEntry($transaction, '405.01', 'CREDIT', $transaction->final_amount, "Pendapatan Voucher Hangus");
        }
        elseif (in_array($transaction->type, ['STORE_SALE', 'CANTEEN_SALE', 'SERVICE_FEE', 'RENTAL_REVENUE'])) {
            // ... (Copy logic dari versi sebelumnya untuk pendapatan)
            $creditAcc = match($transaction->type) {
                'STORE_SALE'   => '401.01',
                'CANTEEN_SALE' => '401.02',
                'SERVICE_FEE'  => '403.01',
                'RENTAL_REVENUE' => '404.01',
                default        => '401.01'
            };
            $this->createEntry($transaction, $creditAcc, 'CREDIT', $transaction->final_amount);
            
            if ($transaction->payment_method === 'VOUCHER') {
                $this->createEntry($transaction, '203.01', 'DEBIT', $transaction->final_amount, "Redeem Voucher");
            } elseif (in_array($transaction->payment_method, ['TRANSFER', 'QRIS'])) {
                $feeAmount = (float) $transaction->final_amount * 0.007; 
                $this->createEntry($transaction, '101.02', 'DEBIT', $transaction->final_amount - $feeAmount);
                if ($feeAmount > 0) $this->createEntry($transaction, '503.02', 'DEBIT', $feeAmount);
            } elseif ($transaction->payment_method === 'CASH') {
                $this->createEntry($transaction, '101.01', 'DEBIT', $transaction->final_amount);
            } else {
                $this->createEntry($transaction, '102.02', 'DEBIT', $transaction->final_amount);
            }
        }
        // ... (Sisa logic Loan, Saving, Expense tetap dipertahankan)
    }

    private function createEntry($trx, $accCode, $type, $amount, $description = null)
    {
        $acc = Account::where('code', $accCode)->first();
        if (!$acc || $amount <= 0) return; 
        JournalEntry::create([
            'transaction_id' => $trx->id,
            'account_id' => $acc->id,
            'type' => $type,
            'amount' => $amount,
            'entry_date' => $trx->created_at->format('Y-m-d'),
            'description' => $description ?? explode(' [', $trx->notes)[0]
        ]);
    }
}