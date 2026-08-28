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

    /**
     * Menampilkan halaman cetak laporan penjualan.
     */
    public function salesReport(Request $request)
    {
        $search = $request->query('search');
        $filterType = $request->query('filterType');
        $dateStart = $request->query('dateStart');
        $dateEnd = $request->query('dateEnd');

        $transactions = Transaction::with(['customer', 'cashier'])
            ->when($search, function($q) use ($search) {
                $q->where('invoice_code', 'like', '%'.$search.'%')
                  ->orWhereHas('customer', fn($sq) => $sq->where('name', 'like', '%'.$search.'%'));
            })
            ->when($filterType, fn($q) => $q->where('type', $filterType))
            ->when($dateStart, fn($q) => $q->whereDate('created_at', '>=', $dateStart))
            ->when($dateEnd, fn($q) => $q->whereDate('created_at', '<=', $dateEnd))
            ->latest()
            ->get();

        return view('print.sales-report', [
            'transactions' => $transactions,
            'dateStart' => $dateStart,
            'dateEnd' => $dateEnd,
            'filterType' => $filterType
        ]);
    }
}