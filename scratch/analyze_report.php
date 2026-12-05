<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

echo "=== 1. CEK DEBIT VS KREDIT TOTAL KESELURUHAN (JOURNAL ENTRIES) ===" . PHP_EOL;
$totalDebits = JournalEntry::where('type', 'DEBIT')->sum('amount');
$totalCredits = JournalEntry::where('type', 'CREDIT')->sum('amount');
echo "Total Debit:  Rp " . number_format($totalDebits, 2) . PHP_EOL;
echo "Total Kredit: Rp " . number_format($totalCredits, 2) . PHP_EOL;
echo "Selisih Journal Entries Raw: Rp " . number_format($totalDebits - $totalCredits, 2) . PHP_EOL . PHP_EOL;

echo "=== 2. CEK TRANSAKSI DENGAN DEBIT != KREDIT TIDAK SEIMBANG ===" . PHP_EOL;
$unbalancedTrxs = DB::table('journal_entries')
    ->select('transaction_id', 
        DB::raw("SUM(CASE WHEN type = 'DEBIT' THEN amount ELSE 0 END) as tot_debit"),
        DB::raw("SUM(CASE WHEN type = 'CREDIT' THEN amount ELSE 0 END) as tot_credit")
    )
    ->groupBy('transaction_id')
    ->havingRaw("SUM(CASE WHEN type = 'DEBIT' THEN amount ELSE 0 END) != SUM(CASE WHEN type = 'CREDIT' THEN amount ELSE 0 END)")
    ->get();

if ($unbalancedTrxs->count() > 0) {
    foreach ($unbalancedTrxs as $unb) {
        $trx = Transaction::find($unb->transaction_id);
        $diff = $unb->tot_debit - $unb->tot_credit;
        echo "Trx ID: {$unb->transaction_id} | Invoice: " . ($trx->invoice_code ?? 'Manual/N/A') . " | Type: " . ($trx->type ?? 'N/A') . " | Debit: Rp " . number_format($unb->tot_debit, 2) . " | Credit: Rp " . number_format($unb->tot_credit, 2) . " | Selisih: Rp " . number_format($diff, 2) . PHP_EOL;
        echo "Notes: " . ($trx->notes ?? 'N/A') . PHP_EOL;
    }
} else {
    echo "Semua transaksi di database DEBIT == KREDIT 100% SEIMBANG!" . PHP_EOL;
}
echo PHP_EOL;

echo "=== 3. CEK SALDO PER AKUN DAN KATEGORI UNTUK NERACA ===" . PHP_EOL;
$accounts = Account::orderBy('code')->get();

$totalAsset = 0;
$totalLiability = 0;
$totalEquity = 0;
$totalRevenue = 0;
$totalExpense = 0;
$totalUncategorized = 0;

foreach ($accounts as $acc) {
    $debits = JournalEntry::where('account_id', $acc->id)->where('type', 'DEBIT')->sum('amount');
    $credits = JournalEntry::where('account_id', $acc->id)->where('type', 'CREDIT')->sum('amount');

    if ($debits == 0 && $credits == 0) continue;

    $bal = ($acc->normal_balance == 'DEBIT') ? ($debits - $credits) : ($credits - $debits);

    echo "{$acc->code} | {$acc->name} | Type: {$acc->type} | Normal: {$acc->normal_balance} | Debit: " . number_format($debits, 0) . " | Credit: " . number_format($credits, 0) . " | Bal: " . number_format($bal, 0) . PHP_EOL;

    switch ($acc->type) {
        case 'ASSET': $totalAsset += $bal; break;
        case 'LIABILITY': $totalLiability += $bal; break;
        case 'EQUITY': $totalEquity += $bal; break;
        case 'REVENUE': 
            // Cek jika normal_balance DEBIT (Contra Revenue seperti Retur Penjualan)
            if ($acc->normal_balance == 'DEBIT') {
                // $bal = debits - credits
                // Di Laba Rugi, Revenue = Sales - Retur.
                // Jika $bal adalah kontra-revenue (Retur), nilainya harus mengurangi revenue!
                // Mari cek nilainya.
            }
            $totalRevenue += ($acc->normal_balance == 'DEBIT' ? -$bal : $bal);
            break;
        case 'EXPENSE': 
            $totalExpense += ($acc->normal_balance == 'CREDIT' ? -$bal : $bal);
            break;
        default:
            $totalUncategorized += $bal;
            echo "--> WARN: AKUN TANPA TIPE TERDETEKSI: {$acc->code} - {$acc->name}" . PHP_EOL;
            break;
    }
}

echo PHP_EOL;
echo "--- SUMMARIES ---" . PHP_EOL;
echo "Total Asset:       Rp " . number_format($totalAsset, 2) . PHP_EOL;
echo "Total Liability:   Rp " . number_format($totalLiability, 2) . PHP_EOL;
echo "Total Equity:      Rp " . number_format($totalEquity, 2) . PHP_EOL;
echo "Total Revenue:     Rp " . number_format($totalRevenue, 2) . PHP_EOL;
echo "Total Expense:     Rp " . number_format($totalExpense, 2) . PHP_EOL;
$shu = $totalRevenue - $totalExpense;
echo "SHU / Laba Bersih: Rp " . number_format($shu, 2) . PHP_EOL;
echo "Pasiva (Liab + Eq + SHU): Rp " . number_format($totalLiability + $totalEquity + $shu, 2) . PHP_EOL;
echo "Aktiva (Asset):            Rp " . number_format($totalAsset, 2) . PHP_EOL;
echo "SELISIH NERACA:            Rp " . number_format($totalAsset - ($totalLiability + $totalEquity + $shu), 2) . PHP_EOL;
