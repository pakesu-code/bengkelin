<?php

namespace App\Livewire\Store;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\Category;
use App\Models\Unit;
use App\Models\Supplier;
use App\Models\Brand;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Title;
use Flux\Flux;

#[Title('Data Onderdil Bengkel')]
class ProductIndex extends Component
{
    use WithPagination, WithFileUploads;

    public $isEditMode = false;
    public $productIdToEdit = null;

    // Form Fields PRD
    public $name, $sku, $barcode, $part_number;
    public $image; 
    public $existingImage;
    public $category_id, $unit_id, $supplier_id, $brand_id;
    public $price_capital, $price_selling;
    public $stock_min_alert = 5;
    public $stock_max;
    public $description;
    public $ownership_type = 'owned';
    public $is_active = true;

    // Filter Type: Default GOODS (Toko)
    public $type = 'GOODS'; 

    public $categories = [];
    public $units = [];
    public $suppliers = [];
    public $brands = [];
    public $search = '';

    public function mount()
    {
        $this->refreshMasterData();
    }

    public function refreshMasterData()
    {
        $this->categories = Cache::remember('product_form_categories', 600, fn() =>
            Category::active()->orderBy('name')->get(['id', 'name'])
        );
        $this->units = Cache::remember('product_form_units', 600, fn() =>
            Unit::orderBy('name')->get(['id', 'name', 'abbreviation'])
        );
        $this->suppliers = Cache::remember('product_form_suppliers', 600, fn() =>
            Supplier::active()->orderBy('name')->get(['id', 'name'])
        );
        $this->brands = Cache::remember('product_form_brands', 600, fn() =>
            Brand::active()->orderBy('name')->get(['id', 'name'])
        );
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function resetForm()
    {
        $this->reset([
            'name', 'sku', 'barcode', 'part_number', 'image', 'existingImage', 
            'category_id', 'unit_id', 'supplier_id', 'brand_id',
            'price_capital', 'price_selling', 'stock_min_alert', 'stock_max', 'description',
            'ownership_type', 'is_active', 'isEditMode', 'productIdToEdit'
        ]);
        $this->ownership_type = 'owned';
        $this->is_active = true;
        $this->stock_min_alert = 5;
        $this->type = 'GOODS';
    }

    public function create()
    {
        $this->resetForm();
        Flux::modal('product-modal')->show();
    }

    public function edit($id)
    {
        $this->resetForm();
        $this->isEditMode = true;
        $this->productIdToEdit = $id;

        $product = Product::findOrFail($id);

        $this->name = $product->name;
        $this->sku = $product->sku;
        $this->barcode = $product->barcode;
        $this->part_number = $product->part_number;
        $this->existingImage = $product->image_path;
        $this->category_id = $product->category_id;
        $this->unit_id = $product->unit_id;
        $this->supplier_id = $product->supplier_id;
        $this->brand_id = $product->brand_id;
        $this->price_capital = $product->price_capital;
        $this->price_selling = $product->price_selling;
        $this->stock_min_alert = $product->stock_min_alert;
        $this->stock_max = $product->stock_max;
        $this->description = $product->description;
        $this->ownership_type = $product->ownership_type;
        $this->is_active = $product->is_active;
        $this->type = $product->type;

        Flux::modal('product-modal')->show();
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'brand_id' => 'nullable|exists:brands,id',
            'barcode' => 'nullable|string|max:50',
            'part_number' => 'nullable|string|max:50',
            'price_capital' => 'required|numeric|min:0',
            'price_selling' => 'required|numeric|min:0',
            'stock_min_alert' => 'required|integer|min:0',
            'stock_max' => 'nullable|integer|min:0',
            'description' => 'nullable|string|max:1000',
            'ownership_type' => 'required|in:owned,consignment',
            'image' => 'nullable|image|max:2048',
        ];

        if ($this->isEditMode) {
            $rules['sku'] = 'required|string|unique:products,sku,' . $this->productIdToEdit;
        } else {
            $rules['sku'] = 'required|string|unique:products,sku';
        }

        $this->validate($rules);

        DB::transaction(function () {
            $data = [
                'type' => 'GOODS',
                'name' => $this->name,
                'sku' => $this->sku,
                'barcode' => $this->barcode,
                'part_number' => $this->part_number,
                'description' => $this->description,
                'category_id' => $this->category_id,
                'unit_id' => $this->unit_id,
                'supplier_id' => $this->supplier_id,
                'brand_id' => $this->brand_id,
                'price_capital' => $this->price_capital,
                'price_selling' => $this->price_selling,
                'stock_min_alert' => $this->stock_min_alert,
                'stock_max' => $this->stock_max,
                'ownership_type' => $this->ownership_type,
                'is_active' => $this->is_active,
            ];

            if ($this->image) {
                if ($this->isEditMode && $this->existingImage) {
                    Storage::delete($this->existingImage);
                }
                $data['image_path'] = $this->image->store('products', 'public');
            }

            if ($this->isEditMode) {
                Product::find($this->productIdToEdit)->update($data);
            } else {
                $data['stock_current'] = 0; 
                Product::create($data);
            }
        });

        Flux::modal('product-modal')->close();
        Flux::toast('Data produk toko tersimpan!', variant: 'success');
        $this->dispatch('notify', message: 'Data produk toko tersimpan!');
    }

    public function render()
    {
        $products = Product::goods()
            ->with(['category:id,name', 'unit:id,name,abbreviation', 'supplier:id,name', 'brand:id,name'])
            ->select(['id', 'name', 'sku', 'barcode', 'image_path', 'category_id', 'unit_id', 'supplier_id', 'brand_id', 'price_capital', 'price_selling', 'stock_current', 'stock_min_alert', 'ownership_type', 'is_active', 'type', 'created_at'])
            ->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('sku', 'like', '%' . $this->search . '%')
                  ->orWhere('barcode', 'like', '%' . $this->search . '%')
                  ->orWhere('part_number', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.store.product-index', [
            'products' => $products
        ]);
    }
}
