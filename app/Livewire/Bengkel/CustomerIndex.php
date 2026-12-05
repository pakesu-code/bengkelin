<?php

namespace App\Livewire\Bengkel;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Customer;
use Livewire\Attributes\Title;

#[Title('Pelanggan')]
class CustomerIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $customerId;
    public $name = '';
    public $phone = '';
    public $email = '';
    public $address = '';
    public $customerType = ''; 

    protected $rules = [
        'name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'email' => 'nullable|email|max:255',
        'address' => 'nullable|string',
        'customerType'=>'nullable|string',
    ];

    public function render()
    {
        $customers = Customer::query()
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('phone', 'like', "%{$this->search}%")->orWhere('customer_type', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate(15);

        return view('livewire.bengkel.customer-index', ['customers' => $customers]);
    }

    public function save()
    {
        $this->validate();
        //dd($this->customerType);
        $ctm =Customer::updateOrCreate(['id' => $this->customerId], [
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'customer_type' => $this->customerType,
        ]);

        //dd($ctm);
        
        $this->reset(['showModal', 'customerId', 'name', 'phone', 'email', 'address','customerType']);
        session()->flash('success', 'Pelanggan berhasil disimpan.');
    }

    public function edit($id)
    {
        $c = Customer::findOrFail($id);
        $this->customerId = $c->id;
        $this->name = $c->name;
        $this->phone = $c->phone;
        $this->email = $c->email;
        $this->address = $c->address;
        $this->showModal = true;
        $this->customerType = $c->customer_type; 
    }

    public function delete($id)
    {
        Customer::findOrFail($id)->delete();
        session()->flash('success', 'Pelanggan berhasil dihapus.');
    }

    public function resetForm()
    {
        $this->reset(['showModal', 'customerId', 'name', 'phone', 'email', 'address']);
        $this->customerType = 'retail';
    }
}
