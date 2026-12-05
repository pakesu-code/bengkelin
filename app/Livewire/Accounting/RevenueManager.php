<?php

namespace App\Livewire\Accounting;

use App\Models\Transaction;
use App\Models\Account;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;

#[Title('Pendapatan Operasional')]
class RevenueManager extends Component
{
    use WithPagination;

    // State Form Tambah Pendapatan
    public $showModal = false;
    public $amount;
    public $notes;
    public $revenue_account = '403.01'; // Default: 403.01 PENDAPATAN LAINNYA
    public $payment_source = '101.01'; // Kas / Bank (Penerima Dana)

    // State Form Koreksi Jurnal
    public $showCorrectionModal = false;
    public $selectedTrxId;
    public $selectedTrxCode;
    public $correction_debit_account = '101.01';
    public $correction_credit_account = '403.01';
    public $correction_amount;
    public $correction_notes;

    // Filter
    public $search = '';

    public function create()
    {
        $this->reset(['amount', 'notes', 'revenue_account', 'payment_source']);
        $this->revenue_account = '403.01';
        $this->payment_source = '101.01';
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'amount' => 'required|numeric|min:1000',
            'revenue_account' => 'required|exists:accounts,code',
            'notes' => 'required|string|max:255',
            'payment_source' => 'required|exists:accounts,code',
        ]);

        DB::transaction(function () {
            $formattedNotes = $this->notes . " [RevenueAccount: {$this->revenue_account}] [Target: {$this->payment_source}]";

            Transaction::create([
                'user_id' => Auth::id(),
                'type' => 'OTHER_INCOME',
                'payment_method' => ($this->payment_source === '101.01' ? 'CASH' : 'TRANSFER'),
                'status' => 'PAID',
                'total_amount' => $this->amount,
                'final_amount' => $this->amount,
                'notes' => $formattedNotes,
            ]);
        });

        $this->showModal = false;
        $this->dispatch('notify', message: 'Pendapatan operasional berhasil dicatat.');
    }

    public function openCorrectionModal($trxId)
    {
        $trx = Transaction::with(['journalEntries.account'])->findOrFail($trxId);
        $this->selectedTrxId = $trx->id;
        $this->selectedTrxCode = $trx->invoice_code;
        $this->correction_amount = $trx->final_amount;

        $debitEntry = $trx->journalEntries->where('type', 'DEBIT')->first();
        $creditEntry = $trx->journalEntries->where('type', 'CREDIT')->first();

        // Default pembalik: Debet & Kredit di balik untuk membatalkan/mengkoreksi
        $this->correction_debit_account = $creditEntry ? $creditEntry->account->code : '403.01';
        $this->correction_credit_account = $debitEntry ? $debitEntry->account->code : '101.01';
        $this->correction_notes = "Koreksi Jurnal atas transaksi " . $trx->invoice_code;

        $this->showCorrectionModal = true;
    }

    public function saveCorrection()
    {
        $this->validate([
            'correction_debit_account' => 'required|exists:accounts,code',
            'correction_credit_account' => 'required|exists:accounts,code',
            'correction_amount' => 'required|numeric|min:1',
            'correction_notes' => 'required|string|max:255',
        ]);

        DB::transaction(function () {
            $formattedNotes = $this->correction_notes . " [RefTrx: {$this->selectedTrxCode}] [DebitAcc: {$this->correction_debit_account}] [CreditAcc: {$this->correction_credit_account}] [Target: {$this->correction_debit_account}]";

            Transaction::create([
                'user_id' => Auth::id(),
                'type' => 'JOURNAL_CORRECTION',
                'payment_method' => (str_contains($this->correction_debit_account, '101.02') ? 'TRANSFER' : 'CASH'),
                'status' => 'PAID',
                'total_amount' => $this->correction_amount,
                'final_amount' => $this->correction_amount,
                'notes' => $formattedNotes,
            ]);
        });

        $this->showCorrectionModal = false;
        $this->dispatch('notify', message: 'Koreksi jurnal berhasil dicatat sebagai transaksi baru.');
    }

    public function render()
    {
        $revenueAccounts = Account::where('type', 'REVENUE')
            ->whereIn('code', ['403.01'])
            ->orderBy('code')
            ->get();

        if ($revenueAccounts->isEmpty()) {
            $revenueAccounts = Account::where('code', 'like', '4%')->orderBy('code')->get();
        }

        $paymentAccounts = Account::where('code', 'like', '101.%')->get();
        $allAccounts = Account::orderBy('code')->get();

        $revenues = Transaction::with(['cashier'])
            ->whereIn('type', ['OTHER_INCOME', 'REVENUE', 'JOURNAL_CORRECTION'])
            ->where(function($q) {
                $q->where('notes', 'like', '%' . $this->search . '%')
                  ->orWhere('invoice_code', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.accounting.revenue-manager', [
            'revenues' => $revenues,
            'revenueAccounts' => $revenueAccounts,
            'paymentAccounts' => $paymentAccounts,
            'allAccounts' => $allAccounts,
        ]);
    }
}
