<?php

namespace App\Livewire\Accounting;

use App\Models\Transaction;
use App\Models\Account;
use App\Models\ExpenseCategory;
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
    public $category_name; // Menggunakan nama kategori dari master
    public $payment_source = '101.01';

    // Filter
    public $search = '';

    public function create()
    {
        $this->reset(['amount', 'notes', 'category_name', 'payment_source']);
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'amount' => 'required|numeric|min:1000',
            'notes' => 'required|string|max:255',
            'category_name' => 'required|string',
            'payment_source' => 'required|exists:accounts,code',
        ]);

        DB::transaction(function () {
            // Sesuai permintaan: Semua kategori tetap masuk Akun 503.01
            // Kita gunakan tag [Category: UTILITY] agar tetap sinkron dengan TransactionObserver lama
            // Namun kita simpan nama kategori asli di deskripsi catatan.
            $formattedNotes = "[{$this->category_name}] " . $this->notes . " [Category: UTILITY] [Target: {$this->payment_source}]";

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
        $this->dispatch('notify', message: 'Biaya ' . $this->category_name . ' berhasil dicatat.');
    }

    public function render()
    {
        $paymentAccounts = Account::where('code', 'like', '101.%')->get();
        $categories = ExpenseCategory::active()->orderBy('name')->get();

        $expenses = Transaction::where('type', 'EXPENSE')
            ->where('notes', 'not like', '%[Category: SALARY]%')
            ->where(function($q) {
                $q->where('notes', 'like', '%' . $this->search . '%')
                  ->orWhere('invoice_code', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.accounting.expense-manager', [
            'expenses' => $expenses,
            'paymentAccounts' => $paymentAccounts,
            'categories' => $categories
        ]);
    }
}