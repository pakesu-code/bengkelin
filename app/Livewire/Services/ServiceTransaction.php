<?php

namespace App\Livewire\Services;

use Livewire\Component;
use App\Models\Product;
use App\Models\User;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;

#[Title('Transaksi Jasa')]
class ServiceTransaction extends Component
{
    // Properti untuk Input Form
    public $service_id;
    public $executor_id;
    public $customer_id;
    public $searchCustomer = '';
    public $selectedCustomerName = '';
    public $payment_method = 'CASH'; 
    public $notes = '';

    /**
     * Menyimpan transaksi jasa dan mencatat jurnal otomatis (Pendapatan & Komisi)
     */
    public function save()
    {
        try {
            $this->validate([
            'service_id' => 'required|exists:products,id',
            'executor_id' => 'required|exists:users,id',
            'payment_method' => 'required|in:CASH,QRIS,DEBT',
            // Jika memilih metode Kasbon (DEBT), maka customer_id wajib diisi
            'customer_id' => $this->payment_method === 'DEBT' ? 'required|exists:customers,id' : 'nullable|exists:customers,id',
        ], [
            'customer_id.required' => 'Pilih Pelanggan terlebih dahulu jika menggunakan metode Kasbon.'
        ]);

        DB::transaction(function () {
            $service = Product::find($this->service_id);
            $customer = $this->customer_id ? Customer::with('user')->find($this->customer_id) : null;

            // 1. Tentukan target akun kas/bank (Akan dibaca oleh TransactionObserver)
            // Metode QRIS diarahkan ke Bank BCA (101.02), Tunai masuk ke Kas (101.01)
            $targetAcc = ($this->payment_method === 'QRIS') ? '101.02' : '101.01';

            // 2. Format Catatan dengan Tag Metadata untuk sistem akuntansi
            // [Commission:] digunakan untuk Jurnal Beban Komisi (Akun 502.01)
            // [Target:] digunakan untuk penentuan Jurnal Kas/Bank (Akun 101.xx)
            $customerName = $customer ? $customer->user->name : 'Umum';
            $formattedNotes = "Jasa {$service->name} Pelanggan: {$customerName}. {$this->notes}";
            $formattedNotes .= " [Commission: {$service->commission_fee}] [Target: {$targetAcc}]";

            // 3. Simpan Header Transaksi (Unified Ledger)
            $trx = Transaction::create([
                'customer_id' => $this->customer_id,
                'user_id' => Auth::id(), 
                'type' => 'SERVICE_FEE',
                'payment_method' => $this->payment_method,
                'status' => 'PAID',
                'total_amount' => $service->price_selling,
                'final_amount' => $service->price_selling,
                'notes' => $formattedNotes,
            ]);

            // 4. Simpan Detail Item (Snapshot data komisi saat ini)
            TransactionItem::create([
                'transaction_id' => $trx->id,
                'product_id' => $service->id,
                'executor_id' => $this->executor_id, 
                'item_name' => $service->name,
                'quantity' => 1,
                'price' => $service->price_selling,
                'commission_amount' => $service->commission_fee,
                'subtotal' => $service->price_selling,
            ]);
        });

        // Reset form setelah penyimpanan berhasil
        $this->reset(['service_id', 'customer_id', 'searchCustomer', 'selectedCustomerName', 'notes', 'payment_method']);
        $this->dispatch('notify', message: 'Transaksi jasa & bagi hasil staf berhasil disimpan!');
        } catch (\Illuminate\Validation\ValidationException $e) {
        // Jika error karena validasi form tidak lolos
        throw $e; 
        } catch (\Exception $e) {
        // Jika error karena database atau coding (Sistem akan menangkapnya di sini)
        $this->dispatch('notify', message: 'Error: ' . $e->getMessage());
        
        // Catat detail error lengkap ke file laravel.log
        \Log::error('Titik Error Save: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        }

    }

    public function selectCustomer($id, $name)
    {
        $this->customer_id = $id;
        $this->selectedCustomerName = $name;
        $this->searchCustomer = '';
    }

    public function render()
    {
        // Mengambil layanan aktif menggunakan scope dari Model Product
        $services = Product::service()->active()->get();
        
        // Daftar staf pelaksana yang aktif
        $executors = User::where('is_active', true)->orderBy('name')->get();
        
        // Daftar pelanggan untuk pilihan pelanggan (Autocomplete)
        $customers = collect();
        if (strlen($this->searchCustomer) > 0) {
            $customers = Customer::with('user:id,name')
                ->whereHas('user', function($q) {
                    $q->where('name', 'like', '%' . $this->searchCustomer . '%');
                })
                ->orWhere('nip_nik', 'like', '%' . $this->searchCustomer . '%')
                ->take(10)
                ->get()
                ->sortBy('user.name');
        }

        // Riwayat transaksi jasa khusus hari ini
        $history = Transaction::with(['items.executor', 'items.product', 'customer'])
            ->where('type', 'SERVICE_FEE')
            ->whereDate('created_at', today())
            ->latest()
            ->get();

        return view('livewire.services.service-transaction', [
            'services' => $services,
            'executors' => $executors,
            'customers' => $customers,
            'history' => $history
        ]);
    }
}