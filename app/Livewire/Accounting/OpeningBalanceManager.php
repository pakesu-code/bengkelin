<?php

namespace App\Livewire\Accounting;

use Livewire\Component;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;

#[Title('Setup Saldo Awal')]
class OpeningBalanceManager extends Component
{
    // Form State
    public $showModal = false;
    public $account_id;
    public $amount;
    public $notes;
    public $entry_date;

    public function mount()
    {
        $this->entry_date = date('Y-01-01'); // Default awal tahun
    }

    public function create()
    {
        $this->reset(['account_id', 'amount', 'notes']);
        $this->showModal = true;
    }

    /**
     * Menyimpan Saldo Awal ke Ledger
     */
    public function save()
    {
        $this->validate([
            'account_id' => 'required|exists:accounts,id',
            'amount' => 'required|numeric|min:0',
            'entry_date' => 'required|date',
            'notes' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () {
            $account = Account::find($this->account_id);

            // Kita buat transaksi tipe 'INITIAL_STOCK' atau kita gunakan meta-tag 
            // agar Observer tahu ini adalah saldo awal yang berpasangan dengan Modal (301.01)
            Transaction::create([
                'user_id' => Auth::id(),
                'type' => 'SAVING_DEPOSIT', // Kita gunakan tipe ini agar masuk sebagai penerimaan
                'payment_method' => ($account->code === '101.01' ? 'CASH' : 'TRANSFER'),
                'status' => 'PAID',
                'total_amount' => $this->amount,
                'final_amount' => $this->amount,
                // Meta tag [Type: OPENING_BALANCE] akan memicu Jurnal: (D) Kas/Bank (K) Modal Awal
                'notes' => "Saldo Awal Akun: {$account->name}. " . ($this->notes ?? '') . " [Type: OPENING_BALANCE] [Target: {$account->code}]",
                'created_at' => $this->entry_date . ' 00:00:00',
            ]);
        });

        $this->showModal = false;
        $this->dispatch('notify', message: 'Saldo awal berhasil disuntikkan ke Buku Besar.');
    }

    public function render()
    {
        // Hanya ambil akun tipe ASSET (Kas/Bank)
        $accounts = Account::where('type', 'ASSET')
            ->where('code', 'like', '101.%')
            ->orderBy('code')
            ->get();

        // Riwayat suntikan saldo awal
        $history = Transaction::where('notes', 'like', '%[Type: OPENING_BALANCE]%')
            ->latest()
            ->get();

        return view('livewire.accounting.opening-balance-manager', [
            'accounts' => $accounts,
            'history' => $history
        ]);
    }
}