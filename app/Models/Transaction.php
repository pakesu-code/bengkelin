<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_code',
        'customer_id',
        'user_id',
        'type',
        'period',
        'payment_method',
        'status',
        'total_amount',
        'discount',
        'final_amount',
        'notes'
    ];

    protected $casts = [
        'period' => 'date',
        'total_amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'final_amount' => 'decimal:2',
    ];

    /**
     * JANTUNG OTOMATISASI:
     * Metode ini akan terpanggil otomatis oleh Laravel saat proses simpan (creating).
     * Ini akan memastikan invoice_code dan user_id terisi meski tidak didefinisikan di controller/livewire.
     */
    protected static function booted()
    {
        static::creating(function ($transaction) {
            // 1. Auto Generate Invoice Code jika kosong
            if (empty($transaction->invoice_code)) {
                $transaction->invoice_code = self::generateCode();
            }

            // 2. Auto Set Kasir (User ID) dari user yang sedang login
            if (empty($transaction->user_id) && Auth::check()) {
                $transaction->user_id = Auth::id();
            }

            // 3. AUTO-MAPPING AKUN KAS/BANK (Berdasarkan Metode Pembayaran)
            // Logic ini membantu TransactionObserver menentukan akun Debet/Kredit Kas
            if (!str_contains($transaction->notes ?? '', '[Target:')) {
                $targetAccount = match ($transaction->payment_method) {
                    'CASH'          => '101.01', // Kas Koperasi
                    'TRANSFER', 
                    'QRIS', 
                    'POTONG_GAJI'   => '101.02', // Bank BCA
                    'DEBT'          => '102.02', // Piutang Lain-lain (Kasbon)
                    default         => '101.01',
                };

                // Tambahkan tag ke notes agar dibaca oleh Observer
                $transaction->notes = trim(($transaction->notes ?? '') . " [Target: {$targetAccount}]");
            }
        });
    }

    // Relasi
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Alias PRD legacy: member = customer (bengkel onderdil pakai customer/pelanggan)
    public function member()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function cashier()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function journalEntries()
    {
        return $this->hasMany(JournalEntry::class);
    }

    // Generator Kode Invoice Otomatis
    public static function generateCode()
    {
        // Format: TRX/YYYYMMDD/XXXX (TRX/20231201/0001)
        $prefix = 'TRX/' . date('Ymd') . '/';
        $lastTrx = self::where('invoice_code', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        if (!$lastTrx) {
            return $prefix . '0001';
        }

        $lastNumber = (int) substr($lastTrx->invoice_code, -4);
        return $prefix . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
    }
}
