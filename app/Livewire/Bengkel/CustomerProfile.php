<?php

namespace App\Livewire\Bengkel;

use Livewire\Component;
use App\Models\Customer;
use Livewire\Attributes\Title;

#[Title('Profil Pelanggan')]
class CustomerProfile extends Component
{
    public $customerId;
    public $name = '';
    public $phone = '';
    public $email = '';
    public $address = '';
    public $showVehicleModal = false;
    public $vehicleId;
    public $brand = '';
    public $vehicleType = '';
    public $year = '';
    public $plateNumber = '';
    public $color = '';
    public $customerType='retail';

    protected $rules = [
        'name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'email' => 'nullable|email',
        'address' => 'nullable|string',
        'customerType' => 'required|in:retail,reseller', 
    ];

    public function mount($id)
    {
        $customer = Customer::with(['vehicles', 'serviceOrders.vehicle'])->findOrFail($id);
        $this->customerId = $customer->id;
        $this->name = $customer->name;
        $this->phone = $customer->phone;
        $this->email = $customer->email;
        $this->address = $customer->address;
        $this->customerType = $customer->customer_type ?? 'retail'; 
    }

    public function render()
    {
        $customer = Customer::with(['vehicles', 'serviceOrders.vehicle'])->findOrFail($this->customerId);
        return view('livewire.bengkel.customer-profile', ['customer' => $customer]);
    }

    public function saveProfile()
    {
        $this->validate();
        Customer::findOrFail($this->customerId)->update([
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'customer_type' => $this->customerType, 
        ]);
        session()->flash('success', 'Profil pelanggan berhasil diperbarui.');
    }

    public function saveVehicle()
    {
        $this->validate(['brand' => 'required', 'vehicleType' => 'required']);
        \App\Models\Vehicle::updateOrCreate(['id' => $this->vehicleId], [
            'customer_id' => $this->customerId,
            'brand' => $this->brand,
            'type' => $this->vehicleType,
            'year' => $this->year,
            'plate_number' => $this->plateNumber,
            'color' => $this->color,
        ]);
        $this->reset(['showVehicleModal', 'vehicleId', 'brand', 'vehicleType', 'year', 'plateNumber', 'color']);
        session()->flash('success', 'Kendaraan berhasil disimpan.');
    }

    public function editVehicle($id)
    {
        $v = \App\Models\Vehicle::findOrFail($id);
        $this->vehicleId = $v->id;
        $this->brand = $v->brand;
        $this->vehicleType = $v->type;
        $this->year = $v->year;
        $this->plateNumber = $v->plate_number;
        $this->color = $v->color;
        $this->showVehicleModal = true;
    }

    public function deleteVehicle($id)
    {
        \App\Models\Vehicle::findOrFail($id)->delete();
        session()->flash('success', 'Kendaraan berhasil dihapus.');
    }
}
