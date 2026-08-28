<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class PrintController extends Controller
{
    /**
     * Menampilkan halaman cetak struk POS Toko.
     * Menggunakan invoice_code agar lebih aman dan mudah dibaca.
     */
    public function storeReceipt($invoice)
    {
        // Ubah format slug kembali ke format invoice asli
        $invoiceCode = str_replace('-', '/', $invoice);
        
        $transaction = Transaction::with(['items', 'customer', 'cashier'])
            ->where('invoice_code', $invoiceCode)
            ->firstOrFail();

        return view('print.store-receipt', [
            'transaction' => $transaction
        ]);
    }
}