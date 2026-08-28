<?php

namespace App\Observers;

use App\Models\TransactionItem;

class TransactionItemObserver
{
    /**
     * Handle the TransactionItem "created" event.
     * Digunakan untuk menjurnal HPP pada transaksi yang sudah lunas (PAID).
     */
    public function created(TransactionItem $item): void
    {
        $item->load(['transaction', 'product']);
        $transaction = $item->transaction;

        // JIKA Transaksi sudah PAID (seperti POS Toko), maka jurnal HPP sekarang.
        // JIKA PENDING (Online Order), biarkan TransactionObserver yang handle saat di-approve.
        if ($transaction && $transaction->status === 'PAID' && $transaction->type === 'STORE_SALE') {
            
            // Panggil helper HPP dari TransactionObserver
            // Kita inisialisasi class observer-nya
            $observer = new TransactionObserver();
            $observer->processHppEntry($transaction, $item);
        }
    }
}