<?php

namespace App\Livewire\Bengkel;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Vehicle;
use App\Models\Customer;
use Livewire\Attributes\Title;

#[Title('Kendaraan')]
class VehicleIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $vehicleId;
    public $customer_id = '';
    public $plate_number = '';
    public $brand = '';
    public $type = '';
    public $year;
    public $color = '';
    public $notes = '';

    // camelCase aliases agar konsisten dengan spec task (sinkron ke snake_case)
    public $customerId;
    public $plateNumber;
    public $vehicleType;

    protected $rules = [
        'customer_id' => 'required|exists:customers,id',
        'plate_number' => 'nullable|string|max:20',
        'brand' => 'required|string|max:100',
        'type' => 'required|string|max:100',
        'year' => 'nullable|integer|min:1900|max:2100',
        'color' => 'nullable|string|max:50',
        'notes' => 'nullable|string',
    ];

    public function render()
    {
        $vehicles = Vehicle::with('customer')
            ->when($this->search, fn($q) => $q->where('plate_number', 'like', "%{$this->search}%")
                ->orWhere('brand', 'like', "%{$this->search}%")
                ->orWhere('type', 'like', "%{$this->search}%")
            )
            ->latest()
            ->paginate(15);

        $customers = Customer::where('is_active', true)->orderBy('name')->get();

        return view('livewire.bengkel.vehicle-index', [
            'vehicles' => $vehicles,
            'customers' => $customers,
        ]);
    }

    private function syncAliases(): void
    {
        // sinkronkan camelCase -> snake_case jika snake kosong tapi camel terisi (untuk kompatibilitas)
        if (empty($this->customer_id) && !empty($this->customerId)) {
            $this->customer_id = $this->customerId;
        }
        if (empty($this->plate_number) && !empty($this->plateNumber)) {
            $this->plate_number = $this->plateNumber;
        }
        if (empty($this->type) && !empty($this->vehicleType)) {
            $this->type = $this->vehicleType;
        }
        // sinkron balik agar kedua versi konsisten
        $this->customerId = $this->customer_id;
        $this->plateNumber = $this->plate_number;
        $this->vehicleType = $this->type;
    }

    public function save()
    {
        $this->syncAliases();
        $this->validate();

        Vehicle::updateOrCreate(['id' => $this->vehicleId], [
            'customer_id' => $this->customer_id,
            'plate_number' => $this->plate_number,
            'brand' => $this->brand,
            'type' => $this->type,
            'year' => $this->year,
            'color' => $this->color,
            'notes' => $this->notes,
        ]);

        $this->resetForm();
        session()->flash('success', 'Kendaraan berhasil disimpan.');
    }

    public function edit($id)
    {
        $v = Vehicle::findOrFail($id);
        $this->vehicleId = $v->id;
        $this->customer_id = $v->customer_id;
        $this->plate_number = $v->plate_number;
        $this->brand = $v->brand;
        $this->type = $v->type;
        $this->year = $v->year;
        $this->color = $v->color;
        $this->notes = $v->notes;

        // sync ke alias camelCase
        $this->customerId = $this->customer_id;
        $this->plateNumber = $this->plate_number;
        $this->vehicleType = $this->type;

        $this->showModal = true;
    }

    public function delete($id)
    {
        Vehicle::findOrFail($id)->delete();
        session()->flash('success', 'Kendaraan berhasil dihapus.');
    }

    public function resetForm()
    {
        $this->reset(['showModal', 'vehicleId', 'customer_id', 'plate_number', 'brand', 'type', 'year', 'color', 'notes', 'customerId', 'plateNumber', 'vehicleType']);
        $this->resetValidation();
    }
}
