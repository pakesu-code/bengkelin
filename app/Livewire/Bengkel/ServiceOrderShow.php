<?php

namespace App\Livewire\Bengkel;

use Livewire\Component;
use App\Models\Product;
use App\Models\Technician;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderItem;
use App\Models\ServiceOrderService;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\InventoryLog;
use App\Models\CashierShift;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;

#[Title('Detail Service Order')]
class ServiceOrderShow extends Component
{
    public $orderId;

    // Payment state
    public $showPaymentModal = false;
    public $paymentMethod = 'CASH';
    public $paymentAmount = 0;
    public $paymentNotes = '';

    // Part Modal & Search State
    public $showPartModal = false;
    public $partSearch = '';
    public $searchedParts = [];
    public $selectedPartId = null;
    public $selectedPartName = '';
    public $selectedPartPrice = 0;
    public $partQuantity = 1;
    public $partDiscount = 0;

    // Service Modal State
    public $showServiceModal = false;
    public $serviceName = '';
    public $servicePrice = 0;
    public $serviceDescription = '';
    public $serviceTechnicianId = '';

    public function mount($id)
    {
        $this->orderId = $id;
    }

    public function updatedPartSearch()
    {
        if (strlen($this->partSearch) < 2) {
            $this->searchedParts = [];
            return;
        }

        $this->searchedParts = Product::where('type', 'GOODS')
            ->where('is_active', true)
            ->where(function ($q) {
                $q->where('name', 'ilike', "%{$this->partSearch}%")
                  ->orWhere('sku', 'ilike', "%{$this->partSearch}%");
            })
            ->limit(10)
            ->get();
    }

    public function selectPart($id)
    {
        $product = Product::find($id);
        if ($product) {
            $this->selectedPartId = $product->id;
            $this->selectedPartName = $product->name;
            $this->selectedPartPrice = $product->price_selling;
        }
        $this->searchedParts = [];
    }

    public function addPart()
    {
        if ($this->selectedPartId) {
            $order = ServiceOrder::findOrFail($this->orderId);
            $price = (float) $this->selectedPartPrice;
            if ($this->partDiscount > 0) {
                $price = $price * (1 - $this->partDiscount / 100);
            }
            $qty = (int) $this->partQuantity > 0 ? (int) $this->partQuantity : 1;

            $existingItem = ServiceOrderItem::where('service_order_id', $order->id)
                ->where('product_id', $this->selectedPartId)
                ->first();

            if ($existingItem) {
                $existingItem->quantity += $qty;
                $existingItem->price = $price;
                $existingItem->subtotal = $existingItem->quantity * $price;
                $existingItem->save();
            } else {
                ServiceOrderItem::create([
                    'service_order_id' => $order->id,
                    'product_id' => $this->selectedPartId,
                    'item_name' => $this->selectedPartName,
                    'price' => $price,
                    'quantity' => $qty,
                    'subtotal' => $qty * $price,
                ]);
            }

            $order->recalculateTotal();
            session()->flash('success', 'Item onderdil berhasil ditambahkan.');
        }

        $this->reset(['partSearch', 'searchedParts', 'selectedPartId', 'selectedPartName', 'selectedPartPrice', 'partQuantity', 'partDiscount']);
        $this->partQuantity = 1;
        $this->partDiscount = 0;
        $this->showPartModal = false;
    }

    public function addService()
    {
        $this->validate([
            'serviceName' => 'required|string|min:2',
            'servicePrice' => 'required|numeric|min:0',
        ]);

        $order = ServiceOrder::findOrFail($this->orderId);

        ServiceOrderService::create([
            'service_order_id' => $order->id,
            'technician_id' => $this->serviceTechnicianId ?: $order->technician_id,
            'service_name' => $this->serviceName,
            'cost' => (float) $this->servicePrice,
        ]);

        $order->recalculateTotal();

        $this->reset(['serviceName', 'servicePrice', 'serviceDescription', 'serviceTechnicianId']);
        $this->showServiceModal = false;
        session()->flash('success', 'Jasa service berhasil ditambahkan.');
    }

    public function deleteItem($itemId)
    {
        $item = ServiceOrderItem::where('service_order_id', $this->orderId)->find($itemId);
        if ($item) {
            $item->delete();
            $order = ServiceOrder::findOrFail($this->orderId);
            $order->recalculateTotal();
            session()->flash('success', 'Item berhasil dihapus.');
        }
    }

    public function deleteService($serviceId)
    {
        $svc = ServiceOrderService::where('service_order_id', $this->orderId)->find($serviceId);
        if ($svc) {
            $svc->delete();
            $order = ServiceOrder::findOrFail($this->orderId);
            $order->recalculateTotal();
            session()->flash('success', 'Jasa berhasil dihapus.');
        }
    }

    public function updateStatus($newStatus)
    {
        $order = ServiceOrder::findOrFail($this->orderId);
        $order->update([
            'status' => $newStatus,
        ]);
        session()->flash('success', 'Status service order diperbarui.');
    }

