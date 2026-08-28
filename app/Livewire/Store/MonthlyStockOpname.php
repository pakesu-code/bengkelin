<?php

namespace App\Livewire\Store;

use Livewire\Component;
use App\Models\Product;
use App\Models\StockCheck;
use App\Models\StockAuditLock; // Asumsi Model baru untuk menyimpan status kunci
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Livewire\Attributes\Title;

#[Title('Audit Stock Opname Bulanan')]
class MonthlyStockOpname extends Component
{
    use WithPagination;

    // Filter & UI
    public $search = '';
    public $month;
    public $year;
    
    // Form Input
    public $showAuditModal = false;
    public $selectedProduct = null;
    public $physical_qty = 0;
    public $notes = '';

    // Status Kunci
    public $isLocked = false;

    // Print State
    public $isPrinting = false;

    public function mount()
    {
        $this->month = date('m');
        $this->year = date('Y');
        $this->checkLockStatus();
    }

    public function updatedSearch() { $this->resetPage(); }
    
    public function updatedMonth() 
    { 
        $this->checkLockStatus();
        $this->resetPage(); 
    }

    public function updatedYear() 
    { 
        $this->checkLockStatus();
        $this->resetPage(); 
    }

    /**
     * Mengecek apakah periode yang dipilih sudah dikunci
     */
    public function checkLockStatus()
    {
        $periodName = Carbon::create($this->year, $this->month, 1)->translatedFormat('F Y');
        $this->isLocked = StockAuditLock::where('period_name', $periodName)->where('is_locked', true)->exists();
    }

    /**
     * Mengunci seluruh data audit pada periode terpilih
     */
    public function lockAudit()
    {
        if ($this->isLocked) return;

        $periodName = Carbon::create($this->year, $this->month, 1)->translatedFormat('F Y');

        StockAuditLock::updateOrCreate(
            ['period_name' => $periodName],
            [
                'is_locked' => true,
                'locked_by' => Auth::id(),
                'locked_at' => now()
            ]
        );

        $this->isLocked = true;
        $this->dispatch('notify', message: "Audit periode {$periodName} telah dikunci secara permanen.", type: 'success');
    }

    /**
     * Mempersiapkan data untuk dicetak
     */
    public function preparePrint()
    {
        $this->isPrinting = true;
        $this->dispatch('trigger-print');
    }

    public function finishPrint()
    {
        $this->isPrinting = false;
    }

    public function openAudit($productId)
    {
        if ($this->isLocked) {
            $this->dispatch('notify', message: 'Periode ini sudah dikunci. Tidak bisa melakukan audit.', type: 'error');
            return;
        }

        $this->selectedProduct = Product::with('unit')->findOrFail($productId);
        $this->physical_qty = $this->selectedProduct->stock_current;
        $this->notes = '';
        $this->showAuditModal = true;
    }

    public function saveAudit()
    {
        if ($this->isLocked) {
            $this->dispatch('notify', message: 'Gagal: Periode audit telah dikunci.', type: 'error');
            return;
        }

        $this->validate([
            'physical_qty' => 'required|integer|min:0',
            'notes' => 'nullable|string|max:255',
        ]);

        $periodName = Carbon::create($this->year, $this->month, 1)->translatedFormat('F Y');
        $systemQty = $this->selectedProduct->stock_current;
        $variance = (int)$this->physical_qty - $systemQty;

        StockCheck::create([
            'product_id' => $this->selectedProduct->id,
            'user_id' => Auth::id(),
            'check_date' => now(),
            'period_name' => $periodName,
            'system_qty' => $systemQty,
            'physical_qty' => $this->physical_qty,
            'variance' => $variance,
            'notes' => $this->notes,
        ]);

        $this->showAuditModal = false;
        $this->dispatch('notify', message: 'Data audit berhasil disimpan untuk periode ' . $periodName);
    }

    public function render()
    {
        $periodName = Carbon::create($this->year, $this->month, 1)->translatedFormat('F Y');

        $products = Product::goods()
            ->active()
            ->with(['unit', 'category'])
            ->where('name', 'like', '%' . $this->search . '%')
            ->orderBy('name')
            ->paginate(20);

        // Eager load last_audit in 1 query (optimasi N+1)
        $checks = StockCheck::whereIn('product_id', $products->pluck('id'))
            ->where('period_name', $periodName)
            ->orderBy('check_date', 'desc')
            ->get()
            ->groupBy('product_id')
            ->map(fn($g) => $g->first());
        $products->getCollection()->transform(function($p) use ($checks){
            $p->last_audit = $checks[$p->id] ?? null;
            return $p;
        });

        return view('livewire.store.monthly-stock-opname', [
            'products' => $products,
            'periodName' => $periodName,
            'isLocked' => $this->isLocked,
            'selectedProduct' => $this->selectedProduct,
            'isPrinting' => $this->isPrinting,
            'showAuditModal' => $this->showAuditModal,
        ]);
    }
}