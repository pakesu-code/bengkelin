<?php

namespace App\Livewire\Store;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;

#[Title('Laporan Stok Onderdil')]
class StockReport extends Component
{
    use WithPagination;

    public $search = '';
    public $filterCategory = '';
    public $filterBrand = '';
    public $filterStatus = '';   // 'low', 'normal', 'empty'
    public $filterActive = '';   // '', '1', '0'
    public $perPage = 25;

    public function updatedSearch()       { $this->resetPage(); }
    public function updatedFilterCategory(){ $this->resetPage(); }
    public function updatedFilterBrand()  { $this->resetPage(); }
    public function updatedFilterStatus() { $this->resetPage(); }
    public function updatedFilterActive() { $this->resetPage(); }
    public function updatedPerPage()      { $this->resetPage(); }

    // Summary totals
    public function getSummaryProperty()
    {
        $base = Product::goods();

        $total     = (clone $base)->count();
        $totalNilai= (clone $base)->selectRaw('SUM(stock_current * price_capital) as val')->value('val') ?? 0;
        $lowStock  = (clone $base)->active()->whereColumn('stock_current', '<=', 'stock_min_alert')->where('stock_current', '>', 0)->count();
        $empty     = (clone $base)->where('stock_current', 0)->count();
        $normal    = $total - $lowStock - $empty;

        return compact('total', 'totalNilai', 'lowStock', 'empty', 'normal');
    }

    public function render()
    {
        $query = Product::goods()
            ->with(['category:id,name', 'unit:id,name,abbreviation', 'brand:id,name'])
            ->select([
                'id', 'name', 'sku', 'category_id', 'unit_id', 'brand_id',
                'price_capital', 'price_selling', 'stock_current',
                'stock_min_alert', 'stock_max', 'ownership_type', 'is_active', 'type'
            ]);

        // Filter pencarian
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('sku', 'like', '%' . $this->search . '%');
            });
        }

        // Filter kategori
        if ($this->filterCategory) {
            $query->where('category_id', $this->filterCategory);
        }

        // Filter merek
        if ($this->filterBrand) {
            $query->where('brand_id', $this->filterBrand);
        }

        // Filter status stok
        if ($this->filterStatus === 'empty') {
            $query->where('stock_current', 0);
        } elseif ($this->filterStatus === 'low') {
            $query->whereColumn('stock_current', '<=', 'stock_min_alert')->where('stock_current', '>', 0);
        } elseif ($this->filterStatus === 'normal') {
            $query->whereColumn('stock_current', '>', 'stock_min_alert');
        }

        // Filter aktif/nonaktif
        if ($this->filterActive !== '') {
            $query->where('is_active', (bool) $this->filterActive);
        }

        $products = $query->orderBy('name')->paginate($this->perPage);

        $categories = Category::active()->orderBy('name')->get(['id', 'name']);
        $brands     = Brand::active()->orderBy('name')->get(['id', 'name']);

        return view('livewire.store.stock-report', [
            'products'   => $products,
            'categories' => $categories,
            'brands'     => $brands,
        ]);
    }
}
