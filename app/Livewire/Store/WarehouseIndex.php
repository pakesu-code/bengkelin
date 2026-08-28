<?php

namespace App\Livewire\Store;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Warehouse;
use Livewire\Attributes\Title;
use Flux\Flux;

#[Title('Daftar Gudang Bengkel')]
class WarehouseIndex extends Component
{
    use WithPagination;

    public $isEditMode = false;
    public $warehouseIdToEdit = null;

    public $name;
    public $code;
    public $address;
    public $phone;
    public $is_active = true;
    public $is_default = false;
    public $search = '';

    public function resetForm()
    {
        $this->reset(['name','code','address','phone','is_active','is_default','isEditMode','warehouseIdToEdit']);
        $this->is_active = true;
        $this->is_default = false;
    }

    public function create()
    {
        $this->resetForm();
        Flux::modal('warehouse-modal')->show();
    }

    public function edit($id)
    {
        $this->resetForm();
        $this->isEditMode = true;
        $this->warehouseIdToEdit = $id;
        $w = Warehouse::findOrFail($id);
        $this->name = $w->name;
        $this->code = $w->code;
        $this->address = $w->address;
        $this->phone = $w->phone;
        $this->is_active = $w->is_active;
        $this->is_default = $w->is_default;
        Flux::modal('warehouse-modal')->show();
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
        ]);

        if ($this->is_default) {
            \App\Models\Warehouse::query()->update(['is_default'=>false]);
        }

        if ($this->isEditMode) {
            Warehouse::findOrFail($this->warehouseIdToEdit)->update([
                'name'=>$this->name,
                'address'=>$this->address,
                'phone'=>$this->phone,
                'is_active'=>$this->is_active,
                'is_default'=>$this->is_default,
            ]);
        } else {
            Warehouse::create([
                'name'=>$this->name,
                'address'=>$this->address,
                'phone'=>$this->phone,
                'is_active'=>$this->is_active,
                'is_default'=>$this->is_default,
            ]);
        }
        Flux::modal('warehouse-modal')->close();
        Flux::toast($this->isEditMode ? 'Gudang diperbarui!' : 'Gudang dibuat!', variant: 'success');
        $this->dispatch('notify', message: $this->isEditMode ? 'Gudang diperbarui!' : 'Gudang dibuat!');
    }

    public function delete($id)
    {
        $w = Warehouse::findOrFail($id);
        if ($w->is_default) {
            $this->dispatch('notify', message: 'Gudang default tidak bisa dihapus', type: 'error');
            return;
        }
        $w->delete();
        $this->dispatch('notify', message: 'Gudang dihapus.');
    }

    public function render()
    {
        $warehouses = Warehouse::where('name','like','%'.$this->search.'%')
            ->orWhere('code','like','%'.$this->search.'%')
            ->orderBy('is_default','desc')->orderBy('created_at','desc')
            ->paginate(10);
        return view('livewire.store.warehouse-index', ['warehouses'=>$warehouses]);
    }
}
