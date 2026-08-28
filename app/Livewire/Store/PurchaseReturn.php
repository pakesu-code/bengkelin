<?php

namespace App\Livewire\Store;

use Livewire\Component;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\InventoryLog;
use App\Models\Supplier;
use App\Models\Account;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;

#[Title('Retur Pembelian Barang')]
class PurchaseReturn extends Component
{
    use WithPagination;

    // UI State
    public $activeTab = 'form'; // form, history
    public $searchProduct = '';
    public $selectedProduct = null;

    // Form Input State
    public $quantity = 1;
    public $return_price = null; 
    public $supplier_id = null;
    public $refund_destination = '101.01'; 
    public $is_debt_reduction = false; 
    public $notes = '';

    // Search History
    public $searchHistory = '';

    public function updatedActiveTab()
    {
        $this->resetPage();
    }

    /**
     * Memilih produk untuk diretur
     */
    public function selectProduct($id)
    {
        $this->selectedProduct = Product::findOrFail($id);
        $this->return_price = $this->selectedProduct->price_capital;
        $this->supplier_id = $this->selectedProduct->supplier_id;
        $this->searchProduct = '';
    }

    /**
     * Menyimpan data retur ke database
     */
    public function save()
    {
        $this->validate([
            'selectedProduct' => 'required',
            'quantity' => 'required|integer|min:1|max:' . ($this->selectedProduct->stock_current ?? 0),
            'return_price' => 'required|numeric|min:0',
            'refund_destination' => 'required|exists:accounts,code',
            'notes' => 'required|string|min:5',
        ], [
            'quantity.max' => 'Jumlah retur tidak boleh melebihi stok yang ada.'
        ]);

        DB::transaction(function () {
            $product = $this->selectedProduct;
            $totalRefund = $this->quantity * $this->return_price;
            $stockBefore = $product->stock_current;
            $stockAfter = $stockBefore - $this->quantity;

            // 1. Buat Header Transaksi (Unified Ledger)
            $modeTag = $this->is_debt_reduction ? '[Mode: DEBT_REDUCTION]' : "[Target: {$this->refund_destination}]";
            // Catat nama produk di notes sebagai cadangan jika relasi item bermasalah
            $formattedNotes = "Retur: {$product->name} ({$this->quantity} unit). Alasan: {$this->notes} {$modeTag}";

            $trx = Transaction::create([
                'user_id' => Auth::id(),
                'type' => 'PURCHASE_RETURN',
                'payment_method' => $this->is_debt_reduction ? 'OTHER' : ($this->refund_destination === '101.01' ? 'CASH' : 'TRANSFER'),
                'status' => 'PAID',
                'total_amount' => $totalRefund,
                'final_amount' => $totalRefund,
                'notes' => $formattedNotes,
            ]);

            // 2. Buat Detail Transaksi (Sangat penting agar muncul di riwayat)
            TransactionItem::create([
                'transaction_id' => $trx->id,
                'product_id' => $product->id,
                'item_name' => $product->name,
                'quantity' => $this->quantity,
                'price' => $this->return_price,
                'subtotal' => $totalRefund,
            ]);

            // 3. Catat Log Inventori
            InventoryLog::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => 'return',
                'qty_change' => -$this->quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'note' => 'Retur ke Supplier: ' . $this->notes,
            ]);

            // 4. Update Stok Produk
            $product->update([
                'stock_current' => $stockAfter
            ]);
        });

        $this->reset(['selectedProduct', 'quantity', 'notes']);
        $this->activeTab = 'history'; 
        $this->dispatch('notify', message: 'Retur pembelian berhasil diproses!');
    }

    /**
     * Merender tampilan komponen
     */
    public function render()
    {
        // Hasil Pencarian Produk
        $searchResults = [];
        if (strlen($this->searchProduct) >= 2) {
            $searchResults = Product::goods()->active()
                ->where(function($q) {
                    $q->where('name', 'like', '%'.$this->searchProduct.'%')
                      ->orWhere('sku', 'like', '%'.$this->searchProduct.'%');
                })
                ->take(5)->get();
        }

        // Riwayat Transaksi Retur dengan Eager Loading yang diperbaiki
        $history = Transaction::with(['items', 'cashier']) 
            ->where('type', 'PURCHASE_RETURN')
            ->where(function($q) {
                $q->where('invoice_code', 'like', '%' . $this->searchHistory . '%')
                  ->orWhere('notes', 'like', '%' . $this->searchHistory . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.store.purchase-return', [
            'searchResults' => $searchResults,
            'suppliers' => Supplier::active()->orderBy('name')->get(),
            'accounts' => Account::where('code', 'like', '101.%')->get(),
            'history' => $history,
            'activeTab' => $this->activeTab,
            'selectedProduct' => $this->selectedProduct,
        ]);
    }
}