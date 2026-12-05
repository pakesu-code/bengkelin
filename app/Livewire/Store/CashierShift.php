<?php

namespace App\Livewire\Store;

use App\Models\CashierShift as CashierShiftModel;
use App\Models\CashierShiftAdjustment;
use App\Models\Transaction;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;

#[Title('Rekonsiliasi & Kas Shift Kasir')]
class CashierShift extends Component
{
    use WithPagination;

    // Active Shift
    public $activeShift = null;

    // Buka Kas Pagi / Shift Form
    public $shift_name = 'Shift Pagi';
    public $opening_cash = 0;
    public $opening_notes = '';

    // Modal Kas Adjustment (Tambah / Kurang Kas Operasional)
    public $showAdjustmentModal = false;
    public $adj_type = 'ADD'; // ADD or SUBTRACT
    public $adj_payment_method = 'CASH'; // CASH or NON_CASH
    public $adj_amount = 0;
    public $adj_notes = '';

    // Money Counter Denominations (Rekonsiliasi Fisik)
    public $denom_100k = 0;
    public $denom_50k = 0;
    public $denom_20k = 0;
    public $denom_10k = 0;
    public $denom_5k = 0;
    public $denom_2k = 0;
    public $denom_1k = 0;
    public $denom_coin = 0;
    public $physical_non_cash = 0;
    public $closing_notes = '';
    public $showCloseModal = false;

    // Calculated Totals
    public $system_cash_sales = 0;
    public $system_non_cash_sales = 0;
    public $cash_bank_deposits = 0; // Setor Tunai ke Bank (INTERNAL_TRANSFER)
    public $cash_expenses = 0;      // Pengeluaran Operasional Tunai (EXPENSE - CASH)
    public $non_cash_expenses = 0;  // Pengeluaran Operasional Non-Tunai
    public $cash_additions = 0;
    public $cash_subtractions = 0;
    public $system_expected_cash = 0;

    public function mount()
    {
        $this->loadActiveShift();
    }

    public function loadActiveShift()
    {
        $this->activeShift = CashierShiftModel::getActiveShift(Auth::id());
        if ($this->activeShift) {
            $this->calculateLiveTotals();
        } else {
            // Otomatis terisi dari sisa kas fisik shift sebelumnya yang telah ditutup
            $lastShift = CashierShiftModel::where('status', 'CLOSED')
                ->latest('closed_at')
                ->first();

            if ($lastShift) {
                $this->opening_cash = (float) ($lastShift->physical_cash > 0 ? $lastShift->physical_cash : $lastShift->system_expected_cash);
            }
        }
    }

