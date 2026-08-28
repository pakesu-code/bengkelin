<?php

namespace App\Livewire\Accounting;

use Livewire\Component;
use App\Models\Account;
use App\Models\JournalEntry;
use Livewire\Attributes\Title;

#[Title('Buku Besar (General Ledger)')]
class GeneralLedger extends Component
{
    public $accountId;
    public $dateStart;
    public $dateEnd;

    public function mount()
    {
        $this->dateStart = date('Y-m-01');
        $this->dateEnd = date('Y-m-t');
        // Default akun pertama (biasanya Kas)
        $this->accountId = Account::first()->id ?? null;
    }

    public function render()
    {
        $accounts = Account::orderBy('code')->get();
        $entries = [];
        $runningBalance = 0;

        if ($this->accountId) {
            $selectedAccount = Account::find($this->accountId);
            
            // 1. Hitung Saldo Awal (Sebelum tanggal mulai)
            $prevEntries = JournalEntry::where('account_id', $this->accountId)
                ->where('entry_date', '<', $this->dateStart)
                ->get();
            
            foreach($prevEntries as $ent) {
                if ($selectedAccount->normal_balance == 'DEBIT') {
                    $runningBalance += ($ent->type == 'DEBIT' ? $ent->amount : -$ent->amount);
                } else {
                    $runningBalance += ($ent->type == 'CREDIT' ? $ent->amount : -$ent->amount);
                }
            }
            $openingBalance = $runningBalance;

            // 2. Ambil Transaksi Periode Ini
            $periodEntries = JournalEntry::with('transaction')
                ->where('account_id', $this->accountId)
                ->whereBetween('entry_date', [$this->dateStart, $this->dateEnd])
                ->orderBy('entry_date')
                ->get();

            // 3. Kalkulasi Saldo Berjalan
            $entries = $periodEntries->map(function($entry) use (&$runningBalance, $selectedAccount) {
                if ($selectedAccount->normal_balance == 'DEBIT') {
                    $runningBalance += ($entry->type == 'DEBIT' ? $entry->amount : -$entry->amount);
                } else {
                    $runningBalance += ($entry->type == 'CREDIT' ? $entry->amount : -$entry->amount);
                }
                $entry->current_balance = $runningBalance;
                return $entry;
            });
        }

        return view('livewire.accounting.general-ledger', [
            'accounts' => $accounts,
            'entries' => $entries ?? [],
            'openingBalance' => $openingBalance ?? 0,
            'selectedAccount' => $selectedAccount ?? null
        ]);
    }
}