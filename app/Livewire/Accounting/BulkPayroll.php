<?php

namespace App\Livewire\Accounting;

use App\Models\User;
use App\Models\Transaction;
use App\Models\Account;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Livewire\Attributes\Title;

#[Title('Manajemen Pegawai & Penggajian')]
class BulkPayroll extends Component
{
    use WithPagination;

    // Active Tab: 'payroll', 'employees', 'history'
    public $activeTab = 'payroll';

    // Filter Periode Penggajian
    public $month;
    public $year;
    public $payment_method = 'TRANSFER';
    public $target_account = '101.02';
    public $selectedMembers = [];
    public $salaryAmounts = [];
    public $selectAll = false;

    // Search & Filter Pegawai
    public $searchEmployee = '';

    // Modal Employee Form State
    public $showEmployeeModal = false;
    public $editingEmployeeId = null;
    public $emp_name;
    public $emp_email;
    public $emp_password;
    public $emp_role = 'staff';
    public $emp_position_title;
    public $emp_phone;
    public $emp_basic_salary = 0;
    public $emp_bonus_allowance = 0;
    public $emp_bank_name;
    public $emp_bank_account;
    public $emp_is_active = true;

    public function mount()
    {
        $this->month = date('n');
        $this->year = date('Y');
        $this->loadDefaultSalaries();
    }

    public function updatedMonth()
    {
        $this->loadDefaultSalaries();
    }

    public function updatedYear()
    {
        $this->loadDefaultSalaries();
    }