    public function processPayment()
    {
        if (!CashierShift::getActiveShift(Auth::id())) {
            session()->flash('error', 'Pembayaran Servis Ditolak: Anda belum membuka shift kasir! Silakan buka kas shift terlebih dahulu.');
            $this->showPaymentModal = false;
            return;
        }

        $order = ServiceOrder::with(['items.product', 'services.technician'])->findOrFail($this->orderId);

        if ($order->payment_status === 'PAID') {
            session()->flash('error', 'Service order ini sudah dibayar.');
            $this->showPaymentModal = false;
            return;
        }

        $paymentMethodUpper = strtoupper($this->paymentMethod ?? 'CASH');

        DB::transaction(function () use ($order, $paymentMethodUpper) {
            // 1. Update status Service Order
            $order->update([
                'payment_method' => $paymentMethodUpper,
                'payment_status' => 'PAID',
                'status' => 'DELIVERED',
                'delivered_at' => now(),
            ]);

            // Target Account tagging for TransactionObserver journal entry
            $targetAcc = match ($paymentMethodUpper) {
                'TRANSFER', 'QRIS' => '101.02',
                default => '101.01',
            };

            $partsCost = (float) ($order->parts_cost ?? 0);
            $serviceCost = (float) ($order->service_cost ?? 0);
            $discount = (float) ($order->discount ?? 0);
            $subtotal = $partsCost + $serviceCost;

            if ($subtotal > 0 && $discount > 0) {
                $partsNet = round($order->final_amount * ($partsCost / $subtotal), 2);
                $servicesNet = round($order->final_amount - $partsNet, 2);
            } else {
                $partsNet = $partsCost;
                $servicesNet = $serviceCost;
            }

            $totalCommission = $order->services->sum('commission_amount');
            $notes = "Service Order: {$order->invoice_code} [Target: {$targetAcc}] [PartsRevenue: {$partsNet}] [ServiceRevenue: {$servicesNet}]";
            if ($totalCommission > 0) {
                $notes .= " [Commission: {$totalCommission}]";
            }
            if ($this->paymentNotes) {
                $notes .= " - {$this->paymentNotes}";
            }

            // 2. Simpan Header Transaksi (Transaction)
            $transaction = Transaction::create([
                'customer_id' => $order->customer_id,
                'user_id' => Auth::id() ?? $order->user_id,
                'type' => 'STORE_SALE',
                'payment_method' => $paymentMethodUpper,
                'status' => 'PAID',
                'total_amount' => $order->final_amount,
                'discount' => $order->discount,
                'final_amount' => $order->final_amount,
                'notes' => $notes,
            ]);

            // 3. Simpan Detail Item (TransactionItem) -> Triggers HPP Journal & Inventory Deduction
            foreach ($order->items as $item) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item->product_id,
                    'item_name' => $item->item_name,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'subtotal' => $item->subtotal,
                ]);

                if ($item->product_id) {
                    $product = Product::find($item->product_id);
                    if ($product) {
                        $stockBefore = $product->stock_current;
                        $product->decrement('stock_current', $item->quantity);

                        InventoryLog::create([
                            'product_id' => $product->id,
                            'user_id' => Auth::id() ?? $order->user_id,
                            'type' => 'sale',
                            'qty_change' => -$item->quantity,
                            'stock_before' => $stockBefore,
                            'stock_after' => $stockBefore - $item->quantity,
                            'note' => 'Service Order: ' . $order->invoice_code,
                        ]);
                    }
                }
            }

            // 4. Simpan Detail Jasa (TransactionItem)
            foreach ($order->services as $svc) {
                $rawExecutorId = $svc->technician_id ?: $order->technician_id;
                $validExecutorId = ($rawExecutorId && \App\Models\User::where('id', $rawExecutorId)->exists())
                    ? $rawExecutorId
                    : null;

                $itemName = 'Jasa: ' . $svc->service_name;
                if ($svc->technician) {
                    $itemName .= ' (' . $svc->technician->name . ')';
                }

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => null,
                    'executor_id' => $validExecutorId,
                    'item_name' => $itemName,
                    'quantity' => 1,
                    'price' => $svc->cost,
                    'commission_amount' => $svc->commission_amount ?? 0,
                    'subtotal' => $svc->cost,
                ]);
            }
        });

        $transaction = Transaction::where('notes', 'like', "%{$order->invoice_code}%")->first();
        if ($transaction) {
            $safeInvoice = str_replace('/', '-', $transaction->invoice_code);
            $this->dispatch('open-print-window', url: route('print.store-receipt', ['invoice' => $safeInvoice]));
        }

        $this->showPaymentModal = false;
        session()->flash('success', 'Pembayaran berhasil diproses dan transaksi telah tersimpan.');
    }

    public function printReceipt()
    {
        $order = ServiceOrder::findOrFail($this->orderId);
        $transaction = Transaction::where('notes', 'like', "%{$order->invoice_code}%")->first();
        $code = $transaction ? $transaction->invoice_code : $order->invoice_code;
        $safeInvoice = str_replace('/', '-', $code);
        $this->dispatch('open-print-window', url: route('print.store-receipt', ['invoice' => $safeInvoice]));
    }

    public function render()
    {
        $order = ServiceOrder::with(['customer', 'vehicle', 'technician', 'items.product', 'services.technician'])
            ->findOrFail($this->orderId);

        $technicians = Technician::where('is_active', true)->orderBy('name')->get();

        return view('livewire.bengkel.service-order-show', [
            'serviceOrder' => $order,
            'technicians' => $technicians,
        ]);
    }
}
