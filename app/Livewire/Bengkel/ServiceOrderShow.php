<?php

namespace App\Livewire\Bengkel;

use Livewire\Component;
use App\Models\Product;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderItem;
use App\Models\ServiceOrderService;
use Livewire\Attributes\Title;

#[Title('Detail Service Order')]
class ServiceOrderShow extends Component
{
    public $showAddItemModal = false; 
    public $orderId;
    public $showPaymentModal = false;
    public $paymentMethod = 'CASH';

      // Items (onderdil)
    public $items = [];
    public $searchProduct = '';
    public $searchResults = [];

    // Services (jasa)
    public $services = [];

     // Modal & Part Search State (for blade compatibility)
    public $showPartModal = false;
    public $showServiceModal = false;
    public $partSearch = '';
    public $searchedParts = [];
    public $selectedPartId = null;
    public $selectedPartName = '';
    public $selectedPartPrice = 0;
    public $partQuantity = 1;
    public $partDiscount = 0;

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

    
    public function searchProducts()
    {
        if (strlen($this->searchProduct) < 2) {
            $this->searchResults = [];
            return;
        }
        $this->searchResults = Product::where('type', 'GOODS')
            ->where('is_active', true)
            ->where(function ($q) {
                $q->where('name', 'ilike', "%{$this->searchProduct}%")
                  ->orWhere('sku', 'ilike', "%{$this->searchProduct}%");
            })
            ->limit(10)
            ->get();
    }

    // Blade expects searchParts() using partSearch
    public function searchParts()
    {
        $this->searchProduct = $this->partSearch;
        $this->searchProducts();
        $this->searchedParts = $this->searchResults;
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
    
    public function addItem($productId)
    {
        $product = Product::find($productId);
        if ($product) {
            $this->items[] = [
                'product_id' => $product->id,
                'item_name' => $product->name,
                'name' => $product->name,
                'price' => $product->price_selling,
                'quantity' => 1,
            ];
        }
        $this->searchResults = [];
        $this->searchProduct = '';
        $this->searchedParts = [];
        $this->partSearch = '';
    }

    public function addPart()
    {
        if ($this->selectedPartId) {
            $price = (float) $this->selectedPartPrice;
            // apply discount if any
            if ($this->partDiscount > 0) {
                $price = $price * (1 - $this->partDiscount / 100);
            }
            $this->items[] = [
                'product_id' => $this->selectedPartId,
                'item_name' => $this->selectedPartName,
                'name' => $this->selectedPartName,
                'price' => $price,
                'quantity' => (int) $this->partQuantity ?: 1,
            ];
        }
        $this->reset(['partSearch', 'searchedParts', 'selectedPartId', 'selectedPartName', 'selectedPartPrice', 'partQuantity', 'partDiscount', 'searchProduct', 'searchResults']);
        $this->partQuantity = 1;
        $this->partDiscount = 0;
        $this->showPartModal = false;
    }


    public function updateStatus($newStatus)
    {
        $order = ServiceOrder::findOrFail($this->orderId);
        $order->update([
            'status' => $newStatus,
            ]);
    }

    public function processPayment()//markPaid()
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
