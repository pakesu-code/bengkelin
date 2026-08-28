<?php

namespace App\Livewire\Services;

use Livewire\Component;
use App\Models\User;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Livewire\Attributes\Title;

#[Title('Laporan Komisi Staf')]
class CommissionReport extends Component
{
    public $dateStart;
    public $dateEnd;
    public $selectedExecutor = null;

    public function mount()
    {
        // Default bulan ini - fix invalid timestamp saat tanggal kosong
        $this->dateStart = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->dateEnd = Carbon::now()->endOfMonth()->format('Y-m-d');
    }

    public function getReportDataProperty()
    {
        // Fallback jika filter dikosongkan -> hindari invalid input syntax timestamp
        $start = $this->dateStart ?: Carbon::now()->startOfMonth()->format('Y-m-d');
        $end = $this->dateEnd ?: Carbon::now()->endOfMonth()->format('Y-m-d');

        return TransactionItem::query()
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->join('users', 'transaction_items.executor_id', '=', 'users.id')
            ->whereNotNull('transaction_items.executor_id')
            ->whereBetween('transactions.created_at', [$start . ' 00:00:00', $end . ' 23:59:59'])
            ->when($this->selectedExecutor, function($q) {
                $q->where('transaction_items.executor_id', $this->selectedExecutor);
            })
            ->select(
                'users.id as user_id',
                'users.name as executor_name',
                DB::raw('COUNT(transaction_items.id) as total_jobs'),
                DB::raw('SUM(transaction_items.commission_amount) as total_commission')
            )
            ->groupBy('users.id', 'users.name')
            ->orderBy('total_commission', 'desc')
            ->get();
    }

    public function render()
    {
        $executors = User::where('is_active', true)->orderBy('name')->get();

        return view('livewire.services.commission-report', [
            'executors' => $executors,
            'report' => $this->reportData
        ]);
    }
}
