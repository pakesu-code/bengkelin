<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\ServiceOrder;
use App\Models\Customer;
use App\Models\Account;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;

#[Title('Dashboard Bengkel')]
class Dashboard extends Component
{
    public function render()
    {
        $cashBalance = \Illuminate\Support\Facades\Cache::remember('dashboard_cash_balance', 300, function () {
            return DB::table('journal_entries')
                ->join('accounts', 'journal_entries.account_id', '=', 'accounts.id')
                ->where('accounts.code', 'like', '101.%')
                ->selectRaw("SUM(CASE 
                    WHEN journal_entries.type = accounts.normal_balance THEN amount 
                    ELSE -amount 
                END) as balance")
                ->value('balance') ?? 0;
        });

        $todayRevenue = \Illuminate\Support\Facades\Cache::remember('dashboard_today_revenue_' . today()->format('Y-m-d'), 300, function () {
            return Transaction::whereDate('created_at', today())
                ->whereIn('type', ['STORE_SALE', 'SERVICE_FEE'])
                ->sum('final_amount');
        });

        $pendingServiceOrders = \Illuminate\Support\Facades\Cache::remember('dashboard_pending_so', 300, function () {
            return ServiceOrder::whereIn('status', ['PENDING', 'IN_PROGRESS', 'WAITING_PARTS'])->count();
        });

        $todayServiceOrders = \Illuminate\Support\Facades\Cache::remember('dashboard_today_so', 300, function () {
            return ServiceOrder::whereDate('created_at', today())->count();
        });

        $lowStockCount = \Illuminate\Support\Facades\Cache::remember('dashboard_low_stock_count', 300, function () {
            return Product::whereColumn('stock_current', '<=', 'stock_min_alert')
                ->where('type', 'GOODS')
                ->where('is_active', true)
                ->count();
        });

        $totalCustomers = \Illuminate\Support\Facades\Cache::remember('dashboard_total_customers', 300, function () {
            return Customer::count();
        });

        $recentOrders = \Illuminate\Support\Facades\Cache::remember('dashboard_recent_orders', 60, function () {
            return ServiceOrder::with(['customer', 'vehicle'])
                ->latest()
                ->take(5)
                ->get();
        });

        $recentTransactions = \Illuminate\Support\Facades\Cache::remember('dashboard_recent_transactions', 60, function () {
            return Transaction::with('customer')
                ->latest()
                ->take(5)
                ->get();
        });

        // Store specific metrics
        $monthlyGrossProfit = \Illuminate\Support\Facades\Cache::remember('dashboard_monthly_profit_' . date('Y-m'), 300, function () {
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

        $inventoryValue = \Illuminate\Support\Facades\Cache::remember('dashboard_inventory_value', 300, function () {
            return Product::goods()
                ->select(DB::raw('SUM(stock_current * price_capital) as total_value'))
                ->value('total_value') ?? 0;
        });

        $topProducts = \Illuminate\Support\Facades\Cache::remember('dashboard_top_products', 300, function () {
            return TransactionItem::whereHas('transaction', fn($q) => $q->where('type', 'STORE_SALE'))
                ->select('item_name', DB::raw('SUM(quantity) as total_qty'))
                ->groupBy('item_name')
                ->orderBy('total_qty', 'desc')
                ->take(5)
                ->get();
        });

        return view('livewire.dashboard', [
            'cashBalance' => $cashBalance,
            'todayRevenue' => $todayRevenue,
            'pendingServiceOrders' => $pendingServiceOrders,
            'todayServiceOrders' => $todayServiceOrders,
            'lowStockCount' => $lowStockCount,
            'totalCustomers' => $totalCustomers,
            'recentOrders' => $recentOrders,
            'recentTransactions' => $recentTransactions,
            'monthlyGrossProfit' => $monthlyGrossProfit,
            'inventoryValue' => $inventoryValue,
            'topProducts' => $topProducts,
        ]);
    }
}
