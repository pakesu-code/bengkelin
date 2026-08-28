<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Models\Account;
use App\Models\JournalEntry;

class TransactionObserver
{
    public function created(Transaction $transaction): void
    {
        if ($transaction->status === 'PENDING') {
            return;
        }
        $this->processJournalEntry($transaction);
    }

    public function updated(Transaction $transaction): void
    {
        if ($transaction->wasChanged('status') && $transaction->status === 'PAID') {
            $exists = JournalEntry::where('transaction_id', $transaction->id)->exists();
            if (!$exists) {
                $this->processJournalEntry($transaction);
            }
        }
    }

    private function processJournalEntry(Transaction $transaction)
    {
        $cashBankCode = '101.01';
        if (in_array($transaction->payment_method, ['TRANSFER', 'QRIS'])) {
            $cashBankCode = '101.02';
        }
        
        if (preg_match('/\[Target:\s*([\d\.]+)\]/', $transaction->notes, $matches)) {
            $cashBankCode = $matches[1];
        }

        preg_match('/\[Debit:\s*([\d\.]+)\]/', $transaction->notes, $debMatches);
        preg_match('/\[Credit:\s*([\d\.]+)\]/', $transaction->notes, $creMatches);

        if (!empty($debMatches) && !empty($creMatches)) {
            $this->createEntry($transaction, $debMatches[1], 'DEBIT', $transaction->final_amount);
            $this->createEntry($transaction, $creMatches[1], 'CREDIT', $transaction->final_amount);
            return;
        }

        if (str_contains($transaction->notes, '[Type: OPENING_BALANCE]')) {
            $this->createEntry($transaction, $cashBankCode, 'DEBIT', $transaction->final_amount, "Inisialisasi Saldo Awal");
            $this->createEntry($transaction, '301.01', 'CREDIT', $transaction->final_amount, "Penyeimbang Saldo Awal (Ekuitas)");
            return;
        }

        $isDebt = in_array($transaction->payment_method, ['DEBT', 'POTONG_GAJI']);

        // --- PENJUALAN (TOKO / SERVICE) ---
        if (in_array($transaction->type, ['STORE_SALE', 'SERVICE_FEE'])) {
            if ($isDebt) {
                $creditAcc = '204.01';
                $descRevenue = "Pendapatan Ditangguhkan (" . $transaction->type . ")";
            } else {
                $creditAcc = match($transaction->type) {
                    'STORE_SALE'  => '401.01',
                    'SERVICE_FEE' => '403.01',
                    default       => '401.01'
                };
                $descRevenue = "Pendapatan " . ucwords(strtolower(str_replace('_', ' ', $transaction->type)));
            }
            $this->createEntry($transaction, $creditAcc, 'CREDIT', $transaction->final_amount, $descRevenue);

            if (in_array($transaction->payment_method, ['TRANSFER', 'QRIS'])) {
                $feeAmount = (float) $transaction->final_amount * 0.007; 
                $this->createEntry($transaction, '101.02', 'DEBIT', $transaction->final_amount - $feeAmount, "Bank Net");
                if ($feeAmount > 0) $this->createEntry($transaction, '503.02', 'DEBIT', $feeAmount, "Beban MDR");
            } elseif ($transaction->payment_method === 'CASH') {
                $this->createEntry($transaction, '101.01', 'DEBIT', $transaction->final_amount, "Kas Tunai");
            } else {
                $this->createEntry($transaction, '102.02', 'DEBIT', $transaction->final_amount, "Piutang Pelanggan");
            }

            if ($transaction->type === 'SERVICE_FEE' && preg_match('/\[Commission:\s*([\d\.]+)\]/', $transaction->notes, $matches)) {
                $commAmount = (float) $matches[1];
                if ($commAmount > 0) {
                    $this->createEntry($transaction, '502.01', 'DEBIT', $commAmount, "Beban Komisi Teknisi");
                    $creditComm = $isDebt ? '202.02' : $cashBankCode;
                    $this->createEntry($transaction, $creditComm, 'CREDIT', $commAmount, "Penyisihan Komisi");
                }
            }
        }

        // --- EXPENSE ---
        elseif ($transaction->type === 'EXPENSE') {
            $acc = str_contains($transaction->notes, '[Category: SALARY]') ? '503.03' : (str_contains($transaction->notes, '[Category: UTILITY]') ? '503.01' : '503.02');
            $this->createEntry($transaction, $acc, 'DEBIT', $transaction->final_amount);
            $this->createEntry($transaction, $cashBankCode, 'CREDIT', $transaction->final_amount);
        }

        // --- PEMBELIAN / STOCK ---
        elseif ($transaction->type === 'PURCHASE_RETURN') {
            $debitAcc = str_contains($transaction->notes, '[Mode: DEBT_REDUCTION]') ? '202.01' : $cashBankCode;
            $this->createEntry($transaction, $debitAcc, 'DEBIT', $transaction->final_amount, "Penerimaan Dana Retur");
            $this->createEntry($transaction, '103.01', 'CREDIT', $transaction->final_amount, "Pengurangan Persediaan (Retur)");
            return;
        }
        elseif ($transaction->type === 'STORE_PURCHASE') {
            $this->createEntry($transaction, '103.01', 'DEBIT', $transaction->final_amount);
            $this->createEntry($transaction, $cashBankCode, 'CREDIT', $transaction->final_amount);
        }
        elseif (in_array($transaction->type, ['INITIAL_STOCK', 'STOCK_DAMAGE', 'INVENTORY_ADJUSTMENT'])) {
            if ($transaction->type === 'INITIAL_STOCK') {
                $this->createEntry($transaction, '103.01', 'DEBIT', $transaction->final_amount);
                $this->createEntry($transaction, '301.01', 'CREDIT', $transaction->final_amount);
            } elseif ($transaction->type === 'STOCK_DAMAGE') {
                $this->createEntry($transaction, '501.01', 'DEBIT', $transaction->final_amount);
                $this->createEntry($transaction, '103.01', 'CREDIT', $transaction->final_amount);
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
        elseif ($transaction->type === 'ASSET_DEPRECIATION') {
            $this->createEntry($transaction, '601.01', 'DEBIT', $transaction->final_amount);
            $this->createEntry($transaction, '104.02', 'CREDIT', $transaction->final_amount);
        }
    }

    public function processHppEntry($transaction, $item)
    {
        $buyPrice = $item->product ? $item->product->price_capital : 0;
        $hppValue = $buyPrice * $item->quantity;

        if ($hppValue > 0 && $transaction->type === 'STORE_SALE') {
            $this->createEntry($transaction, '501.01', 'DEBIT', $hppValue, "HPP: " . ($item->product->name ?? 'Item'));
            $creditAcc = '103.01';
            $this->createEntry($transaction, $creditAcc, 'CREDIT', $hppValue, "Stok Onderdil Keluar");
        }
    }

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
                'description' => $description ?? explode(' [', $trx->notes)[0] ?? 'Jurnal Otomatis'
            ]);
        }
    }
}
