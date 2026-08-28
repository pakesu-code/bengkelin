<?php

namespace App\Livewire\Accounting;

use Livewire\Component;
use App\Models\Account;
use Livewire\Attributes\Title;

#[Title('Daftar Akun (COA)')]
class CoaIndex extends Component
{
    public $showModal = false;
    public $code, $name, $type, $normal_balance;

    public function create() { $this->reset(); $this->showModal = true; }

    public function save() {
        $this->validate([
            'code' => 'required|unique:accounts,code',
            'name' => 'required',
            'type' => 'required',
            'normal_balance' => 'required'
        ]);

        Account::create([
            'code' => $this->code,
            'name' => $this->name,
            'type' => $this->type,
            'normal_balance' => $this->normal_balance
        ]);

        $this->showModal = false;
        $this->dispatch('notify', message: 'Akun berhasil dibuat');
    }

    public function render()
    {
        $accounts = Account::orderBy('code')->get()->groupBy('type');
        return view('livewire.accounting.coa-index', ['accounts' => $accounts]);
    }
}