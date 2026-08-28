<?php

namespace App\Livewire\Store;

use Livewire\Component;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Carbon\Carbon;

#[Title('Dashboard Toko')]
class StoreDashboard extends Component
{
    public function render()
    {
        // 1. Metrik Penjualan (Bulan Ini)
        $monthlySales = \Illuminate\Support\Facades\Cache::remember('store_dashboard_monthly_sales_' . date('Y-m'), 300, function () {
            return Transaction::where('type', 'STORE_SALE')
                ->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'))
                ->sum('final_amount');
        });

        $todaySales = \Illuminate\Support\Facades\Cache::remember('store_dashboard_today_sales_' . date('Y-m-d'), 300, function () {
            return Transaction::where('type', 'STORE_SALE')
                ->whereDate('created_at', today())
                ->sum('final_amount');
        });

        // 2. Estimasi Laba Kotor (Join dengan tabel products untuk mengambil price_capital)
        $monthlyGrossProfit = \Illuminate\Support\Facades\Cache::remember('store_dashboard_monthly_profit_' . date('Y-m'), 300, function () {
            return TransactionItem::query()
                ->join('products', 'transaction_items.product_id', '=', 'products.id')
                ->whereHas('transaction', function($q) {
                    $q->where('type', 'STORE_SALE')
                      ->whereMonth('transactions.created_at', date('m'))
                      ->whereYear('transactions.created_at', date('Y'));
                })
                ->select(DB::raw('SUM(transaction_items.subtotal - (transaction_items.quantity * products.price_capital)) as profit'))
                ->value('profit') ?? 0;
        });

        // 3. Nilai Inventaris Saat Ini
        $inventoryValue = \Illuminate\Support\Facades\Cache::remember('store_dashboard_inventory_value', 300, function () {
            return Product::goods()
                ->select(DB::raw('SUM(stock_current * price_capital) as total_value'))
                ->value('total_value') ?? 0;
        });

        // 4. Produk Terlaris (Top 5)
        $topProducts = \Illuminate\Support\Facades\Cache::remember('store_dashboard_top_products', 300, function () {
            return TransactionItem::whereHas('transaction', fn($q) => $q->where('type', 'STORE_SALE'))
                ->select('item_name', DB::raw('SUM(quantity) as total_qty'))
                ->groupBy('item_name')
                ->orderBy('total_qty', 'desc')
                ->take(5)
                ->get();
        });

        // 5. Alert Stok Kritis
        $lowStockAlerts = \Illuminate\Support\Facades\Cache::remember('store_dashboard_low_stock', 300, function () {
            return Product::goods()
                ->active()
                ->whereColumn('stock_current', '<=', 'stock_min_alert')
                ->orderBy('stock_current', 'asc')
                ->take(5)
                ->get();
        });

        // 6. Top 5 Pembeli (Bulan Ini) - DATA BARU
        $topBuyers = \Illuminate\Support\Facades\Cache::remember('store_dashboard_top_buyers_' . date('Y-m'), 300, function () {
            return Transaction::where('type', 'STORE_SALE')
                ->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'))
                ->whereNotNull('customer_id')
                ->with('customer')
                ->select('customer_id', DB::raw('SUM(final_amount) as total_spent'))
                ->groupBy('customer_id')
                ->orderBy('total_spent', 'desc')
                ->take(5)
                ->get();
        });

        // 7. Logika Tren Penjualan 30 Hari Terakhir (di-cache 5 menit)
        $rawSales = \Illuminate\Support\Facades\Cache::remember('store_dashboard_sales_trend_' . date('Y-m-d-H'), 300, function () {
            return Transaction::where('type', 'STORE_SALE')
                ->where('created_at', '>=', now()->subDays(30))
                ->select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('SUM(final_amount) as total')
                )
                ->groupBy('date')
                ->pluck('total', 'date')
                ->toArray();
        });

        // Mengisi gap tanggal yang kosong
        $salesTrend = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $salesTrend[] = (object) [
                'date' => $date,
                'total' => $rawSales[$date] ?? 0
            ];
        }

        return view('livewire.store.store-dashboard', [
            'monthlySales' => $monthlySales,
            'todaySales' => $todaySales,
            'monthlyGrossProfit' => $monthlyGrossProfit,
            'inventoryValue' => $inventoryValue,
            'topProducts' => $topProducts,
            'lowStockAlerts' => $lowStockAlerts,
            'topBuyers' => $topBuyers,
            'salesTrend' => collect($salesTrend),
        ]);
    }
}