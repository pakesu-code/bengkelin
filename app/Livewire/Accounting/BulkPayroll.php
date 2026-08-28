<?php

namespace App\Livewire\Accounting;

use App\Models\User;
use App\Models\Transaction;
use App\Models\Account;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Livewire\Attributes\Title;

#[Title('Penggajian Kolektif')]
class BulkPayroll extends Component
{
    public $month;
    public $year;
    public $default_amount = 0;
    public $payment_method = 'TRANSFER';
    public $target_account = '101.02';
    public $selectedMembers = [];
    public $salaryAmounts = [];
    public $selectAll = false;

    public function mount()
    {
        $this->month = date('n');
        $this->year = date('Y');
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $periodDate = Carbon::create($this->year, $this->month, 1)->format('Y-m-d');
            
            $this->selectedMembers = User::whereIn('role', ['admin', 'staff', 'cashier'])
                ->whereDoesntHave('transactions', function($q) use ($periodDate) {
                    $q->where('type', 'EXPENSE')
                      ->where('period', $periodDate)
                      ->where('notes', 'like', '%[Category: SALARY]%');
                })
                ->pluck('id')->map(fn($id) => (string)$id)->toArray();
        } else {
            $this->selectedMembers = [];
        }
    }

    public function applyDefaultAmount()
    {
        foreach($this->selectedMembers as $id) {
            $this->salaryAmounts[$id] = $this->default_amount;
        }
    }

    public function save()
    {
        if (empty($this->selectedMembers)) {
            $this->dispatch('notify', message: 'Pilih minimal satu staf.', type: 'error');
            return;
        }

        $periodDate = Carbon::create($this->year, $this->month, 1)->format('Y-m-d');

        DB::transaction(function () use ($periodDate) {
            foreach ($this->selectedMembers as $userId) {
                $amount = $this->salaryAmounts[$userId] ?? 0;
                if ($amount <= 0) continue;

                $user = User::find($userId);
                $notes = "Gaji {$user->name} Periode " . Carbon::parse($periodDate)->translatedFormat('F Y') . " [Category: SALARY] [Target: {$this->target_account}]";

                Transaction::create([
                    'invoice_code' => Transaction::generateCode(),
                    'user_id' => Auth::id(),
                    'type' => 'EXPENSE',
                    'period' => $periodDate,
                    'payment_method' => $this->payment_method,
                    'status' => 'PAID',
                    'total_amount' => $amount,
                    'final_amount' => $amount,
                    'notes' => $notes,
                ]);
            }
        });

        $this->reset(['selectedMembers', 'salaryAmounts', 'selectAll']);
        $this->dispatch('notify', message: 'Gaji kolektif berhasil diproses!');
    }

    public function render()
    {
        $periodDate = Carbon::create($this->year, $this->month, 1)->format('Y-m-d');

        $users = User::whereIn('role', ['admin', 'staff', 'cashier'])
            ->with(['transactions' => function($q) use ($periodDate) {
                $q->where('type', 'EXPENSE')
                  ->where('period', $periodDate)
                  ->where('notes', 'like', '%[Category: SALARY]%');
            }])
            ->get()
            ->map(function($u) {
                $u->has_paid_period = $u->transactions->count() > 0;
                return $u;
            })
            ->sortBy('name');

        return view('livewire.accounting.bulk-payroll', [
            'members' => $users
        ]);
    }
}
