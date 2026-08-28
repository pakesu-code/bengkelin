<?php

namespace App\Livewire\Accounting;

use Livewire\Component;
use App\Models\Account;
use App\Models\JournalEntry;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Livewire\Attributes\Title;

#[Title('Analisis Rasio Keuangan')]
class FinancialRatio extends Component
{
    public $dateEnd;

    public function mount()
    {
        $this->dateEnd = Carbon::now()->format('Y-m-d');
    }

    /**
     * Mengambil saldo akumulatif per kategori akun
     */
    private function getCategoryBalance($type)
    {
        // Fix: Illegal operator when dateEnd is NULL/empty -> fallback ke now()
        $dateEnd = $this->dateEnd ?: Carbon::now()->format('Y-m-d');

        return DB::table('journal_entries')
            ->join('accounts', 'journal_entries.account_id', '=', 'accounts.id')
            ->where('accounts.type', $type)
            ->where('journal_entries.entry_date', '<=', $dateEnd)
            ->selectRaw("SUM(CASE 
                WHEN journal_entries.type = accounts.normal_balance THEN amount 
                ELSE -amount 
            END) as balance")
            ->value('balance') ?? 0;
    }

    /**
     * Kalkulasi Rasio Keuangan
     */
    public function getRatiosProperty()
    {
        $assets = (float) $this->getCategoryBalance('ASSET');
        $liabilities = (float) $this->getCategoryBalance('LIABILITY');
        $equities = (float) $this->getCategoryBalance('EQUITY');
        $revenues = (float) $this->getCategoryBalance('REVENUE');
        $expenses = (float) $this->getCategoryBalance('EXPENSE');

        // SHU = Pendapatan - Beban
        $shu = $revenues - $expenses;
        
        // Total Pasiva untuk ROI (Ekuitas + SHU)
        $totalEquityPlusShu = $equities + $shu;

        return [
            // 1. Rasio Likuiditas (Current Ratio)
            // Rumus: Harta Lancar / Kewajiban Lancar. (Asumsi semua Asset & Liability kita saat ini bersifat lancar)
            'current_ratio' => $liabilities > 0 ? ($assets / $liabilities) * 100 : 0,

            // 2. Rasio Solvabilitas (Debt to Equity Ratio)
            // Rumus: Total Hutang / Total Modal. Mengukur kemampuan koperasi melunasi semua hutang dengan modal sendiri.
            'debt_to_equity' => $totalEquityPlusShu > 0 ? ($liabilities / $totalEquityPlusShu) * 100 : 0,

            // 3. Rasio Profitabilitas (Net Profit Margin)
            // Rumus: SHU / Total Pendapatan. Mengukur efisiensi operasional.
            'net_profit_margin' => $revenues > 0 ? ($shu / $revenues) * 100 : 0,

            // 4. ROI (Return on Investment / Rentabilitas Modal Sendiri)
            // Rumus: SHU / Total Ekuitas. Mengukur tingkat pengembalian bagi modal anggota.
            'roi' => $totalEquityPlusShu > 0 ? ($shu / $totalEquityPlusShu) * 100 : 0,
            
            // Raw Data untuk Grafik
            'raw' => [
                'assets' => $assets,
                'liabilities' => $liabilities,
                'equity' => $totalEquityPlusShu,
                'shu' => $shu
            ]
        ];
    }

    public function render()
    {
        return view('livewire.accounting.financial-ratio', [
            'ratios' => $this->ratios
        ]);
    }
}