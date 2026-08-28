<?php

namespace App\Livewire\Services;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;

#[Title('Manajemen Layanan Jasa')]
class ServiceIndex extends Component
{
    use WithPagination;

    public $showModal = false;
    public $isEditMode = false;
    public $serviceIdToEdit = null;

    // Form
    public $name = null;
    public $category_id = null;
    public $price_selling = 0; // Tarif Jasa ke Pelanggan
    public $commission_fee = 0; // Komisi untuk Petugas
    public $is_active = true;

    public $categories = [];

    public function mount()
    {
        $this->categories = Category::active()->get();
    }

    public function resetForm()
    {
        $this->reset(['name', 'category_id', 'price_selling', 'commission_fee', 'is_active', 'isEditMode', 'serviceIdToEdit']);
        $this->is_active = true;
    }

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function edit($id)
    {
        $this->resetForm();
        $this->isEditMode = true;
        $this->serviceIdToEdit = $id;

        $service = Product::findOrFail($id);
        $this->name = $service->name;
        $this->category_id = $service->category_id;
        $this->price_selling = $service->price_selling;
        $this->commission_fee = $service->commission_fee;
        $this->is_active = $service->is_active;

        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string',
            'category_id' => 'required',
            'price_selling' => 'required|numeric|min:0',
            'commission_fee' => 'required|numeric|min:0|lte:price_selling', // Komisi gaboleh lebih gede dari harga
        ], [
            'commission_fee.lte' => 'Komisi tidak boleh melebihi tarif jasa!'
        ]);

        $data = [
            'type' => 'SERVICE',
            'name' => $this->name,
            'sku' => 'SVC-' . time(), // Dummy SKU
            'category_id' => $this->category_id,
            'unit_id' => 1, // Default Pcs/Kali (Pastikan ID 1 ada atau sesuaikan)
            'price_capital' => 0, // Jasa biasanya tidak ada HPP langsung per unit
            'price_selling' => $this->price_selling,
            'commission_fee' => $this->commission_fee,
            'is_active' => $this->is_active,
            'stock_min_alert' => 0,
            'ownership_type' => 'owned'
        ];

        if ($this->isEditMode) {
            Product::find($this->serviceIdToEdit)->update($data);
        } else {
            Product::create($data);
        }

        $this->showModal = false;
        $this->dispatch('notify', message: 'Layanan jasa berhasil disimpan.');
    }

    public function render()
    {
        $services = Product::service()
            ->with('category')
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.services.service-index', [
            'services' => $services,
            'categories' => $this->categories,
            'isEditMode' => $this->isEditMode,
        ]);
    }
}