    public function calculateLiveTotals()
    {
        if (!$this->activeShift) {
            return;
        }

        $userId = $this->activeShift->user_id ?? Auth::id();
        $openedAt = $this->activeShift->opened_at;
        $closedAt = $this->activeShift->closed_at ?? now();

        // 1. Penjualan Tunai Kasir Aktif (STORE_SALE, SERVICE_FEE, POS, OPERATIONAL_INCOME)
        $this->system_cash_sales = Transaction::where('user_id', $userId)
            ->where('created_at', '>=', $openedAt)
            ->where('created_at', '<=', $closedAt)
            ->where('payment_method', 'CASH')
            ->whereIn('type', ['STORE_SALE', 'SERVICE_FEE', 'POS', 'OPERATIONAL_INCOME'])
            ->whereNotIn('status', ['CANCELLED', 'PENDING'])
            ->sum('final_amount');

        // 2. Penjualan Non-Tunai Kasir Aktif (TRANSFER, QRIS, etc.)
        $this->system_non_cash_sales = Transaction::where('user_id', $userId)
            ->where('created_at', '>=', $openedAt)
            ->where('created_at', '<=', $closedAt)
            ->whereIn('payment_method', ['TRANSFER', 'QRIS', 'POTONG_GAJI', 'NON_CASH', 'DEBIT', 'CREDIT'])
            ->whereIn('type', ['STORE_SALE', 'SERVICE_FEE', 'POS', 'OPERATIONAL_INCOME'])
            ->whereNotIn('status', ['CANCELLED', 'PENDING'])
            ->sum('final_amount');

        // 3. Setor Tunai ke Bank oleh Kasir Aktif (INTERNAL_TRANSFER: CASH_TO_BANK)
        $this->cash_bank_deposits = Transaction::where('user_id', $userId)
            ->where('created_at', '>=', $openedAt)
            ->where('created_at', '<=', $closedAt)
            ->where('type', 'INTERNAL_TRANSFER')
            ->where('notes', 'like', '%CASH_TO_BANK%')
            ->whereNotIn('status', ['CANCELLED', 'PENDING'])
            ->sum('final_amount');

        // 4. Pengeluaran / Biaya Operasional Tunai oleh Kasir Aktif (EXPENSE - CASH)
        $this->cash_expenses = Transaction::where('user_id', $userId)
            ->where('created_at', '>=', $openedAt)
            ->where('created_at', '<=', $closedAt)
            ->where('type', 'EXPENSE')
            ->where('payment_method', 'CASH')
            ->whereNotIn('status', ['CANCELLED', 'PENDING'])
            ->sum('final_amount');

        // 5. Pengeluaran / Biaya Operasional Non-Tunai oleh Kasir Aktif (EXPENSE - QRIS/TRANSFER)
        $this->non_cash_expenses = Transaction::where('user_id', $userId)
            ->where('created_at', '>=', $openedAt)
            ->where('created_at', '<=', $closedAt)
            ->where('type', 'EXPENSE')
            ->whereIn('payment_method', ['TRANSFER', 'QRIS', 'NON_CASH'])
            ->whereNotIn('status', ['CANCELLED', 'PENDING'])
            ->sum('final_amount');

        // 6. Penyesuaian Kas Kasir Aktif (Shift Adjustments)
        $this->cash_additions = CashierShiftAdjustment::where('cashier_shift_id', $this->activeShift->id)
            ->where('type', 'ADD')
            ->where('payment_method', 'CASH')
            ->sum('amount');

        $this->cash_subtractions = CashierShiftAdjustment::where('cashier_shift_id', $this->activeShift->id)
            ->where('type', 'SUBTRACT')
            ->where('payment_method', 'CASH')
            ->sum('amount');

        // Saldo Target Kas Laci Sistem
        // Formula: Modal Awal + Penjualan Tunai + Tambah Kas - (Setor Tunai Bank + Pengeluaran Tunai + Kurang Kas)
        $this->system_expected_cash = (float)$this->activeShift->opening_cash 
            + (float)$this->system_cash_sales 
            + (float)$this->cash_additions 
            - (float)$this->cash_bank_deposits 
            - (float)$this->cash_expenses 
            - (float)$this->cash_subtractions;
    }

    public function getPhysicalCashProperty()
    {
        return ((int)$this->denom_100k * 100000) +
            ((int)$this->denom_50k * 50000) +
            ((int)$this->denom_20k * 20000) +
            ((int)$this->denom_10k * 10000) +
            ((int)$this->denom_5k * 5000) +
            ((int)$this->denom_2k * 2000) +
            ((int)$this->denom_1k * 1000) +
            (int)$this->denom_coin;
    }

    public function getCashDifferenceProperty()
    {
        return $this->physicalCash - $this->system_expected_cash;
    }

    public function getReconciliationStatusProperty()
    {
        $diff = $this->cashDifference;
        if ($diff == 0) {
            return 'MATCH';
        } elseif ($diff > 0) {
            return 'SURPLUS';
        } else {
            return 'SHORTAGE';
        }
    }

    public function openShift()
    {
        $this->validate([
            'shift_name' => 'required|string|max:50',
            'opening_cash' => 'required|numeric|min:0',
            'opening_notes' => 'nullable|string|max:255',
        ]);

        if (CashierShiftModel::getActiveShift(Auth::id())) {
            session()->flash('error', 'Anda masih memiliki shift kasir yang aktif!');
            return;
        }

        CashierShiftModel::create([
            'user_id' => Auth::id(),
            'shift_name' => $this->shift_name,
            'opened_at' => now(),
            'status' => 'OPEN',
            'opening_cash' => $this->opening_cash,
            'opening_notes' => $this->opening_notes,
            'system_cash_sales' => 0,
            'system_non_cash_sales' => 0,
            'cash_additions' => 0,
            'cash_subtractions' => 0,
            'system_expected_cash' => $this->opening_cash,
        ]);

        session()->flash('message', 'Kas shift kasir berhasil dibuka!');
        $this->loadActiveShift();
    }

