<?php

namespace App\Livewire\Accounting;

use Livewire\Component;
use App\Models\Account;
use App\Models\JournalEntry;
use Livewire\Attributes\Title;

#[Title('Laporan Keuangan')]
class FinancialReport extends Component
{
    public $reportType = 'INCOME_STATEMENT'; // INCOME_STATEMENT or BALANCE_SHEET
    public $dateStart = null;
    public $dateEnd = null;

    public function mount()
    {
        // Default: Awal bulan ini sampai hari ini
        $this->dateStart = date('Y-m-01');
        $this->dateEnd = date('Y-m-d');
    }

    /**
     * Helper Hitung Saldo Akhir per Akun
     * $isPeriod: 
     * - true: Hitung mutasi dalam rentang tanggal (Untuk Laba Rugi)
     * - false: Hitung saldo akhir kumulatif sampai dateEnd (Untuk Neraca)
     */
    private function getAccountBalance($accountId, $isPeriod = false)
    {
        $acc = Account::find($accountId);
        
        $queryDebit = JournalEntry::where('account_id', $accountId);
        $queryCredit = JournalEntry::where('account_id', $accountId);

        if ($isPeriod) {
            $queryDebit->whereBetween('entry_date', [$this->dateStart, $this->dateEnd]);
            $queryCredit->whereBetween('entry_date', [$this->dateStart, $this->dateEnd]);
        } else {
            $queryDebit->where('entry_date', '<=', $this->dateEnd);
            $queryCredit->where('entry_date', '<=', $this->dateEnd);
        }

        $debits = $queryDebit->where('type', 'DEBIT')->sum('amount');
        $credits = $queryCredit->where('type', 'CREDIT')->sum('amount');

        if ($acc->normal_balance == 'DEBIT') {
            return (float) $debits - $credits;
        } else {
            return (float) $credits - $debits;
        }
    }

    /**
     * Helper Hitung Saldo Net per Akun yang Sudah Memperhitungkan Contra Account
     */
    private function getCategoryNetBalance($acc, $isPeriod = false)
    {
        $bal = $this->getAccountBalance($acc->id, $isPeriod);

        $standardNormalBalance = match($acc->type) {
            'ASSET', 'EXPENSE' => 'DEBIT',
            'LIABILITY', 'EQUITY', 'REVENUE' => 'CREDIT',
            default => 'DEBIT',
        };

        return ($acc->normal_balance === $standardNormalBalance) ? $bal : -$bal;
    }

    public function render()
    {
        $reportData = [];
        
        // --- LAPORAN LABA RUGI (SHU) ---
        // Menggunakan filter periode (dateStart - dateEnd)
        if ($this->reportType == 'INCOME_STATEMENT') {
            $revenues = Account::where('type', 'REVENUE')->orderBy('code')->get();
            $totalRevenue = 0;
            foreach ($revenues as $acc) {
                $bal = $this->getCategoryNetBalance($acc, true); // true = Periode
                $acc->current_balance = $bal;
                $totalRevenue += $bal;
            }

            $expenses = Account::where('type', 'EXPENSE')->orderBy('code')->get();
            $totalExpense = 0;
            foreach ($expenses as $acc) {
                $bal = $this->getCategoryNetBalance($acc, true); // true = Periode
                $acc->current_balance = $bal;
                $totalExpense += $bal;
            }

            $netIncome = $totalRevenue - $totalExpense; 

            $reportData = [
                'revenues' => $revenues,
                'totalRevenue' => $totalRevenue,
                'expenses' => $expenses,
                'totalExpense' => $totalExpense,
                'netIncome' => $netIncome
            ];
        }

        // --- NERACA (POSISI KEUANGAN) ---
        // Menggunakan saldo kumulatif (Snapshot per dateEnd)
        elseif ($this->reportType == 'BALANCE_SHEET') {
            $assets = Account::where('type', 'ASSET')->orderBy('code')->get();
            $totalAsset = 0;
            foreach ($assets as $acc) {
                $bal = $this->getCategoryNetBalance($acc, false); // false = Kumulatif
                $acc->current_balance = $bal;
                $totalAsset += $bal;
            }

            $liabilities = Account::where('type', 'LIABILITY')->orderBy('code')->get();
            $totalLiability = 0;
            foreach ($liabilities as $acc) {
                $bal = $this->getCategoryNetBalance($acc, false);
                $acc->current_balance = $bal;
                $totalLiability += $bal;
            }

            $equities = Account::where('type', 'EQUITY')->orderBy('code')->get();
            $totalEquity = 0;
            foreach ($equities as $acc) {
                $bal = $this->getCategoryNetBalance($acc, false);
                $acc->current_balance = $bal;
                $totalEquity += $bal;
            }

            // Hitung SHU Akumulatif (Semua Waktu) agar Neraca Balance
            // Kita gunakan false (kumulatif) juga untuk Revenue & Expense di sini
            $revSum = Account::where('type', 'REVENUE')->get()->sum(fn($a) => $this->getCategoryNetBalance($a, false));
            $expSum = Account::where('type', 'EXPENSE')->get()->sum(fn($a) => $this->getCategoryNetBalance($a, false));
            $shuCurrent = $revSum - $expSum;
            
            $totalEquity += $shuCurrent;

            $reportData = [
                'assets' => $assets,
                'totalAsset' => $totalAsset,
                'liabilities' => $liabilities,
                'totalLiability' => $totalLiability,
                'equities' => $equities,
                'totalEquity' => $totalEquity,
                'shu_current' => $shuCurrent
            ];
        }

        return view('livewire.accounting.financial-report', [
            'data' => $reportData,
            'reportType' => $this->reportType,
            'dateStart' => $this->dateStart,
            'dateEnd' => $this->dateEnd,
        ]);
    }
}