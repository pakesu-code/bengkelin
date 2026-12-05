<?php

namespace App\Livewire\Store;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Transfer Kas & Bank')]
class CashBankTransfer extends Component
{
    use WithPagination;

    // UI Tab State: 'form' or 'history'
    public string $activeTab = 'form';

    // Transfer Form Inputs
    public string $direction = 'CASH_TO_BANK'; // CASH_TO_BANK (Setor Tunai) or BANK_TO_CASH (Tarik Tunai)
    public string $from_account_code = '101.01';
    public string $to_account_code = '101.02';
    public $amount = null;
    public string $transaction_date = '';
    public string $notes = '';

    // History Filters
    public string $search = '';
    public string $filterDirection = 'ALL';
    public string $dateStart = '';
    public string $dateEnd = '';

    // Modal Detail Jurnal
    public bool $showDetailModal = false;
    public ?int $selectedTransactionId = null;

    protected function rules(): array
    {
        return [
            'direction'         => 'required|in:CASH_TO_BANK,BANK_TO_CASH',
            'from_account_code' => 'required|exists:accounts,code',
            'to_account_code'   => 'required|exists:accounts,code|different:from_account_code',
            'amount'            => 'required|numeric|min:1',
            'transaction_date'  => 'required|date',
            'notes'             => 'nullable|string|max:255',
        ];
    }

    protected $messages = [
        'from_account_code.required'   => 'Akun sumber transfer harus dipilih.',
        'from_account_code.exists'     => 'Akun sumber tidak valid.',
        'to_account_code.required'     => 'Akun tujuan transfer harus dipilih.',
        'to_account_code.exists'       => 'Akun tujuan tidak valid.',
        'to_account_code.different'    => 'Akun tujuan tidak boleh sama dengan akun sumber.',
        'amount.required'              => 'Nominal transfer wajib diisi.',
        'amount.numeric'               => 'Nominal harus berupa angka.',
        'amount.min'                   => 'Nominal transfer minimal Rp 1.',
        'transaction_date.required'    => 'Tanggal transaksi wajib diisi.',
        'transaction_date.date'        => 'Format tanggal transaksi tidak valid.',
    ];

    public function mount(): void
    {
        $this->transaction_date = date('Y-m-d');
        $this->syncAccountsWithDirection();
    }

    public function updatedActiveTab(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterDirection(): void
    {
        $this->resetPage();
    }

    public function updatedDateStart(): void
    {
        $this->resetPage();
    }

    public function updatedDateEnd(): void
    {
        $this->resetPage();
    }

    /**
     * Mengatur arah transfer (Setor Tunai vs Tarik Tunai)
     */
    public function setDirection(string $direction): void
    {
        $this->direction = in_array($direction, ['CASH_TO_BANK', 'BANK_TO_CASH']) ? $direction : 'CASH_TO_BANK';
        $this->syncAccountsWithDirection();
    }

    /**
     * Membalik akun sumber dan tujuan
     */
    public function switchAccounts(): void
    {
        $temp = $this->from_account_code;
        $this->from_account_code = $this->to_account_code;
        $this->to_account_code = $temp;

        // Sesuaikan direction berdasarkan akun
        if ($this->from_account_code === '101.01' && $this->to_account_code === '101.02') {
            $this->direction = 'CASH_TO_BANK';
        } elseif ($this->from_account_code === '101.02' && $this->to_account_code === '101.01') {
            $this->direction = 'BANK_TO_CASH';
        }
    }

    /**
     * Sinkronisasi akun default sesuai arah transfer
     */
    private function syncAccountsWithDirection(): void
    {
        if ($this->direction === 'CASH_TO_BANK') {
            $this->from_account_code = '101.01'; // Kas
            $this->to_account_code   = '101.02'; // Bank
        } else {
            $this->from_account_code = '101.02'; // Bank
            $this->to_account_code   = '101.01'; // Kas
        }
    }

    /**
     * Mengisi nominal cepat
     */
    public function setQuickAmount(float $value): void
    {
        $this->amount = $value;
    }

    /**
     * Mengisi seluruh saldo sumber yang tersedia
     */
    public function setAllSourceBalance(): void
    {
        $sourceBalance = $this->getAccountBalance($this->from_account_code);
        $this->amount = max(0, $sourceBalance);
    }

    /**
     * Menghitung saldo riil berjalan dari kode akun tertentu
     */
    public function getAccountBalance(string $accountCode): float
    {
        $account = Account::where('code', $accountCode)->first();
        if (!$account) {
            return 0.0;
        }

        $debit = (float) JournalEntry::where('account_id', $account->id)->where('type', 'DEBIT')->sum('amount');
        $credit = (float) JournalEntry::where('account_id', $account->id)->where('type', 'CREDIT')->sum('amount');

        return ($account->normal_balance === 'DEBIT') ? ($debit - $credit) : ($credit - $debit);
    }

    /**
     * Membuka modal detail jurnal transaksi
     */
    public function viewDetail(int $transactionId): void
    {
        $this->selectedTransactionId = $transactionId;
        $this->showDetailModal = true;
    }

    /**
     * Menutup modal detail jurnal
     */
    public function closeDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->selectedTransactionId = null;
    }

    /**
     * Hook saat modal ditutup via click outside / backdrop
     */
    public function updatedShowDetailModal($value): void
    {
        if (!$value) {
            $this->selectedTransactionId = null;
        }
    }

