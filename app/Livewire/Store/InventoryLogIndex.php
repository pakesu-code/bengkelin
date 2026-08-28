<?php

namespace App\Livewire\Store;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\InventoryLog;
use App\Models\User;
use App\Models\Product; // Untuk filter dropdown (opsional, jika list produk tidak ribuan)
use Carbon\Carbon;
use Livewire\Attributes\Title;

#[Title('Riwayat Mutasi Stok')]
class InventoryLogIndex extends Component
{
    use WithPagination;

    // Filters
    public $searchProduct = '';
    public $filterUser = '';
    public $filterType = '';
    public $dateStart;
    public $dateEnd;

    public function mount()
    {
        // Default filter: Bulan ini - fix invalid timestamp " 00:00:00" saat tanggal kosong
        $this->dateStart = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->dateEnd = Carbon::now()->endOfMonth()->format('Y-m-d');
    }

    // Reset pagination saat filter berubah
    public function updated($property)
    {
        if (in_array($property, ['searchProduct', 'filterUser', 'filterType', 'dateStart', 'dateEnd'])) {
            $this->resetPage();
        }
    }

    public function render()
    {
        // Fallback jika filter dikosongkan user -> hindari " 00:00:00" invalid syntax
        $start = $this->dateStart ?: Carbon::now()->startOfMonth()->format('Y-m-d');
        $end = $this->dateEnd ?: Carbon::now()->endOfMonth()->format('Y-m-d');

        $logs = InventoryLog::with(['product', 'user'])
            ->whereBetween('created_at', [$start . ' 00:00:00', $end . ' 23:59:59'])
            ->when($this->searchProduct, function ($q) {
                $q->whereHas('product', function ($sq) {
                    $sq->where('name', 'like', '%' . $this->searchProduct . '%')
                       ->orWhere('sku', 'like', '%' . $this->searchProduct . '%');
                });
            })
            ->when($this->filterUser, fn($q) => $q->where('user_id', $this->filterUser))
            ->when($this->filterType, fn($q) => $q->where('type', $this->filterType))
            ->latest()
            ->paginate(20);

        // Data untuk dropdown filter (di-cache 10 menit karena jarang berubah)
        $users = \Illuminate\Support\Facades\Cache::remember('inventory_log_users', 600, fn() =>
            User::whereHas('inventoryLogs')->orderBy('name')->get()
        );

        return view('livewire.store.inventory-log-index', [
            'logs' => $logs,
            'users' => $users
        ]);
    }
}