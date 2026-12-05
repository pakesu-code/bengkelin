<?php

namespace App\Livewire\Store;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\InventoryLog;
use App\Models\CashierShift;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;

#[Title('Kasir Toko (POS)')]
class PointOfSale extends Component
{
    public $cart = []; 
    public $customer_id = null;
    public $searchCustomer = '';
    public $selectedCustomerName = '';
    public $searchProduct = '';
    public $filterCategory = '';
    public $payment_method = 'CASH';
    public $notes = '';
    public $cash_received = 0; 
    public $showCheckoutModal = false;
    public $showReceiptModal = false;
    public $lastTransaction = null;

    public function getTotalProperty()
    {
        return array_reduce($this->cart, fn($carry, $item) => $carry + $item['subtotal'], 0);
    }

    public function getChangeProperty()
    {
        return max(0, (int)$this->cash_received - $this->total);
    }

    public function selectCustomer($id, $name)
    {
        $this->customer_id = $id;
        $this->selectedCustomerName = $name;
        $this->searchCustomer = '';

        /*if ($customer) {
        foreach ($this->cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                // Jika reseller gunakan price_reseller, jika tidak gunakan price_selling
                $activePrice = ($customer->customer_type === 'reseller') 
                    ? (float) $product->price_reseller 
                    : (float) $product->price_selling;

                $this->cart[$productId]['price'] = $activePrice;
                $this->cart[$productId]['subtotal'] = $this->cart[$productId]['qty'] * $activePrice;
            }
        }*/
    }

    public function scanProduct()
    {
        if (empty($this->searchProduct)) return;
        $product = Product::where('is_active', true)
            ->where(function($q) {
                $q->where('sku', $this->searchProduct)->orWhere('name', 'like', '%' . $this->searchProduct . '%');
            })->first();

        if ($product) {
            $this->addToCart($product->id);
            $this->searchProduct = '';
        } else {
            $this->dispatch('notify', message: 'Produk tidak ditemukan!', type: 'error');
        }
    }

    public function addToCart($productId)
    {
        $product = Product::find($productId);
        if (!$product || $product->stock_current <= 0) {
            $this->dispatch('notify', message: 'Stok habis!', type: 'error');
            return;
        }
        // Tentukan harga default (retail/umum)
        $activePrice = (float) $product->price_selling; 

        // Cek apakah ada customer yang dipilih, lalu cari datanya di database
        if ($this->customer_id) {
        $customer = Customer::find($this->customer_id);
        if ($customer && $customer->customer_type === 'reseller') {
            $activePrice = (float) $product->price_reseller; // Ganti ke harga reseller
        }
        }


        if (isset($this->cart[$productId])) {
            if ($this->cart[$productId]['qty'] + 1 > $product->stock_current) {
                $this->dispatch('notify', message: 'Stok tidak mencukupi!', type: 'error');
                return;
            }
            $this->cart[$productId]['qty']++;
            $this->cart[$productId]['subtotal'] = $this->cart[$productId]['qty'] * $activePrice; //$this->cart[$productId]['price'];
        } else {
            $this->cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $activePrice,//(float)$product->price_selling,
                'qty' => 1,
                'subtotal' => $activePrice,//(float)$product->price_selling,
                'max_stock' => $product->stock_current,
                'image_path' => $product->image_path
            ];
        }
    }

    public function updateQty($productId, $newQty)
    {
        if (!isset($this->cart[$productId])) return;
        if ($newQty <= 0) { unset($this->cart[$productId]); return; }
        if ($newQty > $this->cart[$productId]['max_stock']) return;

        $this->cart[$productId]['qty'] = $newQty;
        $this->cart[$productId]['subtotal'] = $newQty * $this->cart[$productId]['price'];
    }

    public function resetCart()
    {
        $this->reset(['cart', 'customer_id', 'selectedCustomerName', 'searchCustomer', 'payment_method', 'notes', 'cash_received']);
    }

    public function openCheckout()
    {
        if (!CashierShift::getActiveShift(Auth::id())) {
            $this->dispatch('notify', message: 'Transaksi POS Ditolak: Anda belum membuka shift kasir! Silakan buka kas shift terlebih dahulu.', type: 'error');
            return;
        }

        if (empty($this->cart)) {
            $this->dispatch('notify', message: 'Keranjang masih kosong!', type: 'error');
            return;
        }
        $this->showCheckoutModal = true;
    }

    public function processCheckout()
    {
        if (!CashierShift::getActiveShift(Auth::id())) {
            $this->dispatch('notify', message: 'Transaksi POS Ditolak: Anda belum membuka shift kasir! Silakan buka kas shift terlebih dahulu.', type: 'error');
            return;
        }

        $rules = [
            'payment_method' => 'required|in:CASH,TRANSFER,DEBT,QRIS',
            'customer_id' => 'required_if:payment_method,DEBT',
        ];
        if ($this->payment_method === 'CASH') $rules['cash_received'] = 'required|numeric|min:' . $this->total;
        $this->validate($rules);

        $transaction = DB::transaction(function () {
            $status = ($this->payment_method === 'DEBT') ? 'PENDING' : 'PAID';

            $newTrx = Transaction::create([
                'customer_id' => $this->customer_id, 
                'user_id' => Auth::id(), 
                'type' => 'STORE_SALE',
                'payment_method' => $this->payment_method,
                'status' => $status, 
                'total_amount' => $this->total,
                'final_amount' => $this->total, 
                'notes' => $this->notes,
            ]);

            foreach ($this->cart as $item) {
                TransactionItem::create([
                    'transaction_id' => $newTrx->id,
                    'product_id' => $item['id'],
                    'item_name' => $item['name'], 
                    'quantity' => $item['qty'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $product = Product::find($item['id']);
                $stockBefore = $product->stock_current;
                $product->decrement('stock_current', $item['qty']);
                
                InventoryLog::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'type' => 'sale', 
                    'qty_change' => -$item['qty'], 
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockBefore - $item['qty'],
                    'note' => 'POS: ' . $newTrx->invoice_code,
                ]);
            }

            return $newTrx;
        });

        $this->lastTransaction = Transaction::with(['items', 'customer', 'cashier'])->find($transaction->id);
        $safeInvoice = str_replace('/', '-', $transaction->invoice_code);
        
        $this->showCheckoutModal = false;
        $this->resetCart();
        $this->dispatch('notify', message: 'Transaksi berhasil!', type: 'success');
        $this->dispatch('open-print-window', url: route('print.store-receipt', ['invoice' => $safeInvoice]));
    }

    public function render()
    {
        $products = Product::with('unit')
            ->goods()
            ->active()
            ->where('stock_current', '>', 0)
            ->when($this->filterCategory, fn($q) => $q->where('category_id', $this->filterCategory))
            ->where(function($q) {
                $q->where('name', 'ilike', '%' . $this->searchProduct . '%')
                  ->orWhere('sku', 'ilike', '%' . $this->searchProduct . '%');
            })
            ->take(24)
            ->get();

        $categories = Category::active()->orderBy('name')->get();

        $customers = collect();
        if (strlen($this->searchCustomer) > 0) {
            $customers = Customer::where('name', 'ilike', '%' . $this->searchCustomer . '%')
                ->orWhere('phone', 'ilike', '%' . $this->searchCustomer . '%')
                ->take(10)
                ->get();
        }

        return view('livewire.store.point-of-sale', [
            'products' => $products,
            'customers' => $customers,
            'categories' => $categories,
        ]);
    }
}