    public function openAdjustmentModal()
    {
        $this->reset(['adj_type', 'adj_payment_method', 'adj_amount', 'adj_notes']);
        $this->adj_type = 'ADD';
        $this->adj_payment_method = 'CASH';
        $this->showAdjustmentModal = true;
    }

    public function saveAdjustment()
    {
        $this->validate([
            'adj_type' => 'required|in:ADD,SUBTRACT',
            'adj_payment_method' => 'required|in:CASH,NON_CASH',
            'adj_amount' => 'required|numeric|min:1',
            'adj_notes' => 'required|string|max:255',
        ]);

        if (!$this->activeShift) {
            session()->flash('error', 'Shift tidak ditemukan!');
            return;
        }

        CashierShiftAdjustment::create([
            'cashier_shift_id' => $this->activeShift->id,
            'user_id' => Auth::id(),
            'type' => $this->adj_type,
            'payment_method' => $this->adj_payment_method,
            'amount' => $this->adj_amount,
            'notes' => $this->adj_notes,
        ]);

        // Update shift additions/subtractions summary
        if ($this->adj_payment_method === 'CASH') {
            if ($this->adj_type === 'ADD') {
                $this->activeShift->increment('cash_additions', $this->adj_amount);
            } else {
                $this->activeShift->increment('cash_subtractions', $this->adj_amount);
            }
        }

        $this->showAdjustmentModal = false;
        session()->flash('message', 'Penyesuaian kasir berhasil dicatat!');
        $this->loadActiveShift();
    }

    public function openCloseModal()
    {
        $this->calculateLiveTotals();
        $this->showCloseModal = true;
    }

    public function closeShift()
    {
        if (!$this->activeShift) {
            session()->flash('error', 'Shift tidak aktif!');
            return;
        }

        $this->calculateLiveTotals();

        $denominations = [
            '100k' => (int)$this->denom_100k,
            '50k' => (int)$this->denom_50k,
            '20k' => (int)$this->denom_20k,
            '10k' => (int)$this->denom_10k,
            '5k' => (int)$this->denom_5k,
            '2k' => (int)$this->denom_2k,
            '1k' => (int)$this->denom_1k,
            'coin' => (int)$this->denom_coin,
        ];

        $physicalCash = $this->physicalCash;
        $diff = $this->cashDifference;
        $status = $this->reconciliationStatus;

        $this->activeShift->update([
            'closed_at' => now(),
            'status' => 'CLOSED',
            'system_cash_sales' => $this->system_cash_sales,
            'system_non_cash_sales' => $this->system_non_cash_sales,
            'cash_additions' => $this->cash_additions,
            'cash_subtractions' => $this->cash_subtractions,
            'system_expected_cash' => $this->system_expected_cash,
            'physical_cash' => $physicalCash,
            'physical_non_cash' => $this->physical_non_cash ?: $this->system_non_cash_sales,
            'cash_difference' => $diff,
            'reconciliation_status' => $status,
            'denominations' => $denominations,
            'closing_notes' => $this->closing_notes,
        ]);

        $this->showCloseModal = false;
        session()->flash('message', 'Kas shift kasir telah ditutup & direkonsiliasi!');
        $this->reset(['denom_100k', 'denom_50k', 'denom_20k', 'denom_10k', 'denom_5k', 'denom_2k', 'denom_1k', 'denom_coin', 'physical_non_cash', 'closing_notes']);
        $this->loadActiveShift();
    }

    public function render()
    {
        $this->loadActiveShift();

        $activeShiftTransactions = collect();
        if ($this->activeShift) {
            $userId = $this->activeShift->user_id ?? Auth::id();
            $openedAt = $this->activeShift->opened_at;
            $closedAt = $this->activeShift->closed_at ?? now();

            $activeShiftTransactions = Transaction::with(['customer', 'cashier', 'items'])
                ->where('user_id', $userId)
                ->where('created_at', '>=', $openedAt)
                ->where('created_at', '<=', $closedAt)
                ->whereNotIn('status', ['CANCELLED', 'PENDING'])
                ->latest()
                ->get();
        }

        $shiftsHistory = CashierShiftModel::with(['cashier', 'adjustments'])
            ->latest('opened_at')
            ->paginate(10);

        return view('livewire.store.cashier-shift', [
            'activeShiftTransactions' => $activeShiftTransactions,
            'shiftsHistory' => $shiftsHistory,
        ]);
    }
}
