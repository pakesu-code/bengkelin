<?php

namespace App\Livewire\Bengkel;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Technician;
use Livewire\Attributes\Title;

#[Title('Teknisi')]
class TechnicianIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $technicianId;
    public $name = '';
    public $phone = '';
    public $specialization = '';
    public $commissionRate = 0;
    public $isActive = true;

    protected $rules = [
        'name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'specialization' => 'nullable|string|max:255',
        'commissionRate' => 'numeric|min:0|max:100',
    ];

    public function render()
    {
        $technicians = Technician::query()
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate(15);

        return view('livewire.bengkel.technician-index', ['technicians' => $technicians]);
    }

    public function save()
    {
        $this->validate();
        Technician::updateOrCreate(['id' => $this->technicianId], [
            'name' => $this->name,
            'phone' => $this->phone,
            'specialization' => $this->specialization,
            'commission_rate' => $this->commissionRate,
            'is_active' => $this->isActive,
        ]);
        $this->reset(['showModal', 'technicianId', 'name', 'phone', 'specialization', 'commissionRate', 'isActive']);
        session()->flash('success', 'Teknisi berhasil disimpan.');
    }

    public function edit($id)
    {
        $t = Technician::findOrFail($id);
        $this->technicianId = $t->id;
        $this->name = $t->name;
        $this->phone = $t->phone;
        $this->specialization = $t->specialization;
        $this->commissionRate = $t->commission_rate;
        $this->isActive = $t->is_active;
        $this->showModal = true;
    }

    public function delete($id)
    {
        Technician::findOrFail($id)->delete();
        session()->flash('success', 'Teknisi berhasil dihapus.');
    }

    public function resetForm()
    {
        $this->reset(['showModal', 'technicianId', 'name', 'phone', 'specialization', 'commissionRate', 'isActive']);
    }
}
