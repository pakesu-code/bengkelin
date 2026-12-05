<?php

namespace App\Livewire\Accounting;

use App\Models\Transaction;
use App\Models\Account;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;

#[Title('Biaya Operasional')]
class ExpenseManager extends Component
{
    use WithPagination;

    // State Form
    public $showModal = false;
    
    // Input Form
    public $amount;
    public $notes;
    public $expense_account = '503.01'; // Pilihan Akun Beban (503.01, 504.01, 505.01)
    public $payment_source = '101.01';

    // State Form Koreksi Jurnal
    public $showCorrectionModal = false;
    public $selectedTrxId;
    public $selectedTrxCode;
    public $correction_debit_account = '101.01';
    public $correction_credit_account = '503.01';
    public $correction_amount;
    public $correction_notes;

    // Filter
    public $search = '';

    public function create()
    {
        $this->reset(['amount', 'notes', 'expense_account', 'payment_source']);
        $this->expense_account = '503.01';
        $this->payment_source = '101.01';
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'amount' => 'required|numeric|min:1000',
            'expense_account' => 'required|exists:accounts,code',
            'notes' => 'required|string|max:255',
            'payment_source' => 'required|exists:accounts,code',
        ]);

        DB::transaction(function () {
            $formattedNotes = $this->notes . " [ExpenseAccount: {$this->expense_account}] [Target: {$this->payment_source}]";

            Transaction::create([
                'user_id' => Auth::id(),
                'type' => 'EXPENSE',
                'payment_method' => ($this->payment_source === '101.01' ? 'CASH' : 'TRANSFER'),
                'status' => 'PAID',
                'total_amount' => $this->amount,
                'final_amount' => $this->amount,
                'notes' => $formattedNotes,
            ]);
        });

        $this->showModal = false;
        $this->dispatch('notify', message: 'Biaya pengeluaran berhasil dicatat.');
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
        $this->correction_debit_account = $creditEntry ? $creditEntry->account->code : '101.01';
        $this->correction_credit_account = $debitEntry ? $debitEntry->account->code : '503.01';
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
        $expenseAccounts = Account::where('type', 'EXPENSE')
            ->whereIn('code', ['502.01', '502.02', '503.01', '504.01', '505.01'])
            ->orderBy('code')
            ->get();

        $paymentAccounts = Account::where('code', 'like', '101.%')->get();
        $allAccounts = Account::orderBy('code')->get();

        $expenses = Transaction::with(['cashier'])
            ->whereIn('type', ['EXPENSE', 'JOURNAL_CORRECTION'])
            ->where('notes', 'not like', '%[Category: SALARY]%')
            ->where(function($q) {
                $q->where('notes', 'like', '%' . $this->search . '%')
                  ->orWhere('invoice_code', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.accounting.expense-manager', [
            'expenses' => $expenses,
            'expenseAccounts' => $expenseAccounts,
            'paymentAccounts' => $paymentAccounts,
            'allAccounts' => $allAccounts,
        ]);
    }
}