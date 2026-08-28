<?php

namespace App\Livewire\Finance;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Transaction;
use Livewire\Attributes\Title;

#[Title('Riwayat Transaksi')]
class TransactionHistory extends Component
{
    use WithPagination;

    public $search = '';
    public $filterType = '';
    public $dateStart = '';
    public $dateEnd = '';

    public function render()
    {
        $transactions = Transaction::with(['customer', 'cashier'])
            ->when($this->search, function($q) {
                $q->where('invoice_code', 'like', '%'.$this->search.'%')
                  ->orWhereHas('customer', fn($sq) => $sq->where('name', 'like', '%'.$this->search.'%'));
            })
            ->when($this->filterType, fn($q) => $q->where('type', $this->filterType))
            ->when($this->dateStart, fn($q) => $q->whereDate('created_at', '>=', $this->dateStart))
            ->when($this->dateEnd, fn($q) => $q->whereDate('created_at', '<=', $this->dateEnd))
            ->latest()
            ->paginate(15);

        return view('livewire.finance.transaction-history', [
            'transactions' => $transactions
        ]);
    }
}