    public function loadDefaultSalaries()
    {
        $users = User::whereIn('role', ['admin', 'staff', 'cashier', 'technician'])
            ->where('is_active', true)
            ->get();

        foreach ($users as $user) {
            if (!isset($this->salaryAmounts[$user->id])) {
                $this->salaryAmounts[$user->id] = (float)$user->basic_salary + (float)$user->bonus_allowance;
            }
        }
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $periodDate = Carbon::create($this->year, $this->month, 1)->format('Y-m-d');

            $this->selectedMembers = User::whereIn('role', ['admin', 'staff', 'cashier', 'technician'])
                ->where('is_active', true)
                ->whereDoesntHave('transactions', function($q) use ($periodDate) {
                    $q->where('type', 'EXPENSE')
                      ->whereRaw("period::text LIKE ?", [$periodDate . '%'])
                      ->where('notes', 'like', '%[Category: SALARY]%');
                })
                ->pluck('id')->map(fn($id) => (string)$id)->toArray();

            $this->loadDefaultSalaries();
        } else {
            $this->selectedMembers = [];
        }
    }

    public function applyDefaultSalariesAll()
    {
        $users = User::whereIn('role', ['admin', 'staff', 'cashier', 'technician'])->get();
        foreach ($users as $u) {
            $this->salaryAmounts[$u->id] = (float)$u->basic_salary + (float)$u->bonus_allowance;
        }
        $this->dispatch('notify', message: 'Nominal gaji standar (Pokok + Bonus) berhasil dimuat.');
    }

    public function savePayroll()
    {
        if (empty($this->selectedMembers)) {
            $this->dispatch('notify', message: 'Pilih minimal satu pegawai.', type: 'error');
            return;
        }

        $periodDate = Carbon::create($this->year, $this->month, 1)->format('Y-m-d');

        DB::transaction(function () use ($periodDate) {
            foreach ($this->selectedMembers as $userId) {
                $amount = $this->salaryAmounts[$userId] ?? 0;
                if ($amount <= 0) continue;

                $user = User::find($userId);
                if (!$user) continue;

                $basicVal = (float)$user->basic_salary;
                $bonusVal = (float)$user->bonus_allowance;

                if ($basicVal + $bonusVal > 0 && ($basicVal + $bonusVal) != $amount) {
                    $ratio = $amount / ($basicVal + $bonusVal);
                    $basicVal = round($basicVal * $ratio, 2);
                    $bonusVal = round($amount - $basicVal, 2);
                } elseif ($basicVal == 0 && $bonusVal == 0) {
                    $basicVal = $amount;
                    $bonusVal = 0;
                }

                $pokokFmt = number_format($basicVal, 0, ',', '.');
                $bonusFmt = number_format($bonusVal, 0, ',', '.');
                $notes = "Gaji {$user->name} ({$user->position_title}) Periode " . Carbon::parse($periodDate)->translatedFormat('F Y') . " [Category: SALARY] [BasicSalary: {$basicVal}] [BonusAllowance: {$bonusVal}] [Target: {$this->target_account}]";

                Transaction::create([
                    'invoice_code' => Transaction::generateCode(),
                    'user_id' => $user->id,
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

        $this->reset(['selectedMembers', 'selectAll']);
        $this->loadDefaultSalaries();
        $this->dispatch('notify', message: 'Penggajian kolektif berhasil diproses!');
    }

    // --- MANAJEMEN PEGAWAI CRUD ---
    public function createEmployee()
    {
        $this->reset([
            'editingEmployeeId', 'emp_name', 'emp_email', 'emp_password', 
            'emp_role', 'emp_position_title', 'emp_phone', 'emp_basic_salary', 
            'emp_bonus_allowance', 'emp_bank_name', 'emp_bank_account'
        ]);
        $this->emp_role = 'staff';
        $this->emp_is_active = true;
        $this->emp_basic_salary = 0;
        $this->emp_bonus_allowance = 0;
        $this->showEmployeeModal = true;
    }

    public function editEmployee($id)
    {
        $emp = User::findOrFail($id);
        $this->editingEmployeeId = $emp->id;
        $this->emp_name = $emp->name;
        $this->emp_email = $emp->email;
        $this->emp_password = '';
        $this->emp_role = $emp->role;
        $this->emp_position_title = $emp->position_title;
        $this->emp_phone = $emp->phone;
        $this->emp_basic_salary = $emp->basic_salary;
        $this->emp_bonus_allowance = $emp->bonus_allowance;
        $this->emp_bank_name = $emp->bank_name;
        $this->emp_bank_account = $emp->bank_account;
        $this->emp_is_active = (bool)$emp->is_active;

        $this->showEmployeeModal = true;
    }

    public function saveEmployee()
    {
        $this->validate([
            'emp_name' => 'required|string|max:255',
            'emp_email' => 'required|email|max:255|unique:users,email,' . ($this->editingEmployeeId ?? 'NULL'),
            'emp_role' => 'required|string|in:admin,staff,cashier,technician',
            'emp_position_title' => 'nullable|string|max:255',
            'emp_phone' => 'nullable|string|max:50',
            'emp_basic_salary' => 'required|numeric|min:0',
            'emp_bonus_allowance' => 'required|numeric|min:0',
            'emp_bank_name' => 'nullable|string|max:100',
            'emp_bank_account' => 'nullable|string|max:100',
        ]);

        $data = [
            'name' => $this->emp_name,
            'email' => $this->emp_email,
            'role' => $this->emp_role,
            'position_title' => $this->emp_position_title ?: ucwords(str_replace('_', ' ', $this->emp_role)),
            'phone' => $this->emp_phone,
            'basic_salary' => $this->emp_basic_salary,
            'bonus_allowance' => $this->emp_bonus_allowance,
            'bank_name' => $this->emp_bank_name,
            'bank_account' => $this->emp_bank_account,
            'is_active' => $this->emp_is_active,
        ];

        if (!empty($this->emp_password)) {
            $data['password'] = Hash::make($this->emp_password);
        } elseif (!$this->editingEmployeeId) {
            $data['password'] = Hash::make('password123'); // Password default pegawai baru
        }

        if ($this->editingEmployeeId) {
            $emp = User::findOrFail($this->editingEmployeeId);
            $emp->update($data);
            $this->dispatch('notify', message: 'Data pegawai dan gaji berhasil diperbarui.');
        } else {
            User::create($data);
            $this->dispatch('notify', message: 'Pegawai baru berhasil ditambahkan.');
        }

        $this->showEmployeeModal = false;
        $this->loadDefaultSalaries();
    }

    public function toggleEmployeeStatus($id)
    {
        $emp = User::findOrFail($id);
        $emp->is_active = !$emp->is_active;
        $emp->save();
        $this->dispatch('notify', message: 'Status pegawai berhasil diubah.');
    }

    public function render()
    {
        $periodDate = Carbon::create($this->year, $this->month, 1)->format('Y-m-d');

        // 1. Data Pegawai untuk Penggajian
        $members = User::whereIn('role', ['admin', 'staff', 'cashier', 'technician'])
            ->where('is_active', true)
            ->with(['transactions' => function($q) use ($periodDate) {
                $q->where('type', 'EXPENSE')
                  ->whereRaw("period::text LIKE ?", [$periodDate . '%'])
                  ->whereRaw("notes::text LIKE ?", ['%[Category: SALARY]%']);
            }])
            ->get()
            ->map(function($u) {
                $u->has_paid_period = $u->transactions->count() > 0;
                return $u;
            })
            ->sortBy('name');

        // 2. Data Master Pegawai
        $allEmployees = User::whereIn('role', ['admin', 'staff', 'cashier', 'technician'])
            ->where(function($q) {
                $q->where('name', 'like', '%' . $this->searchEmployee . '%')
                  ->orWhere('email', 'like', '%' . $this->searchEmployee . '%')
                  ->orWhere('position_title', 'like', '%' . $this->searchEmployee . '%');
            })
            ->orderBy('name')
            ->get();

        // 3. Riwayat Penggajian
        $payrollHistory = Transaction::with(['cashier'])
            ->where('type', 'EXPENSE')
            ->where('notes', 'like', '%[Category: SALARY]%')
            ->whereRaw("period::text LIKE ?", [$periodDate . '%'])
            ->latest()
            ->paginate(10);

        return view('livewire.accounting.bulk-payroll', [
            'members' => $members,
            'allEmployees' => $allEmployees,
            'payrollHistory' => $payrollHistory,
        ]);
    }
}
