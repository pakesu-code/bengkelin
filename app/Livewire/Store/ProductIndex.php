<?php

namespace App\Livewire\Store;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Unit;
use Flux\Flux;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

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
    public $price_capital, $price_selling, $price_reseller;
    public $stock_min_alert = 5;
    public $stock_max;
    public $description;
    public $ownership_type = 'owned';
    public $is_active = true;

    // Import File State
    public $importFile;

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
            'price_capital', 'price_selling', 'price_reseller', 'stock_min_alert', 'stock_max', 'description',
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
        $this->price_reseller = $product->price_reseller;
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
            'price_reseller' => 'required|numeric|min:0',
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
                'price_reseller' => $this->price_reseller,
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

    /**
     * Membuka modal import
     */
    public function openImportModal()
    {
        $this->reset('importFile');
        Flux::modal('import-modal')->show();
    }

    /**
     * Download template CSV standar Excel untuk import produk
     */
    public function downloadTemplate()
    {
        $headers = [
            'SKU',
            'Nama Produk',
            'Kategori',
            'Satuan',
            'Merek',
            'Supplier',
            'Barcode',
            'Part Number',
            'Harga Modal',
            'Harga Jual Retail',
            'Harga Jual Reseller',
            'Stok Minimum',
            'Stok Maksimum',
            'Kepemilikan',
            'Deskripsi',
        ];

        $samples = [
            [
                'SKU-OLI-001',
                'Oli Mesin MPX2 0.8L',
                'Filter & Oli',
                'Botol',
                'AHM Honda',
                'PT Astra Otoparts',
                '8991234567890',
                '08232-M99-K1BN1',
                '45000',
                '58000',
                '52000',
                '10',
                '100',
                'owned',
                'Oli mesin matic original Honda',
            ],
            [
                'SKU-KMP-002',
                'Kampas Rem Depan Vario 125/150',
                'Rem & Bearing',
                'Set',
                'Honda',
                'PT Astra Otoparts',
                '8991234567891',
                '06455-KVB-T01',
                '35000',
                '50000',
                '45000',
                '5',
                '50',
                'owned',
                'Kampas rem cakram depan matic',
            ],
        ];

        $callback = function () use ($headers, $samples) {
            $file = fopen('php://output', 'w');
            // Add UTF-8 BOM agar Microsoft Excel langsung membaca karakter dan delimiter dengan benar
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, $headers, ';');
            foreach ($samples as $row) {
                fputcsv($file, $row, ';');
            }
            fclose($file);
        };

        return response()->streamDownload($callback, 'template-import-produk.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Export seluruh data produk (atau hasil filter) ke file CSV Excel
     */
    public function export()
    {
        $products = Product::goods()
            ->with(['category', 'unit', 'supplier', 'brand'])
            ->when($this->search, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('sku', 'like', '%' . $this->search . '%')
                        ->orWhere('barcode', 'like', '%' . $this->search . '%')
                        ->orWhere('part_number', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('name')
            ->get();

        $headers = [
            'SKU',
            'Nama Produk',
            'Kategori',
            'Satuan',
            'Merek',
            'Supplier',
            'Barcode',
            'Part Number',
            'Harga Modal',
            'Harga Jual Retail',
            'Harga Jual Reseller',
            'Stok Saat Ini',
            'Stok Minimum',
            'Stok Maksimum',
            'Kepemilikan',
            'Status Aktif',
            'Deskripsi',
        ];

        $callback = function () use ($headers, $products) {
            $file = fopen('php://output', 'w');
            // UTF-8 BOM untuk Excel
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, $headers, ';');
            foreach ($products as $p) {
                fputcsv($file, [
                    $p->sku,
                    $p->name,
                    $p->category->name ?? '',
                    $p->unit->abbreviation ?? ($p->unit->name ?? ''),
                    $p->brand->name ?? '',
                    $p->supplier->name ?? '',
                    $p->barcode ?? '',
                    $p->part_number ?? '',
                    (float) $p->price_capital,
                    (float) $p->price_selling,
                    (float) $p->price_reseller,
                    (int) $p->stock_current,
                    (int) $p->stock_min_alert,
                    (int) ($p->stock_max ?? 0),
                    $p->ownership_type,
                    $p->is_active ? 'Aktif' : 'Non-Aktif',
                    $p->description ?? '',
                ], ';');
            }
            fclose($file);
        };

        $filename = 'export-produk-bengkel-' . date('Y-m-d') . '.csv';

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Memproses Import file CSV Produk
     */
    public function processImport()
    {
        $this->validate([
            'importFile' => 'required|file|mimes:csv,txt|max:5120',
        ], [
            'importFile.required' => 'File CSV wajib diunggah.',
            'importFile.mimes' => 'Format file harus berupa CSV atau TXT.',
            'importFile.max' => 'Ukuran file maksimal 5MB.',
        ]);

        $path = $this->importFile->getRealPath();
        $content = file_get_contents($path);

        // Hapus UTF-8 BOM jika ada
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
        $lines = explode("\n", str_replace("\r", "", $content));
        $lines = array_filter(array_map('trim', $lines));

        if (count($lines) < 2) {
            $this->addError('importFile', 'File CSV kosong atau tidak memiliki data.');
            return;
        }

        // Auto Detect Delimiter (';' vs ',')
        $firstLine = $lines[0];
        $delimiter = (substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';

        $rawHeader = array_shift($lines);
        $headerRow = array_map(function ($h) {
            return strtolower(trim(str_replace(['"', "'"], '', $h)));
        }, str_getcsv($rawHeader, $delimiter));

        // Mapping Kolom Fleksibel berdasarkan nama header
        $map = [
            'sku'             => $this->findHeaderIndex($headerRow, ['sku', 'kode sku', 'kode_sku', 'kode']),
            'name'            => $this->findHeaderIndex($headerRow, ['nama produk', 'nama_produk', 'nama', 'name', 'produk']),
            'category'        => $this->findHeaderIndex($headerRow, ['kategori', 'category', 'kategori_produk']),
            'unit'            => $this->findHeaderIndex($headerRow, ['satuan', 'unit', 'satuan_produk']),
            'brand'           => $this->findHeaderIndex($headerRow, ['merek', 'brand', 'merk']),
            'supplier'        => $this->findHeaderIndex($headerRow, ['supplier', 'pemasok']),
            'barcode'         => $this->findHeaderIndex($headerRow, ['barcode', 'kode_barcode']),
            'part_number'     => $this->findHeaderIndex($headerRow, ['part number', 'part_number', 'no_part', 'nomor part']),
            'price_capital'   => $this->findHeaderIndex($headerRow, ['harga modal', 'harga_modal', 'hpp', 'harga beli', 'harga_beli']),
            'price_selling'   => $this->findHeaderIndex($headerRow, ['harga jual retail', 'harga jual', 'harga_jual', 'harga retail', 'price_selling']),
            'price_reseller'  => $this->findHeaderIndex($headerRow, ['harga jual reseller', 'harga reseller', 'harga_reseller', 'harga grosir', 'price_reseller']),
            'stock_min_alert' => $this->findHeaderIndex($headerRow, ['stok minimum', 'stok_minimum', 'min_stok', 'stock_min_alert']),
            'stock_max'       => $this->findHeaderIndex($headerRow, ['stok maksimum', 'stok_maksimum', 'max_stok', 'stock_max']),
            'ownership_type'  => $this->findHeaderIndex($headerRow, ['kepemilikan', 'ownership_type', 'tipe_kepemilikan']),
            'description'     => $this->findHeaderIndex($headerRow, ['deskripsi', 'description', 'keterangan']),
        ];

        $createdCount = 0;
        $updatedCount = 0;

        DB::transaction(function () use ($lines, $delimiter, $map, &$createdCount, &$updatedCount) {
            foreach ($lines as $line) {
                if (empty($line)) continue;
                $row = str_getcsv($line, $delimiter);

                $getVal = function ($key) use ($row, $map) {
                    $idx = $map[$key] ?? -1;
                    return ($idx !== -1 && isset($row[$idx])) ? trim(str_replace(['"', "'"], '', $row[$idx])) : null;
                };

                $name = $getVal('name');
                if (empty($name)) continue; // lewati jika nama kosong

                $sku = $getVal('sku');
                if (empty($sku)) {
                    $sku = 'PRD-' . strtoupper(Str::random(6));
                }

                // 1. Resolve Kategori (Auto-create jika belum ada)
                $catName = $getVal('category') ?: 'Lainnya';
                $category = Category::whereRaw('LOWER(name) = ?', [strtolower($catName)])->first();
                if (!$category) {
                    $category = Category::create(['name' => ucwords($catName), 'is_active' => true]);
                }

                // 2. Resolve Satuan (Auto-create jika belum ada)
                $unitName = $getVal('unit') ?: 'Pcs';
                $unit = Unit::whereRaw('LOWER(name) = ?', [strtolower($unitName)])
                    ->orWhereRaw('LOWER(abbreviation) = ?', [strtolower($unitName)])
                    ->first();
                if (!$unit) {
                    $unit = Unit::create([
                        'name'         => ucwords($unitName),
                        'abbreviation' => strtoupper(substr($unitName, 0, 5)),
                    ]);
                }

                // 3. Resolve Merek
                $brandId = null;
                $brandName = $getVal('brand');
                if ($brandName) {
                    $brand = Brand::whereRaw('LOWER(name) = ?', [strtolower($brandName)])->first();
                    if (!$brand) {
                        $brand = Brand::create(['name' => ucwords($brandName), 'is_active' => true]);
                    }
                    $brandId = $brand->id;
                }

                // 4. Resolve Supplier
                $supplierId = null;
                $suppName = $getVal('supplier');
                if ($suppName) {
                    $supp = Supplier::whereRaw('LOWER(name) = ?', [strtolower($suppName)])->first();
                    if (!$supp) {
                        $supp = Supplier::create(['name' => ucwords($suppName), 'is_active' => true]);
                    }
                    $supplierId = $supp->id;
                }

                // Pembersihan format harga (misal "Rp 50.000" -> 50000)
                $parsePrice = function ($val) {
                    if (!$val) return 0.0;
                    $clean = preg_replace('/[^\d\.]/', '', str_replace(',', '.', str_replace('.', '', $val)));
                    return is_numeric($clean) ? (float) $clean : 0.0;
                };

                $priceCapital = $parsePrice($getVal('price_capital'));
                $priceSelling = $parsePrice($getVal('price_selling'));
                $priceReseller = $parsePrice($getVal('price_reseller'));
                $stockMin = (int) ($getVal('stock_min_alert') ?? 5);
                $stockMax = $getVal('stock_max') ? (int) $getVal('stock_max') : null;
                $ownership = in_array(strtolower($getVal('ownership_type')), ['consignment', 'konsinyasi']) ? 'consignment' : 'owned';

                $productData = [
                    'type'            => 'GOODS',
                    'name'            => $name,
                    'category_id'     => $category->id,
                    'unit_id'         => $unit->id,
                    'brand_id'        => $brandId,
                    'supplier_id'     => $supplierId,
                    'barcode'         => $getVal('barcode'),
                    'part_number'     => $getVal('part_number'),
                    'price_capital'   => $priceCapital,
                    'price_selling'   => $priceSelling,
                    'price_reseller'  => $priceReseller,
                    'stock_min_alert' => $stockMin,
                    'stock_max'       => $stockMax,
                    'ownership_type'  => $ownership,
                    'description'     => $getVal('description'),
                    'is_active'       => true,
                ];

                $existing = Product::where('sku', $sku)->first();
                if ($existing) {
                    $existing->update($productData);
                    $updatedCount++;
                } else {
                    $productData['sku'] = $sku;
                    $productData['stock_current'] = 0;
                    Product::create($productData);
                    $createdCount++;
                }
            }
        });

        // Hapus cache master data agar dropdown di form langsung terupdate
        Cache::forget('product_form_categories');
        Cache::forget('product_form_units');
        Cache::forget('product_form_brands');
        Cache::forget('product_form_suppliers');
        $this->refreshMasterData();

        $msg = "Import Selesai! {$createdCount} produk baru ditambahkan, {$updatedCount} produk diperbarui.";

        try {
            Flux::modal('import-modal')->close();
            Flux::toast($msg, variant: 'success');
        } catch (\Throwable $e) {
            // Ignore in CLI testing environment
        }

        $this->reset('importFile');
        $this->dispatch('notify', message: $msg);
        session()->flash('success', $msg);
    }

    private function findHeaderIndex(array $headers, array $candidates): int
    {
        foreach ($headers as $idx => $h) {
            foreach ($candidates as $cand) {
                if (str_contains($h, $cand)) {
                    return $idx;
                }
            }
        }
        return -1;
    }

    public function render()
    {
        $products = Product::goods()
            ->with(['category:id,name', 'unit:id,name,abbreviation', 'supplier:id,name', 'brand:id,name'])
            ->select(['id', 'name', 'sku', 'barcode', 'image_path', 'category_id', 'unit_id', 'supplier_id', 'brand_id', 'price_capital', 'price_selling', 'stock_current', 'stock_min_alert', 'ownership_type', 'is_active', 'type', 'created_at', 'price_reseller'])
            ->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('sku', 'like', '%' . $this->search . '%')
                    ->orWhere('barcode', 'like', '%' . $this->search . '%')
                    ->orWhere('part_number', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.store.product-index', [
            'products'      => $products,
            'isEditMode'    => $this->isEditMode,
            'categories'    => $this->categories,
            'units'         => $this->units,
            'suppliers'     => $this->suppliers,
            'brands'        => $this->brands,
            'importFile'    => $this->importFile,
        ]);
    }
}
