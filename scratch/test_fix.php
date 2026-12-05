<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Account;
use App\Models\JournalEntry;

function getAccountBalance($accountId, $isPeriod = false, $dateStart = '2026-10-01', $dateEnd = '2026-10-03')
{
    $acc = Account::find($accountId);
    
    $queryDebit = JournalEntry::where('account_id', $accountId);
    $queryCredit = JournalEntry::where('account_id', $accountId);

    if ($isPeriod) {
        $queryDebit->whereBetween('entry_date', [$dateStart, $dateEnd]);
        $queryCredit->whereBetween('entry_date', [$dateStart, $dateEnd]);
    } else {
        $queryDebit->where('entry_date', '<=', $dateEnd);
        $queryCredit->where('entry_date', '<=', $dateEnd);
    }

    $debits = $queryDebit->where('type', 'DEBIT')->sum('amount');
    $credits = $queryCredit->where('type', 'CREDIT')->sum('amount');

    if ($acc->normal_balance == 'DEBIT') {
        return (float) $debits - $credits;
    } else {
        return (float) $credits - $debits;
    }
}

$dateEnd = '2026-10-03';

$assets = Account::where('type', 'ASSET')->orderBy('code')->get();
$totalAsset = 0;
foreach ($assets as $acc) {
    $bal = getAccountBalance($acc->id, false, '2026-10-01', $dateEnd);
    $acc->current_balance = $bal;
    $netBal = ($acc->normal_balance == 'CREDIT') ? -$bal : $bal;
    $totalAsset += $netBal;
}

$liabilities = Account::where('type', 'LIABILITY')->orderBy('code')->get();
$totalLiability = 0;
foreach ($liabilities as $acc) {
    $bal = getAccountBalance($acc->id, false, '2026-10-01', $dateEnd);
    $acc->current_balance = $bal;
    $netBal = ($acc->normal_balance == 'DEBIT') ? -$bal : $bal;
    $totalLiability += $netBal;
}

$equities = Account::where('type', 'EQUITY')->orderBy('code')->get();
$totalEquity = 0;
foreach ($equities as $acc) {
    $bal = getAccountBalance($acc->id, false, '2026-10-01', $dateEnd);
    $acc->current_balance = $bal;
    $netBal = ($acc->normal_balance == 'DEBIT') ? -$bal : $bal;
    $totalEquity += $netBal;
}

$revSum = Account::where('type', 'REVENUE')->get()->sum(function($a) use ($dateEnd) {
    $bal = getAccountBalance($a->id, false, '2026-10-01', $dateEnd);
    return ($a->normal_balance == 'DEBIT') ? -$bal : $bal;
});

$expSum = Account::where('type', 'EXPENSE')->get()->sum(function($a) use ($dateEnd) {
    $bal = getAccountBalance($a->id, false, '2026-10-01', $dateEnd);
    return ($a->normal_balance == 'CREDIT') ? -$bal : $bal;
});

$shuCurrent = $revSum - $expSum;
$totalEquity += $shuCurrent;

$diff = $totalAsset - ($totalLiability + $totalEquity);

echo "=== HASIL PERHITUNGAN NERACA DENGAN PERBAIKAN AKUN KONTRA ===" . PHP_EOL;
echo "Total Harta (Aset):  Rp " . number_format($totalAsset, 2) . PHP_EOL;
echo "Total Kewajiban:     Rp " . number_format($totalLiability, 2) . PHP_EOL;
echo "Total Ekuitas + SHU: Rp " . number_format($totalEquity, 2) . PHP_EOL;
echo "Total Pasiva:        Rp " . number_format($totalLiability + $totalEquity, 2) . PHP_EOL;
echo "SELISIH NERACA:      Rp " . number_format($diff, 2) . PHP_EOL;
if (abs($diff) < 0.01) {
    echo "SUCCESS: NERACA 100% BALANCE (SEIMBANG)!" . PHP_EOL;
} else {
    echo "ERROR: MASIH ADA SELISIH!" . PHP_EOL;
}
