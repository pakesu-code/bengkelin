<?php

namespace App\Livewire\Store;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\InventoryLog;
use App\Models\Transaction; // Penting: Import Model Transaction
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;

#[Title('Stock Opname')]
class StockOpname extends Component
{
    use WithPagination;

    // State
    public $showModal = false;
    public $selectedProduct = null;
    
    // Form Inputs
    public $adjustment_type = 'adjustment'; 
    public $real_stock = 0; 
    public $note = '';
    
    // Search
    public $search = '';

    public function getDifferenceProperty()
    {
        if (!$this->selectedProduct) return 0;
        return (int) $this->real_stock - $this->selectedProduct->stock_current;
    }

    public function adjust($productId)
    {
        $this->reset(['adjustment_type', 'real_stock', 'note']);
        $this->selectedProduct = Product::findOrFail($productId);
        $this->real_stock = $this->selectedProduct->stock_current;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'real_stock' => 'required|integer|min:0',
            'adjustment_type' => 'required|in:adjustment,purchase,damage,initial',
            'note' => 'nullable|string|max:255',
        ]);

        if ($this->difference == 0) {
            $this->addError('real_stock', 'Stok fisik sama dengan sistem. Tidak ada perubahan.');
            return;
        }

        DB::transaction(function () {
            $product = $this->selectedProduct;
            $qtyChange = $this->difference;
            $stockBefore = $product->stock_current;
            $stockAfter = $this->real_stock;

            // 1. Hitung Nilai Rupiah untuk Jurnal Akuntansi (Qty x Harga Modal)
            $monetaryValue = abs($qtyChange) * $product->price_capital;

            // 2. Mapping Tipe Penyesuaian ke Tipe Transaksi Akuntansi
            $transactionType = match($this->adjustment_type) {
                'purchase'   => 'STORE_PURCHASE',
                'initial'    => 'INITIAL_STOCK',
                'damage'     => 'STOCK_DAMAGE',
                'adjustment' => 'INVENTORY_ADJUSTMENT',
                default      => 'INVENTORY_ADJUSTMENT'
            };

            // Tambahkan label arah untuk tipe 'adjustment' agar Observer tahu Debet/Kreditnya
            $directionTag = $qtyChange > 0 ? '[Dir: PLUS]' : '[Dir: MINUS]';
            $finalNote = ($this->note ?: 'Stock Opname Manual') . " {$directionTag} | Item: {$product->name}";

            // 3. Buat Transaksi (Ini yang akan memicu JournalEntry via Observer)
            if ($monetaryValue > 0) {
                Transaction::create([
                    'user_id' => Auth::id(),
                    'type' => $transactionType,
                    'total_amount' => $monetaryValue,
                    'discount' => 0,
                    'final_amount' => $monetaryValue,
                    'payment_method' => 'CASH', // Hanya formalitas untuk penyesuaian non-kas
                    'status' => 'PAID',
                    'notes' => $finalNote,
                ]);
            }

            // 4. Catat Inventory Log (Untuk histori kartu stok)
            InventoryLog::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => $this->adjustment_type,
                'qty_change' => $qtyChange,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'note' => $this->note ?: 'Penyesuaian stok via Stock Opname',
            ]);

            // 5. Update Stok Produk di Master
            $product->update(['stock_current' => $stockAfter]);
        });

        $this->showModal = false;
        $this->dispatch('notify', message: 'Stok dan Laporan Keuangan berhasil diperbarui!');
    }

    public function render()
    {
        $products = Product::goods() // Hanya tampilkan barang toko
            ->with(['category:id,name', 'unit:id,name,abbreviation'])
            ->select(['id', 'name', 'sku', 'stock_current', 'stock_min_alert', 'category_id', 'unit_id', 'type', 'is_active'])
            ->where(function($q) {
                $q->where('name', 'ilike', '%' . $this->search . '%')
                  ->orWhere('sku', 'ilike', '%' . $this->search . '%');
            })
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.store.stock-opname', [
            'products' => $products
        ]);
    }
}