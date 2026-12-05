<?php

namespace App\Livewire\Services;

use Livewire\Component;
use App\Models\Product;
use App\Models\User;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\CashierShift;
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
    public $lastTransaction = null;

    public $customers = [];

    public function mount()
    {
        $this->customers = Customer::where('is_active', true)->get();
    }

    /**
     * Menyimpan transaksi jasa dan mencatat jurnal otomatis (Pendapatan & Komisi)
     */
    public function save()
    {
        if (!CashierShift::getActiveShift(Auth::id())) {
            session()->flash('error', 'Transaksi Jasa Ditolak: Anda belum membuka shift kasir! Silakan buka kas shift terlebih dahulu.');
            return;
        }

        try {
        //dd('Sampai disini save', $this->service_id, $this->executor_id  );    
        $this->validate([
            'service_id' => 'required|exists:products,id',
            'executor_id' => 'required|exists:users,id',
            'payment_method' => 'required|in:CASH,QRIS',
            'customer_id' => 'nullable|exists:customers,id',
        ]);
        

       // $customerId = $this->customer_id ? $this->customer_id : null;
        
        $transaction = DB::transaction(function () {
            //dd($this->service_id);
            $service = Product::findOrFail($this->service_id);//->toSql();
            
            $customer = $this->customer_id ? Customer::find($this->customer_id) : null;
            
            //$customer = $customerId ? Customer::with('user')->find($customerId) : null;
                        
            //$customer = $this->customer_id ? Customer::with('user')->find($this->customer_id) : null;

            // 1. Tentukan target akun kas/bank (Akan dibaca oleh TransactionObserver)
            // Metode QRIS diarahkan ke Bank BCA (101.02), Tunai masuk ke Kas (101.01)
            $targetAcc = ($this->payment_method === 'QRIS') ? '101.02' : '101.01';

            
            // 2. Format Catatan dengan Tag Metadata untuk sistem akuntansi
            // [Commission:] digunakan untuk Jurnal Beban Komisi (Akun 502.01)
            // [Target:] digunakan untuk penentuan Jurnal Kas/Bank (Akun 101.xx)
            $customerName = $customer ? $customer->name : 'Umum';
            $formattedNotes = "Jasa {$service->name} Pelanggan: {$customerName}. {$this->notes}";
            $formattedNotes .= " [Commission: {$service->commission_fee}] [Target: {$targetAcc}]";
            //dd($customerName, $formattedNotes);

            //dd($customerName, $formattedNotes);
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

            return $trx;
        });

        
        $this->lastTransaction = Transaction::with(['items', 'customer', 'cashier'])->find($transaction->id);
        $safeInvoice = str_replace('/', '-', $transaction->invoice_code);
        // dd();
        // Reset form setelah penyimpanan berhasil
        $this->reset(['service_id', 'executor_id','customer_id', 'notes', 'payment_method']);
        $this->dispatch('notify', message: 'Transaksi jasa & bagi hasil staf berhasil disimpan!');
        $this->dispatch('open-print-window', url: route('print.store-receipt', ['invoice' => $safeInvoice]));
        } 
        catch (\Illuminate\Validation\ValidationException $e) {
        // Jika error karena validasi form tidak lolos
        throw $e; 
        } catch (\Exception $e) {
        // Jika error karena database atau coding (Sistem akan menangkapnya di sini)
        $this->dispatch('notify', message: 'Error: ' . $e->getMessage());
        
        // Catat detail error lengkap ke file laravel.log
        \Log::error('Titik Error Save: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        }

    }

    /*public function selectCustomer($id, $name)
    {
        $this->customer_id = $id;
        $this->selectedCustomerName = $name;
        $this->searchCustomer = '';
    }*/

    public function printReceipt($invoiceCode)
    {
        $safeInvoice = str_replace('/', '-', $invoiceCode);
        $this->dispatch('open-print-window', url: route('print.store-receipt', ['invoice' => $safeInvoice]));
    }

    public function render()
    {
        // Mengambil layanan aktif menggunakan scope dari Model Product
        $services = Product::service()->active()->get();
        
        // Daftar petugas pelaksana selain admin, kasir, dan staf
        $executors = User::where('is_active', true)
            ->whereNotIn('role', ['admin', 'cashier', 'staff', 'member'])
            ->orderBy('name')
            ->get();

        if ($executors->isEmpty()) {
            $executors = User::where('is_active', true)
                ->whereNotIn('role', ['admin', 'cashier', 'staff'])
                ->orderBy('name')
                ->get();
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
            'history' => $history
        ]);
    }
}