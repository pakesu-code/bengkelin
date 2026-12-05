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
                $this->createEntry($transaction, $creditAcc, 'CREDIT', $transaction->final_amount, $descRevenue);
            } else {
                $partsRev = 0.0;
                $serviceRev = 0.0;

                if (preg_match('/\[PartsRevenue:\s*([\d\.]+)\]/', $transaction->notes, $prM)) {
                    $partsRev = (float) $prM[1];
                }
                if (preg_match('/\[ServiceRevenue:\s*([\d\.]+)\]/', $transaction->notes, $srM)) {
                    $serviceRev = (float) $srM[1];
                }

                if ($partsRev <= 0 && $serviceRev <= 0 && $transaction->items()->exists()) {
                    $pSub = (float) $transaction->items()->whereNotNull('product_id')->sum('subtotal');
                    $sSub = (float) $transaction->items()->whereNull('product_id')->sum('subtotal');
                    $totSub = $pSub + $sSub;
                    if ($totSub > 0) {
                        $partsRev = round($transaction->final_amount * ($pSub / $totSub), 2);
                        $serviceRev = round($transaction->final_amount - $partsRev, 2);
                    }
                }

                if ($partsRev > 0 && $serviceRev > 0) {
                    $this->createEntry($transaction, '401.01', 'CREDIT', $partsRev, "Pendapatan Toko (Sparepart)");
                    $this->createEntry($transaction, '402.01', 'CREDIT', $serviceRev, "Pendapatan Jasa Service");
                } elseif ($partsRev > 0) {
                    $this->createEntry($transaction, '401.01', 'CREDIT', $partsRev, "Pendapatan Toko (Sparepart)");
                } elseif ($serviceRev > 0) {
                    $this->createEntry($transaction, '402.01', 'CREDIT', $serviceRev, "Pendapatan Jasa Service");
                } else {
                    $creditAcc = match($transaction->type) {
                        'STORE_SALE'  => '401.01',
                        'SERVICE_FEE' => '402.01',
                        default       => '401.01'
                    };
                    $descRevenue = "Pendapatan " . ucwords(strtolower(str_replace('_', ' ', $transaction->type)));
                    $this->createEntry($transaction, $creditAcc, 'CREDIT', $transaction->final_amount, $descRevenue);
                }
            }

            if (in_array($transaction->payment_method, ['TRANSFER', 'QRIS'])) {
                $feeAmount = (float) $transaction->final_amount * 0.007; 
                $this->createEntry($transaction, '101.02', 'DEBIT', $transaction->final_amount - $feeAmount, "Bank Net");
                if ($feeAmount > 0) $this->createEntry($transaction, '504.01', 'DEBIT', $feeAmount, "Beban MDR");
            } elseif ($transaction->payment_method === 'CASH') {
                $this->createEntry($transaction, '101.01', 'DEBIT', $transaction->final_amount, "Kas Tunai");
            } else {
                $this->createEntry($transaction, '102.01', 'DEBIT', $transaction->final_amount, "Piutang Pelanggan");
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
            if (str_contains($transaction->notes, '[Category: SALARY]')) {
                $basicVal = 0.0;
                $bonusVal = 0.0;
                if (preg_match('/\[BasicSalary:\s*([\d\.]+)\]/', $transaction->notes, $bsM)) {
                    $basicVal = (float) $bsM[1];
                }
                if (preg_match('/\[BonusAllowance:\s*([\d\.]+)\]/', $transaction->notes, $baM)) {
                    $bonusVal = (float) $baM[1];
                }

                $cleanDesc = trim(preg_replace('/\[(ExpenseAccount|Category|Target|BasicSalary|BonusAllowance):[^\]]+\]/', '', $transaction->notes));

                if ($basicVal > 0 && $bonusVal > 0) {
                    $this->createEntry($transaction, '502.01', 'DEBIT', $basicVal, "Gaji Pokok: " . ($cleanDesc ?: "Gaji Pegawai"));
                    $this->createEntry($transaction, '502.02', 'DEBIT', $bonusVal, "Bonus Pegawai: " . ($cleanDesc ?: "Bonus Pegawai"));
                    $this->createEntry($transaction, $cashBankCode, 'CREDIT', $transaction->final_amount, $cleanDesc ?: "Pengeluaran Gaji & Bonus");
                } elseif ($bonusVal > 0 && $basicVal == 0) {
                    $this->createEntry($transaction, '502.02', 'DEBIT', $transaction->final_amount, "Beban Bonus Pegawai");
                    $this->createEntry($transaction, $cashBankCode, 'CREDIT', $transaction->final_amount, "Pengeluaran Bonus Pegawai");
                } else {
                    $this->createEntry($transaction, '502.01', 'DEBIT', $transaction->final_amount, $cleanDesc ?: "Beban Gaji Pegawai");
                    $this->createEntry($transaction, $cashBankCode, 'CREDIT', $transaction->final_amount, "Pengeluaran Gaji Pegawai");
                }
            } else {
                $debitAcc = '503.01'; // Default: Beban Operasional
                if (preg_match('/\[ExpenseAccount:\s*([\d\.]+)\]/', $transaction->notes, $accMatches)) {
                    $debitAcc = $accMatches[1];
                }

                $expAccModel = Account::where('code', $debitAcc)->first();
                $expAccName = $expAccModel ? $expAccModel->name : "Beban Pengeluaran";

                $cleanDesc = trim(preg_replace('/\[(ExpenseAccount|Category|Target):[^\]]+\]/', '', $transaction->notes));

                $this->createEntry($transaction, $debitAcc, 'DEBIT', $transaction->final_amount, $cleanDesc ?: $expAccName);
                $this->createEntry($transaction, $cashBankCode, 'CREDIT', $transaction->final_amount, $cleanDesc ?: "Pengeluaran Kas/Bank");
            }
        }

        // --- OTHER INCOME / REVENUE (PENDAPATAN OPERASIONAL / LAINNYA) ---
        elseif (in_array($transaction->type, ['OTHER_INCOME', 'REVENUE'])) {
            $creditAcc = '403.01'; // Default: Pendapatan Lainnya
            if (preg_match('/\[RevenueAccount:\s*([\d\.]+)\]/', $transaction->notes, $accMatches)) {
                $creditAcc = $accMatches[1];
            }

            $revAccModel = Account::where('code', $creditAcc)->first();
            $revAccName = $revAccModel ? $revAccModel->name : "Pendapatan Lainnya";

            $cleanDesc = trim(preg_replace('/\[(RevenueAccount|Category|Target):[^\]]+\]/', '', $transaction->notes));

            $this->createEntry($transaction, $cashBankCode, 'DEBIT', $transaction->final_amount, $cleanDesc ?: "Penerimaan Pendapatan");
            $this->createEntry($transaction, $creditAcc, 'CREDIT', $transaction->final_amount, $cleanDesc ?: $revAccName);
        }

        // --- KOREKSI JURNAL (JOURNAL CORRECTION) ---
        elseif (in_array($transaction->type, ['JOURNAL_CORRECTION', 'CORRECTION'])) {
            $debitAcc = '101.01';
            $creditAcc = '503.01';
            if (preg_match('/\[DebitAcc:\s*([\d\.]+)\]/', $transaction->notes, $dMatches)) {
                $debitAcc = $dMatches[1];
            }
            if (preg_match('/\[CreditAcc:\s*([\d\.]+)\]/', $transaction->notes, $cMatches)) {
                $creditAcc = $cMatches[1];
            }

            $cleanDesc = trim(preg_replace('/\[(RefTrx|DebitAcc|CreditAcc|Target):[^\]]+\]/', '', $transaction->notes));
            $refText = '';
            if (preg_match('/\[RefTrx:\s*([^\]]+)\]/', $transaction->notes, $rM)) {
                $refText = " (Ref: {$rM[1]})";
            }

            $this->createEntry($transaction, $debitAcc, 'DEBIT', $transaction->final_amount, ($cleanDesc ?: "Koreksi Jurnal") . $refText);
            $this->createEntry($transaction, $creditAcc, 'CREDIT', $transaction->final_amount, ($cleanDesc ?: "Koreksi Jurnal") . $refText);
        }

        // --- RETUR PEMBELIAN KE SUPPLIER (PURCHASE RETURN) ---
        elseif ($transaction->type === 'PURCHASE_RETURN') {
            $isDebtReduction = str_contains($transaction->notes, '[Mode: DEBT_REDUCTION]');
            $debitAcc = $isDebtReduction ? '201.04' : $cashBankCode;
            $descDebit = $isDebtReduction ? "Pengurangan Hutang Supplier" : "Penerimaan Dana Retur Pembelian";

            $this->createEntry($transaction, $debitAcc, 'DEBIT', $transaction->final_amount, $descDebit);
            $this->createEntry($transaction, '103.01', 'CREDIT', $transaction->final_amount, "Pengurangan Persediaan (Retur Supplier)");
        }

        // --- RETUR PENJUALAN (SALES RETURN) ---
        elseif ($transaction->type === 'SALES_RETURN') {
            $isDamaged = str_contains($transaction->notes, '[Condition: DAMAGED]');
            $hppValue = 0.0;
            if (preg_match('/\[HPP:\s*([\d\.]+)\]/', $transaction->notes, $hppM)) {
                $hppValue = (float) $hppM[1];
            }

            // 1. Pengembalian Dana Penjualan ke Customer
            $this->createEntry($transaction, '401.02', 'DEBIT', $transaction->final_amount, "Retur Penjualan Toko");
            $this->createEntry($transaction, $cashBankCode, 'CREDIT', $transaction->final_amount, "Pengembalian Dana Retur ke Customer");

            // 2. Penyesuaian Persediaan / HPP
            if ($hppValue > 0) {
                if ($isDamaged) {
                    $this->createEntry($transaction, '506.02', 'DEBIT', $hppValue, "Kerugian Barang Rusak / Retur");
                    $this->createEntry($transaction, '103.01', 'CREDIT', $hppValue, "Pengeluaran Persediaan (Barang Rusak Retur)");
                } else {
                    $this->createEntry($transaction, '103.01', 'DEBIT', $hppValue, "Pengembalian Persediaan (Barang Retur Layak Jual)");
                    $this->createEntry($transaction, '501.01', 'CREDIT', $hppValue, "Penyesuaian HPP Retur Penjualan");
                }
            }
        }

        // --- PENUKARAN BARANG (ITEM EXCHANGE) ---
        elseif ($transaction->type === 'ITEM_EXCHANGE') {
            preg_match('/\[OldPrice:\s*([\d\.]+)\]/', $transaction->notes, $opM);
            preg_match('/\[OldHPP:\s*([\d\.]+)\]/', $transaction->notes, $ohM);
            preg_match('/\[NewPrice:\s*([\d\.]+)\]/', $transaction->notes, $npM);
            preg_match('/\[NewHPP:\s*([\d\.]+)\]/', $transaction->notes, $nhM);

            $oldPrice = (float) ($opM[1] ?? 0);
            $oldHpp   = (float) ($ohM[1] ?? 0);
            $newPrice = (float) ($npM[1] ?? 0);
            $newHpp   = (float) ($nhM[1] ?? 0);

            // 1. Retur Barang Lama
            if ($oldPrice > 0) {
                $this->createEntry($transaction, '401.02', 'DEBIT', $oldPrice, "Retur Penjualan (Barang Lama)");
                $this->createEntry($transaction, $cashBankCode, 'CREDIT', $oldPrice, "Pengembalian Nilai Barang Lama");
            }

            // 2. Kembalikan HPP Barang Lama
            if ($oldHpp > 0) {
                $this->createEntry($transaction, '103.01', 'DEBIT', $oldHpp, "Pengembalian Persediaan (Barang Lama)");
                $this->createEntry($transaction, '501.01', 'CREDIT', $oldHpp, "Penyesuaian HPP (Barang Lama)");
            }

            // 3. Jual Barang Pengganti Baru
            if ($newPrice > 0) {
                $this->createEntry($transaction, $cashBankCode, 'DEBIT', $newPrice, "Penerimaan Nilai Barang Pengganti");
                $this->createEntry($transaction, '401.01', 'CREDIT', $newPrice, "Penjualan Toko (Barang Pengganti)");
            }

            // 4. HPP Barang Pengganti Baru
            if ($newHpp > 0) {
                $this->createEntry($transaction, '501.01', 'DEBIT', $newHpp, "HPP Barang Pengganti Baru");
                $this->createEntry($transaction, '103.01', 'CREDIT', $newHpp, "Pengeluaran Persediaan (Barang Pengganti Baru)");
            }
        }

        // --- KLAIM GARANSI (WARRANTY CLAIM) ---
        elseif ($transaction->type === 'WARRANTY_CLAIM') {
            $stage = 'CLAIM_FILED';
            if (preg_match('/\[Stage:\s*(CLAIM_FILED|REPLACED|REJECTED)\]/', $transaction->notes, $sM)) {
                $stage = $sM[1];
            }

            if ($stage === 'CLAIM_FILED') {
                $this->createEntry($transaction, '102.02', 'DEBIT', $transaction->final_amount, "Piutang Klaim Supplier (Garansi)");
                $this->createEntry($transaction, '103.01', 'CREDIT', $transaction->final_amount, "Pengeluaran Persediaan Klaim Garansi");
            } elseif ($stage === 'REPLACED') {
                $this->createEntry($transaction, '103.01', 'DEBIT', $transaction->final_amount, "Penerimaan Persediaan Pengganti Garansi");
                $this->createEntry($transaction, '102.02', 'CREDIT', $transaction->final_amount, "Pelunasan Klaim Supplier (Barang Pengganti)");
            } elseif ($stage === 'REJECTED') {
                $this->createEntry($transaction, '506.04', 'DEBIT', $transaction->final_amount, "Kerugian Barang Garansi Ditolak");
                $this->createEntry($transaction, '102.02', 'CREDIT', $transaction->final_amount, "Penghapusan Klaim Supplier (Garansi Ditolak)");
            }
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
            $this->createEntry($transaction, '506.01', 'DEBIT', $transaction->final_amount);
            $this->createEntry($transaction, '104.02', 'CREDIT', $transaction->final_amount);
        }
        // I. TRANSFER INTERNAL KAS <-> BANK
        elseif ($transaction->type === 'INTERNAL_TRANSFER') {
            $fromAcc = null;
            $toAcc = null;
            if (preg_match('/\[From:\s*([\d\.]+)\]/', $transaction->notes, $fromMatches)) {
                $fromAcc = $fromMatches[1];
            }
            if (preg_match('/\[To:\s*([\d\.]+)\]/', $transaction->notes, $toMatches)) {
                $toAcc = $toMatches[1];
            }

            $direction = 'CASH_TO_BANK'; // default fallback
            if (preg_match('/\[Direction:\s*(CASH_TO_BANK|BANK_TO_CASH)\]/', $transaction->notes, $matches)) {
                $direction = $matches[1];
            }

            if (!$fromAcc || !$toAcc) {
                if ($direction === 'CASH_TO_BANK') {
                    $fromAcc = '101.01';
                    $toAcc = '101.02';
                } else {
                    $fromAcc = '101.02';
                    $toAcc = '101.01';
                }
            }

            $toModel = Account::where('code', $toAcc)->first();
            $fromModel = Account::where('code', $fromAcc)->first();
            $toName = $toModel ? $toModel->name : $toAcc;
            $fromName = $fromModel ? $fromModel->name : $fromAcc;

            $userNotes = trim(preg_replace('/\[(Direction|From|To|Target):[^\]]+\]/', '', $transaction->notes));
            $noteText = $userNotes ? " ({$userNotes})" : "";

            if ($direction === 'CASH_TO_BANK') {
                $descDebit = "Setoran Tunai ke {$toName}{$noteText}";
                $descCredit = "Kas Disetor ke {$toName}{$noteText}";
            } else {
                $descDebit = "Penarikan Tunai dari {$fromName} ke {$toName}{$noteText}";
                $descCredit = "Dana Bank Ditarik Tunai{$noteText}";
            }

            $this->createEntry($transaction, $toAcc, 'DEBIT', $transaction->final_amount, $descDebit);
            $this->createEntry($transaction, $fromAcc, 'CREDIT', $transaction->final_amount, $descCredit);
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
            $entryDate = $trx->period ? \Carbon\Carbon::parse($trx->period)->format('Y-m-d') : ($trx->created_at ? $trx->created_at->format('Y-m-d') : date('Y-m-d'));
            JournalEntry::create([
                'transaction_id' => $trx->id,
                'account_id' => $acc->id,
                'type' => $type,
                'amount' => $amount,
                'entry_date' => $entryDate,
                'description' => $description ?? explode(' [', $trx->notes)[0] ?? 'Jurnal Otomatis'
            ]);
        }
    }
}
