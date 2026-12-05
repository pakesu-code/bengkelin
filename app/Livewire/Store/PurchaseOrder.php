<?php

namespace App\Livewire\Store;

use Livewire\Component;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\InventoryLog;
use App\Models\Account;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;

#[Title('Pembelian Stok Toko')]
class PurchaseOrder extends Component
{
    // Search State
    public $searchProduct = '';
    public $selectedProduct = null;

    // Form State
    public $quantity = 1;
    public $purchase_price = null; // HPP Baru
    public $supplier_id = null;
    public $payment_source = '101.01'; // Default Kas
    public $notes = '';

    /**
     * Memilih produk dari hasil pencarian
     */
    public function selectProduct($id)
    {
        $this->selectedProduct = Product::with('unit')->findOrFail($id);
        $this->purchase_price = $this->selectedProduct->price_capital;
        $this->searchProduct = '';
    }

    /**
     * Proses Simpan Pembelian
     */
    public function save()
    {
        $this->validate([
            'selectedProduct' => 'required',
            'quantity' => 'required|integer|min:1',
            'purchase_price' => 'required|numeric|min:0',
            'payment_source' => 'required|exists:accounts,code',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);

        DB::transaction(function () {
            $product = $this->selectedProduct;
            $totalCost = $this->quantity * $this->purchase_price;
            $stockBefore = $product->stock_current;
            $stockAfter = $stockBefore + $this->quantity;
            $priceBefore = $product->price_capital*$stockBefore;
            $priceAfter = (int) ceil(($priceBefore+$totalCost)/$stockAfter);

            // 1. Buat Transaksi Akuntansi (Unified Ledger)
            // Tipe: STORE_PURCHASE memicu Jurnal: (D) Persediaan 103.01 | (K) Kas/Bank
            $formattedNotes = "Pembelian stok: {$this->quantity} {$product->unit->abbreviation} {$product->name} " . ($this->notes ? "- " . $this->notes : "");
            $formattedNotes .= " [Target: {$this->payment_source}]";

            Transaction::create([
                'user_id' => Auth::id(),
                'type' => 'STORE_PURCHASE',
                'payment_method' => ($this->payment_source === '101.01' ? 'CASH' : 'TRANSFER'),
                'status' => 'PAID',
                'total_amount' => $totalCost,
                'final_amount' => $totalCost,
                'notes' => $formattedNotes,
            ]);

            // 2. Catat Inventory Log (Histori Kartu Stok)
            InventoryLog::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => 'purchase',
                'qty_change' => $this->quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'note' => 'Barang Masuk (Pembelian)',
            ]);

            // 3. Update Master Produk (Stok & HPP Baru)
            $product->update([
                'stock_current' => $stockAfter,
                'price_capital' => $priceAfter, //diganti harga average $this->purchase_price, // Update HPP Master jika berubah
                'supplier_id' => $this->supplier_id ?: $product->supplier_id,
            ]);
        });

        $this->reset(['selectedProduct', 'quantity', 'purchase_price', 'notes']);
        $this->dispatch('notify', message: 'Pembelian berhasil dicatat. Stok dan HPP telah diperbarui!');
    }

    public function render()
    {
        // Fitur Pencarian Produk Real-time
        $searchResults = [];
        if (strlen($this->searchProduct) >= 2) {
            $searchResults = Product::with('unit')->goods()
                ->active()
                ->where(function($q) {
                    $q->where('name', 'ilike', '%'.$this->searchProduct.'%')
                      ->orWhere('sku', 'ilike', '%'.$this->searchProduct.'%');
                })
                ->take(5)
                ->get();
        }

        $suppliers = \Illuminate\Support\Facades\Cache::remember('purchase_order_suppliers', 600, fn() =>
            Supplier::active()->orderBy('name')->get()
        );
        $paymentAccounts = \Illuminate\Support\Facades\Cache::remember('purchase_order_accounts', 600, fn() =>
            Account::where('code', 'like', '101.%')->get()
        );

        return view('livewire.store.purchase-order', [
            'searchResults' => $searchResults,
            'suppliers' => $suppliers,
            'paymentAccounts' => $paymentAccounts,
            'selectedProduct' => $this->selectedProduct,
        ]);
    }
}