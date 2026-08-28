<?php

namespace App\Livewire\Bengkel;

use Livewire\Component;
use App\Models\ServiceOrder;
use Livewire\Attributes\Title;

#[Title('Detail Service Order')]
class ServiceOrderShow extends Component
{
    public $orderId;
    public $showPaymentModal = false;
    public $paymentMethod = 'CASH';

    public function mount($id)
    {
        $this->orderId = $id;
    }

    public function render()
    {
        $order = ServiceOrder::with(['customer', 'vehicle', 'technician', 'items.product', 'services.technician'])
            ->findOrFail($this->orderId);

        return view('livewire.bengkel.service-order-show', ['order' => $order]);
    }

    public function markPaid()
    {
        $order = ServiceOrder::findOrFail($this->orderId);
        $order->update([
            'payment_method' => $this->paymentMethod,
            'payment_status' => 'PAID',
        ]);

        // Create transaction for accounting
        \App\Models\Transaction::create([
            'customer_id' => $order->customer_id,
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'type' => 'SERVICE_FEE',
            'payment_method' => $this->paymentMethod,
            'status' => 'PAID',
            'total_amount' => $order->final_amount,
            'final_amount' => $order->final_amount,
            'notes' => "Service Order: {$order->invoice_code}",
        ]);

        $this->showPaymentModal = false;
        session()->flash('success', 'Pembayaran berhasil diproses.');
    }
}
