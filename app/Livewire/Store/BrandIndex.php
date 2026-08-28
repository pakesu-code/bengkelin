<?php

namespace App\Livewire\Store;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Brand;
use Livewire\Attributes\Title;
use Flux\Flux;

#[Title('Master Merek Onderdil')]
class BrandIndex extends Component
{
    use WithPagination;

    public $isEditMode = false;
    public $brandIdToEdit = null;

    public $name;
    public $code;
    public $description;
    public $is_active = true;
    public $search = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function resetForm()
    {
        $this->reset(['name', 'code', 'description', 'is_active', 'isEditMode', 'brandIdToEdit']);
        $this->is_active = true;
    }

    public function create()
    {
        $this->resetForm();
        Flux::modal('brand-modal')->show();
    }

    public function edit($id)
    {
        $this->resetForm();
        $this->isEditMode = true;
        $this->brandIdToEdit = $id;
        $brand = Brand::findOrFail($id);
        $this->name = $brand->name;
        $this->code = $brand->code;
        $this->description = $brand->description;
        $this->is_active = $brand->is_active;
        Flux::modal('brand-modal')->show();
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ];
        if ($this->isEditMode) {
            $rules['name'] = 'required|string|max:255|unique:brands,name,' . $this->brandIdToEdit;
        } else {
            $rules['name'] = 'required|string|max:255|unique:brands,name';
        }
        $this->validate($rules);

        if ($this->isEditMode) {
            Brand::findOrFail($this->brandIdToEdit)->update([
                'name' => $this->name,
                'description' => $this->description,
                'is_active' => $this->is_active,
            ]);
        } else {
            Brand::create([
                'name' => $this->name,
                'description' => $this->description,
                'is_active' => $this->is_active,
            ]);
        }
        Flux::modal('brand-modal')->close();
        Flux::toast($this->isEditMode ? 'Merek diperbarui!' : 'Merek berhasil dibuat!', variant: 'success');
        $this->dispatch('notify', message: $this->isEditMode ? 'Merek diperbarui!' : 'Merek berhasil dibuat!');
    }

    public function delete($id)
    {
        Brand::findOrFail($id)->delete();
        $this->dispatch('notify', message: 'Merek dihapus.');
    }

    public function render()
    {
        $brands = Brand::where('name', 'like', '%' . $this->search . '%')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('livewire.store.brand-index', ['brands' => $brands]);
    }
}
