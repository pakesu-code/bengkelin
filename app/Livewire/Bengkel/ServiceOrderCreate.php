<?php

namespace App\Livewire\Bengkel;

use Livewire\Component;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Technician;
use App\Models\Product;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderItem;
use App\Models\ServiceOrderService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;

#[Title('Buat Service Order')]
class ServiceOrderCreate extends Component
{
    public $customerId = '';
    public $vehicleId = '';
    public $technicianId = '';
    public $complaint = '';
    public $discount = 0;
    public $notes = '';
    public $estimated_completion = null;

    public $customers = [];
    public $vehicles = [];
    public $technicians = [];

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

    // Service modal fields
    public $serviceName = '';
    public $serviceDescription = '';
    public $servicePrice = 0;

    public function mount()
    {
        $this->customers = Customer::where('is_active', true)->get();
        $this->technicians = Technician::where('is_active', true)->get();
    }

    public function updatedCustomerId()
    {
        $this->vehicles = Vehicle::where('customer_id', $this->customerId)->get();
        $this->vehicleId = '';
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

    public function searchParts()
    {
        $this->updatedPartSearch();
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
            $price = (float) $this->selectedPartPrice;
            if ($this->partDiscount > 0) {
                $price = $price * (1 - $this->partDiscount / 100);
            }
            $qty = (int) $this->partQuantity > 0 ? (int) $this->partQuantity : 1;
            
            // Cek apakah item sudah ada di list
            $existingIndex = null;
            foreach ($this->items as $idx => $item) {
                if (($item['product_id'] ?? null) == $this->selectedPartId) {
                    $existingIndex = $idx;
                    break;
                }
            }

            if ($existingIndex !== null) {
                $this->items[$existingIndex]['quantity'] += $qty;
                $this->items[$existingIndex]['subtotal'] = $this->items[$existingIndex]['quantity'] * $this->items[$existingIndex]['price'];
            } else {
                $this->items[] = [
                    'product_id' => $this->selectedPartId,
                    'item_name' => $this->selectedPartName,
                    'name' => $this->selectedPartName,
                    'price' => $price,
                    'quantity' => $qty,
                    'subtotal' => $qty * $price,
                ];
            }
        }
        $this->reset(['partSearch', 'searchedParts', 'selectedPartId', 'selectedPartName', 'selectedPartPrice', 'partQuantity', 'partDiscount', 'searchProduct', 'searchResults']);
        $this->partQuantity = 1;
        $this->partDiscount = 0;
        $this->showPartModal = false;
    }

    public function addItem($productId)
    {
        $product = Product::find($productId);
        if ($product) {
            $this->items[] = [
                'product_id' => $product->id,
                'item_name' => $product->name,
                'name' => $product->name,
                'price' => (float) $product->price_selling,
                'quantity' => 1,
                'subtotal' => (float) $product->price_selling,
            ];
        }
        $this->searchResults = [];
        $this->searchProduct = '';
        $this->searchedParts = [];
        $this->partSearch = '';
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function addService()
    {
        if (!empty($this->serviceName)) {
            $this->services[] = [
                'technician_id' => $this->technicianId ?: null,
                'service_name' => $this->serviceName,
                'cost' => (float) $this->servicePrice,
                'description' => $this->serviceDescription,
            ];
            $this->reset(['serviceName', 'serviceDescription', 'servicePrice']);
            $this->showServiceModal = false;
            return;
        }
    }

    public function removeService($index)
    {
        unset($this->services[$index]);
        $this->services = array_values($this->services);
    }

    public function getTotalItemsAttribute()
    {
        return collect($this->items)->sum(fn($i) => ($i['quantity'] ?? 1) * ($i['price'] ?? 0));
    }

    public function getTotalServicesAttribute()
    {
        return collect($this->services)->sum(fn($s) => $s['cost'] ?? 0);
    }

    public function save()
    {
        $this->validate([
            'customerId' => 'required|exists:customers,id',
            'vehicleId' => 'required|exists:vehicles,id',
            'complaint' => 'required|string|min:3',
        ]);

        $partsTotal = collect($this->items)->sum(fn($i) => ($i['quantity'] ?? 1) * ($i['price'] ?? 0));
        $servicesTotal = collect($this->services)->sum(fn($s) => $s['cost'] ?? 0);
        $subtotal = $partsTotal + $servicesTotal;
        $discountAmount = $subtotal * ((float) $this->discount / 100);
        $finalAmount = max(0, $subtotal - $discountAmount);

        $order = ServiceOrder::create([
            'customer_id' => $this->customerId,
            'vehicle_id' => $this->vehicleId,
            'user_id' => Auth::id(),
            'technician_id' => $this->technicianId ?: null,
            'complaint' => $this->complaint,
            'parts_cost' => $partsTotal,
            'service_cost' => $servicesTotal,
            'discount' => $discountAmount,
            'final_amount' => $finalAmount,
            'status' => 'PENDING',
            'notes' => $this->notes,
        ]);

        foreach ($this->items as $item) {
            ServiceOrderItem::create([
                'service_order_id' => $order->id,
                'product_id' => $item['product_id'] ?? null,
                'item_name' => $item['item_name'] ?? $item['name'] ?? 'Item',
                'quantity' => $item['quantity'] ?? 1,
                'price' => $item['price'] ?? 0,
            ]);
        }

        foreach ($this->services as $svc) {
            ServiceOrderService::create([
                'service_order_id' => $order->id,
                'technician_id' => $svc['technician_id'] ?? ($this->technicianId ?: null),
                'service_name' => $svc['service_name'] ?? 'Jasa',
                'cost' => $svc['cost'] ?? 0,
            ]);
        }

        $order->recalculateTotal();

        return redirect()->route('bengkel.service-order-show', $order->id)
            ->with('success', 'Service order berhasil dibuat.');
    }

    public function render()
    {
        $partsTotal = collect($this->items)->sum(fn($i) => ($i['quantity'] ?? 1) * ($i['price'] ?? 0));
        $servicesTotal = collect($this->services)->sum(fn($s) => $s['cost'] ?? 0);
        $subtotal = $partsTotal + $servicesTotal;
        $discountAmount = $subtotal * ((float) $this->discount / 100);
        $total = max(0, $subtotal - $discountAmount);

        return view('livewire.bengkel.service-order-create', [
            'customers' => $this->customers,
            'vehicles' => $this->vehicles,
            'technicians' => $this->technicians,
            'items' => $this->items,
            'services' => $this->services,
            'partsTotal' => $partsTotal,
            'servicesTotal' => $servicesTotal,
            'subtotal' => $subtotal,
            'discountAmount' => $discountAmount,
            'total' => $total,
            'searchedParts' => $this->searchedParts,
        ]);
    }
}
