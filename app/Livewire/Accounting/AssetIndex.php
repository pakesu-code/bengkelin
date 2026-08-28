<?php

namespace App\Livewire\Accounting;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\Category;
use App\Models\Unit;
use App\Models\Transaction;
use App\Models\Account;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Carbon\Carbon;

#[Title('Master Aset Sewa')]
class AssetIndex extends Component
{
    use WithPagination, WithFileUploads;

    public $showModal = false;
    public $showDepreciationModal = false;
    public $isEditMode = false;
    public $assetIdToEdit = null;

    // Form Fields
    public $name, $sku, $image, $existingImage, $category_id, $unit_id;
    public $price_capital, $price_selling, $is_active = true;
    public $depreciation_rate = 0; // Tarif penyusutan
    
    // Depreciation Modal Fields
    public $depreciationDate;

    public $categories = [], $units = [], $search = '';

    public function mount()
    {
        $this->categories = Category::active()->orderBy('name')->get();
        $this->units = Unit::orderBy('name')->get();
        $this->depreciationDate = Carbon::today()->format('Y-m-d');
    }

    public function resetForm()
    {
        $this->reset(['name', 'sku', 'image', 'existingImage', 'category_id', 'unit_id', 'price_capital', 'price_selling', 'is_active', 'isEditMode', 'assetIdToEdit', 'depreciation_rate']);
        $this->is_active = true;
    }

    public function create() { $this->resetForm(); $this->showModal = true; }

    public function edit($id)
    {
        $this->resetForm();
        $this->isEditMode = true;
        $this->assetIdToEdit = $id;
        $asset = Product::findOrFail($id);
        $this->name = $asset->name;
        $this->sku = $asset->sku;
        $this->existingImage = $asset->image_path;
        $this->category_id = $asset->category_id;
        $this->unit_id = $asset->unit_id;
        $this->price_capital = $asset->price_capital;
        $this->price_selling = $asset->price_selling;
        $this->depreciation_rate = $asset->depreciation_rate;
        $this->is_active = $asset->is_active;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|unique:products,sku,' . ($this->assetIdToEdit ?? 'NULL'),
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            'price_capital' => 'required|numeric|min:0',
            'depreciation_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        DB::transaction(function () {
            $data = [
                'type' => 'ASSET',
                'name' => $this->name,
                'sku' => $this->sku,
                'category_id' => $this->category_id,
                'unit_id' => $this->unit_id,
                'price_capital' => $this->price_capital,
                'price_selling' => $this->price_selling ?? 0,
                'depreciation_rate' => $this->depreciation_rate ?? 0,
                'stock_current' => 1,
                'ownership_type' => 'owned',
                'is_active' => $this->is_active,
            ];

            if (!$this->isEditMode) {
                // Saat input awal, nilai buku = harga perolehan
                $data['current_value'] = $this->price_capital;
            }

            if ($this->image) {
                if ($this->isEditMode && $this->existingImage) Storage::disk('public')->delete($this->existingImage);
                $data['image_path'] = $this->image->store('assets', 'public');
            }

            if ($this->isEditMode) {
                // Jika edit, kita hanya update data deskriptif, nilai buku tidak diubah manual
                Product::find($this->assetIdToEdit)->update(collect($data)->except(['current_value'])->toArray());
            } else {
                Product::create($data);

                // Jurnal Saldo Awal Aset
                Transaction::create([
                    'user_id' => Auth::id(),
                    'type' => 'INITIAL_STOCK',
                    'total_amount' => $this->price_capital,
                    'final_amount' => $this->price_capital,
                    'payment_method' => 'CASH',
                    'status' => 'PAID',
                    'notes' => "Registrasi Aset Awal: {$this->name} [Type: ASSET] [Target: 104.01]",
                ]);
            }
        });

        $this->showModal = false;
        $this->dispatch('notify', message: 'Data aset berhasil disimpan.');
    }

    // --- FITUR BARU: PROSES PENYUSUTAN ---
    public function openDepreciationModal()
    {
        $this->depreciationDate = Carbon::today()->format('Y-m-d');
        $this->showDepreciationModal = true;
    }

    public function processDepreciation()
    {
        $this->validate(['depreciationDate' => 'required|date|before_or_equal:today']);

        $assets = Product::asset()
            ->where('is_active', true)
            ->where('current_value', '>', 1) // Hanya yang masih punya nilai buku
            ->where('depreciation_rate', '>', 0) // Yang punya tarif penyusutan
            ->get();

        if ($assets->isEmpty()) {
            $this->dispatch('notify', message: 'Tidak ada aset yang perlu disusutkan saat ini.', type: 'info');
            $this->showDepreciationModal = false;
            return;
        }

        DB::transaction(function () use ($assets) {
            $totalDepreciation = 0;
            $notes = "Penyusutan Aset Periode " . Carbon::parse($this->depreciationDate)->format('F Y') . ":\n";

            foreach ($assets as $asset) {
                // Hitung penyusutan bulanan sederhana (Garis Lurus)
                // Rumus: (Harga Perolehan * Tarif Tahunan %) / 12 bulan
                $monthlyDepreciation = ($asset->price_capital * ($asset->depreciation_rate / 100)) / 12;

                // Pastikan tidak melebihi nilai buku tersisa (sisakan Rp1 sebagai nilai residu)
                $depreciationAmount = min($monthlyDepreciation, $asset->current_value - 1);

                if ($depreciationAmount > 0) {
                    $asset->decrement('current_value', $depreciationAmount);
                    $asset->update(['last_depreciation_date' => $this->depreciationDate]);
                    
                    $totalDepreciation += $depreciationAmount;
                    $notes .= "- {$asset->name}: Rp " . number_format($depreciationAmount, 0) . "\n";
                }
            }

            if ($totalDepreciation > 0) {
                // Buat Transaksi Jurnal Penyusutan
                Transaction::create([
                    'user_id' => Auth::id(),
                    'type' => 'ASSET_DEPRECIATION',
                    'total_amount' => $totalDepreciation,
                    'final_amount' => $totalDepreciation,
                    'payment_method' => 'CASH', // Metode non-kas
                    'status' => 'PAID',
                    'transaction_date' => $this->depreciationDate,
                    // Tag khusus agar diobservasi: Debit Beban (misal 601.01), Kredit Akumulasi (104.02)
                    'notes' => $notes . "[Type: DEPRECIATION] [Debit: 601.01] [Credit: 104.02]",
                ]);
            }
        });

        $this->showDepreciationModal = false;
        $this->dispatch('notify', message: 'Proses penyusutan aset berhasil dilakukan.');
    }

    public function render()
    {
        $assets = Product::asset()->with(['category', 'unit'])
            ->where(fn($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('sku', 'like', "%{$this->search}%"))
            ->latest()->paginate(10);

        return view('livewire.accounting.asset-index', ['assets' => $assets]);
    }
}