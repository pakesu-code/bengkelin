<?php

namespace App\Observers;

use App\Models\TransactionItem;
use App\Models\Account;
use App\Models\JournalEntry;

class TransactionItemObserver
{
    /**
     * Handle the TransactionItem "created" event.
     * Mengatur pencatatan HPP dan pemisahan antara Persediaan vs Utang Konsinyasi.
     */
    public function created($item): void
    {
        if (! $item instanceof TransactionItem) return;

        $item->load(['transaction', 'product']);
        $transaction = $item->transaction;

        // PENTING: Jika transaksi masih PENDING, jangan jurnal HPP sekarang.
        // Nanti akan dijurnal oleh TransactionObserver::updated saat status jadi PAID.
        if ($transaction && $transaction->status === 'PENDING') {
            return;
        }
        
        // Pastikan objek adalah instance dari TransactionItem
        if (! $item instanceof TransactionItem) {
            return; 
        }

        // 1. Muat data Transaction & Product
        $item->load(['transaction', 'product']);
        $transaction = $item->transaction;

        // Cek apakah ini transaksi penjualan (Toko atau Kantin)
        if ($transaction && in_array($transaction->type, ['STORE_SALE', 'CANTEEN_SALE'])) {
            
            // LOGIKA HPP:
            // Ambil price_capital dari Master Produk (Snapshot saat transaksi)
            $buyPrice = $item->product ? $item->product->price_capital : 0;
            $hppValue = $buyPrice * $item->quantity;

            if ($hppValue > 0) {
                // A. Tentukan Akun HPP (Debit)
                // 501.01 untuk Toko, 501.02 untuk Kantin
                $hppAccCode = $transaction->type === 'STORE_SALE' ? '501.01' : '501.02';
                
                // B. Tentukan Akun Kredit (Persediaan vs Utang Konsinyasi)
                // Jika produk adalah konsinyasi, masuk ke Utang (202.01). Jika milik sendiri, potong stok (103.01).
                $isConsignment = ($item->product && $item->product->ownership_type === 'consignment');
                $creditAccCode = $isConsignment ? '202.01' : '103.01';

                // 1. Jurnal Debit: Beban HPP (Mengakui biaya modal barang)
                $this->createEntry(
                    $transaction, 
                    $hppAccCode, 
                    'DEBIT', 
                    $hppValue, 
                    "HPP: " . ($item->product->name ?? 'Item') . " (" . ($isConsignment ? 'Konsinyasi' : 'Owned') . ")"
                );

                // 2. Jurnal Kredit: Penyeimbang (Utang ke Supplier atau Pengurangan Aset Stok)
                $description = $isConsignment 
                    ? "Utang Konsin: " . ($item->product->name ?? 'Item')
                    : "Stok Keluar: " . ($item->product->name ?? 'Item');

                $this->createEntry($transaction, $creditAccCode, 'CREDIT', $hppValue, $description);
            }
        }
    }

    /**
     * Helper untuk membuat baris jurnal di tabel journal_entries.
     */
    private function createEntry($trx, $accCode, $type, $amount, $desc)
    {
        $acc = Account::where('code', $accCode)->first();
        
        if ($acc && $amount > 0) {
            JournalEntry::create([
                'transaction_id' => $trx->id,
                'account_id'    => $acc->id,
                'type'          => $type,
                'amount'        => $amount,
                'entry_date'    => $trx->created_at->format('Y-m-d'),
                'description'   => $desc
            ]);
        }
    }
}