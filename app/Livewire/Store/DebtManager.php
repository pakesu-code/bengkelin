<?php

namespace App\Livewire\Store;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Account;
use App\Models\JournalEntry;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;

#[Title('Manajemen Kasbon Toko')]
class DebtManager extends Component
{
    use WithPagination;

    public $searchCustomer = '';
    public $showPaymentModal = false;
    public $selectedTransaction = null;
    public $payment_method = 'CASH';

    public function openPaymentModal($transactionId)
    {
        $this->selectedTransaction = Transaction::with('customer')->find($transactionId);
        $this->showPaymentModal = true;
    }

    public function processPayment()
    {
        if (!$this->selectedTransaction) return;

        DB::transaction(function () {
            $trx = $this->selectedTransaction;

            // 1. Update Status Transaksi jadi PAID
            $trx->update([
                'status' => 'PAID',
                'updated_at' => now(), // Tanggal pelunasan
            ]);

            // 2. Buat Jurnal Pelunasan Manual
            // Karena TransactionObserver hanya jalan saat 'created', pelunasan susulan harus dijurnal manual di sini.
            
            // Debit: Kas (Uang Masuk)
            $cashAcc = Account::where('code', '101.01')->first();
            JournalEntry::create([
                'transaction_id' => $trx->id,
                'account_id' => $cashAcc->id,
                'type' => 'DEBIT',
                'amount' => $trx->final_amount,
                'entry_date' => now(),
                'description' => "Pelunasan Kasbon " . $trx->invoice_code
            ]);

            // Kredit: Piutang Kasbon (Utang Berkurang)
            $receivableAcc = Account::where('code', '102.02')->first();
            JournalEntry::create([
                'transaction_id' => $trx->id,
                'account_id' => $receivableAcc->id,
                'type' => 'CREDIT',
                'amount' => $trx->final_amount,
                'entry_date' => now(),
                'description' => "Pelunasan Kasbon " . $trx->invoice_code
            ]);
        });

        $this->showPaymentModal = false;
        $this->dispatch('notify', message: 'Kasbon berhasil dilunasi!');
    }

    public function render()
    {
        // Ambil Transaksi Toko/Kantin yang Statusnya UNPAID (Utang)
        $debts = Transaction::with('customer')
            ->whereIn('type', ['STORE_SALE', 'CANTEEN_SALE'])
            ->where('status', '!=', 'PAID') // UNPAID or PENDING
            ->when($this->searchCustomer, function($q) {
                $q->whereHas('customer', fn($sq) => $sq->where('name', 'like', '%'.$this->searchCustomer.'%'));
            })
            ->latest()
            ->paginate(10);

        return view('livewire.store.debt-manager', [
            'debts' => $debts
        ]);
    }
}