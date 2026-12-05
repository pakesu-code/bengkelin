<?php

namespace App\Livewire\Bengkel;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ServiceOrder;
use Livewire\Attributes\Title;

#[Title('Service Order')]
class ServiceOrderIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';

    public function render()
    {
        $orders = ServiceOrder::with(['customer', 'vehicle', 'technician'])
            ->when($this->search, fn($q) => $q->where('invoice_code', 'ilike', "%{$this->search}%")
                ->orWhereHas('customer', fn($cq) => $cq->where('name', 'ilike', "%{$this->search}%"))
            )
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(15);

        return view('livewire.bengkel.service-order-index', ['orders' => $orders]);
    }

    public function updateStatus($id, $status)
    {
        $order = ServiceOrder::findOrFail($id);
        $order->status = $status;
        if ($status === 'IN_PROGRESS' && !$order->started_at) {
            $order->started_at = now();
        } elseif ($status === 'COMPLETED' && !$order->completed_at) {
            $order->completed_at = now();
        } elseif ($status === 'DELIVERED') {
            $order->delivered_at = now();
            $order->payment_status = 'PAID';
        }
        $order->save();
        session()->flash('success', "Status service order berhasil diubah menjadi {$status}.");
    }
}
