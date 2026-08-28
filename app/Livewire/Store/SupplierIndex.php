<?php

namespace App\Livewire\Store;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Supplier;
use Livewire\Attributes\Title;
use Flux\Flux;

#[Title('Master Supplier')]
class SupplierIndex extends Component
{
    use WithPagination;

    public $isEditMode = false;
    public $supplierIdToEdit = null;

    // Form
    public $name, $contact_person, $phone, $address;
    public $is_active = true;

    // Search
    public $search = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function resetForm()
    {
        $this->reset(['name', 'contact_person', 'phone', 'address', 'is_active', 'isEditMode', 'supplierIdToEdit']);
        $this->is_active = true;
    }

    public function create()
    {
        $this->resetForm();
        Flux::modal('supplier-modal')->show();
    }

    public function edit($id)
    {
        $this->resetForm();
        $this->isEditMode = true;
        $this->supplierIdToEdit = $id;

        $s = Supplier::findOrFail($id);
        $this->name = $s->name;
        $this->contact_person = $s->contact_person;
        $this->phone = $s->phone;
        $this->address = $s->address;
        $this->is_active = $s->is_active;

        Flux::modal('supplier-modal')->show();
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $data = [
            'name' => $this->name,
            'contact_person' => $this->contact_person,
            'phone' => $this->phone,
            'address' => $this->address,
            'is_active' => $this->is_active,
        ];

        if ($this->isEditMode) {
            Supplier::find($this->supplierIdToEdit)->update($data);
        } else {
            Supplier::create($data);
        }

        Flux::modal('supplier-modal')->close();
        Flux::toast('Data supplier disimpan.', variant: 'success');
        $this->dispatch('notify', message: 'Data supplier disimpan.');
    }

    public function delete($id)
    {
        Supplier::findOrFail($id)->delete();
        $this->dispatch('notify', message: 'Supplier dihapus.');
    }

    public function render()
    {
        $suppliers = Supplier::where('name', 'like', '%' . $this->search . '%')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.store.supplier-index', [
            'suppliers' => $suppliers
        ]);
    }
}
