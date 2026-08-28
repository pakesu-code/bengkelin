<?php

namespace App\Livewire\Store;

use Livewire\Component;
use App\Models\Transaction;
use App\Models\InventoryLog;
use App\Models\Product;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;

#[Title('Manajemen Pesanan Online')]
class OnlineOrderIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $filterStatus = 'PENDING';

    public $showDetailModal = false;
    public $selectedOrder = null;

    public function getPendingCountProperty()
    {
        return Transaction::where('type', 'STORE_SALE')
            ->where('notes', 'like', '%[ONLINE%')
            ->where('status', 'PENDING')
            ->count();
    }

    public function showDetails($id)
    {
        $this->selectedOrder = Transaction::with(['member.user', 'items.product.unit'])->findOrFail($id);
        $this->showDetailModal = true;
    }

    public function approveOrder()
    {
        if (!$this->selectedOrder) return;

        DB::transaction(function () {
            $trx = $this->selectedOrder;
            
            // 1. Update Status Header ke PAID (Memicu Jurnal Penerimaan via Observer)
            $trx->update(['status' => 'PAID']);

            // 2. Proses Pengurangan Stok & Log
            foreach ($trx->items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $stockBefore = $product->stock_current;
                    $product->decrement('stock_current', $item->quantity);

                    InventoryLog::create([
                        'product_id' => $product->id,
                        'user_id' => Auth::id(),
                        'type' => 'sale',
                        'qty_change' => -$item->quantity,
                        'stock_before' => $stockBefore,
                        'stock_after' => $product->stock_current,
                        'note' => 'Pemesanan Online Approved: ' . $trx->invoice_code,
                    ]);
                }
            }
        });

        $this->showDetailModal = false;
        $this->selectedOrder = null;
        $this->dispatch('notify', message: 'Pesanan disetujui, pembayaran diterima, dan stok diperbarui.', type: 'success');
    }

    /**
     * PERBAIKAN LOGIKA: Membatalkan Pesanan
     */
    public function cancelOrder()
    {
        if (!$this->selectedOrder) return;
        $trx = $this->selectedOrder;

        DB::transaction(function () use ($trx) {
            
            // --- JIKA PESANAN SUDAH PAID (Uang sudah masuk ke pembukuan) ---
            if ($trx->status === 'PAID') {
                // 1. Buat Jurnal Pembalik (Refund)
                // Kita gunakan tag manual [Debit:] dan [Credit:] agar Observer menjurnal dengan tepat
                Transaction::create([
                    'user_id' => Auth::id(),
                    'member_id' => $trx->member_id,
                    'type' => 'EXPENSE',
                    'total_amount' => $trx->final_amount,
                    'final_amount' => $trx->final_amount,
                    'payment_method' => $trx->payment_method,
                    'status' => 'PAID',
                    // Debit: Pendapatan (mengurangi pendapatan), Credit: Kas/Bank (mengeluarkan uang)
                    'notes' => "REFUND/VOiD: {$trx->invoice_code} [Debit: 401.01] [Credit: 101.02]",
                ]);

                // 2. RESTORE STOK (Kembalikan barang ke gudang)
                foreach ($trx->items as $item) {
                    $product = Product::find($item->product_id);
                    if ($product) {
                        $stockBefore = $product->stock_current;
                        $product->increment('stock_current', $item->quantity);

                        InventoryLog::create([
                            'product_id' => $product->id,
                            'user_id' => Auth::id(),
                            'type' => 'return',
                            'qty_change' => $item->quantity,
                            'stock_before' => $stockBefore,
                            'stock_after' => $product->stock_current,
                            'note' => 'Stok kembali (Cancel Order): ' . $trx->invoice_code,
                        ]);
                    }
                }
            }
            
            // --- JIKA PESANAN MASIH PENDING (Uang BELUM masuk) ---
            // Kita TIDAK perlu membuat transaksi pengeluaran (reversal) 
            // karena jurnal aslinya memang belum pernah dibuat.

            // 3. Update status pesanan asal menjadi CANCELLED
            $trx->update(['status' => 'CANCELLED']);
        });

        $this->showDetailModal = false;
        $this->selectedOrder = null;
        $this->dispatch('notify', message: 'Pesanan telah dibatalkan tanpa memotong saldo kas (Status: Pending).', type: 'warning');
    }

    public function render()
    {
        $orders = Transaction::with(['member.user', 'items'])
            ->where('type', 'STORE_SALE')
            ->where('notes', 'like', '%[ONLINE%')
            ->where('status', $this->filterStatus)
            ->where(function($q) {
                $q->where('invoice_code', 'like', '%'.$this->search.'%')
                  ->orWhereHas('member.user', fn($sq) => $sq->where('name', 'like', '%'.$this->search.'%'));
            })
            ->latest()
            ->paginate(10);

        return view('livewire.store.online-order-index', [
            'orders' => $orders
        ]);
    }
}