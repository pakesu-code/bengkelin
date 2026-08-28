<?php

namespace App\Notifications;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
{
    use Queueable;

    public $transaction;

    /**
     * Create a new notification instance.
     */
    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        // Kita simpan ke database agar muncul di UI
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     * Data ini akan disimpan di kolom 'data' tabel notifications
     */
    public function toArray(object $notifiable): array
    {
        // Cek tipe transaksi untuk menentukan tujuan link dan judul
        $isCanteen = $this->transaction->type === 'CANTEEN_SALE';

        return [
            'title' => 'Pesanan Toko Baru',
            'message' => 'Pesanan ' . $this->transaction->invoice_code . ' dari ' . ($this->transaction->customer->name ?? 'Pelanggan') . ' senilai Rp ' . number_format($this->transaction->final_amount, 0, ',', '.'),
            'link' => route('store.dashboard'),
            'transaction_id' => $this->transaction->id,
            'type' => $isCanteen ? 'CANTEEN_ORDER' : 'STORE_ORDER'
        ];
    }
}