    /**
     * Memproses penyimpanan transaksi transfer dan memicu jurnal otomatis
     */
    public function save(): void
    {
        $this->validate();

        $sourceBalance = $this->getAccountBalance($this->from_account_code);
        $fromAccount = Account::where('code', $this->from_account_code)->first();
        $toAccount = Account::where('code', $this->to_account_code)->first();

        // Validasi kecukupan saldo sumber
        if ((float) $this->amount > $sourceBalance) {
            $this->addError(
                'amount',
                "Saldo akun sumber ({$fromAccount->name}) tidak mencukupi untuk transfer ini. Saldo tersedia: Rp " . number_format($sourceBalance, 0, ',', '.')
            );
            return;
        }

        DB::transaction(function () use ($fromAccount, $toAccount) {
            $userNote = trim($this->notes);
            $finalNotes = ($userNote ? $userNote . ' ' : '') . "[Direction: {$this->direction}] [From: {$this->from_account_code}] [To: {$this->to_account_code}]";

            Transaction::create([
                'user_id'        => Auth::id() ?? 1,
                'type'           => 'INTERNAL_TRANSFER',
                'payment_method' => $this->direction === 'CASH_TO_BANK' ? 'CASH' : 'TRANSFER',
                'status'         => 'PAID',
                'period'         => $this->transaction_date,
                'total_amount'   => $this->amount,
                'discount'       => 0,
                'final_amount'   => $this->amount,
                'notes'          => $finalNotes,
            ]);
        });

        $formattedAmount = 'Rp ' . number_format($this->amount, 0, ',', '.');
        $successMsg = "Transfer sebesar {$formattedAmount} dari {$fromAccount->name} ke {$toAccount->name} berhasil disimpan dan jurnal otomatis telah dicatat.";

        session()->flash('success', $successMsg);

        // Reset input form
        $this->reset(['amount', 'notes']);
        $this->transaction_date = date('Y-m-d');
        $this->syncAccountsWithDirection();

        // Alihkan ke tab riwayat agar user langsung melihat bukti transaksi
        $this->activeTab = 'history';
    }

    public function render()
    {
        // Daftar akun Kas & Bank (biasanya diawali kode 101)
        $accounts = Account::where('code', 'like', '101%')->orderBy('code')->get();

        // Saldo akun ringkasan
        $cashBalance = $this->getAccountBalance('101.01');
        $bankBalance = $this->getAccountBalance('101.02');
        $totalLiquidity = $cashBalance + $bankBalance;

        // Akun terpilih
        $fromAccount = $accounts->firstWhere('code', $this->from_account_code) ?? Account::where('code', $this->from_account_code)->first();
        $toAccount = $accounts->firstWhere('code', $this->to_account_code) ?? Account::where('code', $this->to_account_code)->first();
        $fromBalance = $this->getAccountBalance($this->from_account_code);
        $toBalance = $this->getAccountBalance($this->to_account_code);

        // Query Riwayat Transfer
        $historyQuery = Transaction::query()
            ->where('type', 'INTERNAL_TRANSFER')
            ->with(['journalEntries.account', 'cashier'])
            ->when($this->search, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('invoice_code', 'like', "%{$this->search}%")
                        ->orWhere('notes', 'like', "%{$this->search}%")
                        ->orWhereHas('cashier', fn($c) => $c->where('name', 'like', "%{$this->search}%"));
                });
            })
            ->when($this->filterDirection !== 'ALL', function ($q) {
                $q->where('notes', 'like', "%[Direction: {$this->filterDirection}]%");
            })
            ->when($this->dateStart, function ($q) {
                $q->whereDate('period', '>=', $this->dateStart);
            })
            ->when($this->dateEnd, function ($q) {
                $q->whereDate('period', '<=', $this->dateEnd);
            })
            ->orderBy('period', 'desc')
            ->orderBy('id', 'desc');

        $transfers = $historyQuery->paginate(10);

        // Ambil data transaksi terpilih untuk modal detail secara fresh dengan relasi
        $selectedTransaction = $this->selectedTransactionId
            ? Transaction::with(['journalEntries.account', 'cashier'])->find($this->selectedTransactionId)
            : null;

        return view('livewire.store.cash-bank-transfer', [
            'activeTab'           => $this->activeTab,
            'direction'           => $this->direction,
            'from_account_code'   => $this->from_account_code,
            'to_account_code'     => $this->to_account_code,
            'amount'              => $this->amount,
            'transaction_date'    => $this->transaction_date,
            'notes'               => $this->notes,
            'search'              => $this->search,
            'filterDirection'     => $this->filterDirection,
            'dateStart'           => $this->dateStart,
            'dateEnd'             => $this->dateEnd,
            'showDetailModal'     => $this->showDetailModal,
            'selectedTransaction' => $selectedTransaction,
            'accounts'            => $accounts,
            'cashBalance'         => $cashBalance,
            'bankBalance'         => $bankBalance,
            'totalLiquidity'      => $totalLiquidity,
            'fromAccount'         => $fromAccount,
            'toAccount'           => $toAccount,
            'fromBalance'         => $fromBalance,
            'toBalance'           => $toBalance,
            'transfers'           => $transfers,
        ]);
    }
}