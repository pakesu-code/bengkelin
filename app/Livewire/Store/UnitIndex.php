<?php

namespace App\Livewire\Store;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Unit;
use Livewire\Attributes\Title;
use Flux\Flux;

#[Title('Master Satuan Onderdil')]
class UnitIndex extends Component
{
    use WithPagination;

    public $isEditMode = false;
    public $unitIdToEdit = null;
    public $unitId = null;

    public $name = null;
    public $abbreviation = null;

    public function resetForm()
    {
        $this->reset(['name', 'abbreviation', 'isEditMode', 'unitIdToEdit', 'unitId']);
        $this->isEditMode = false;
    }

    public function create()
    {
        $this->resetForm();
        Flux::modal('unit-modal')->show();
    }

    public function edit($id)
    {
        $this->resetForm();
        $this->isEditMode = true;
        $this->unitIdToEdit = $id;
        $this->unitId = $id;

        $unit = Unit::findOrFail($id);
        $this->name = $unit->name;
        $this->abbreviation = $unit->abbreviation;

        Flux::modal('unit-modal')->show();
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:50',
            'abbreviation' => 'required|string|max:10',
        ]);

        if ($this->isEditMode) {
            Unit::find($this->unitIdToEdit)->update([
                'name' => $this->name,
                'abbreviation' => $this->abbreviation,
            ]);
        } else {
            Unit::create([
                'name' => $this->name,
                'abbreviation' => $this->abbreviation,
            ]);
        }

        Flux::modal('unit-modal')->close();
        Flux::toast('Data satuan berhasil disimpan!', variant: 'success');
        $this->dispatch('notify', message: 'Data satuan berhasil disimpan!');
    }

    public function delete($id)
    {
        // Optional: Cek relasi ke produk sebelum hapus
        Unit::findOrFail($id)->delete();
        $this->dispatch('notify', message: 'Satuan dihapus.');
    }

    public function render()
    {
        return view('livewire.store.unit-index', [
            'units' => Unit::orderBy('name')->paginate(10),
            'isEditMode' => $this->isEditMode,
        ]);
    }
}