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
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Title;

#[Title('Dashboard Bengkel')]
class Dashboard extends Component
{
    // Data yang hanya diambil sekali di mount, bukan setiap re-render
    public $cashBalance         = 0;
    public $todayRevenue        = 0;
    public $pendingServiceOrders = 0;
    public $todayServiceOrders  = 0;
    public $lowStockCount       = 0;
    public $totalCustomers      = 0;
    public $monthlyGrossProfit  = 0;
    public $inventoryValue      = 0;

    // Data yang membutuhkan koleksi (tidak bisa jadi public property biasa di Livewire v3)
    protected $recentOrders;
    protected $recentTransactions;
    protected $topProducts;

    public function mount()
    {
        $this->loadMetrics();
    }

    protected function loadMetrics(): void
    {
        $today = today()->format('Y-m-d');
        $month = date('Y-m');

        // Semua counter (angka) di-cache 10 menit
        $this->cashBalance = Cache::remember('dashboard_cash_balance', 600, function () {
            return DB::table('journal_entries')
                ->join('accounts', 'journal_entries.account_id', '=', 'accounts.id')
                ->where('accounts.code', 'like', '101.%')
                ->selectRaw("SUM(CASE 
                    WHEN journal_entries.type = accounts.normal_balance THEN amount 
                    ELSE -amount 
                END) as balance")
                ->value('balance') ?? 0;
        });

        $this->todayRevenue = Cache::remember('dashboard_today_revenue_' . $today, 300, function () {
            return Transaction::whereDate('created_at', today())
                ->whereIn('type', ['STORE_SALE', 'SERVICE_FEE'])
                ->sum('final_amount');
        });

        $this->pendingServiceOrders = Cache::remember('dashboard_pending_so', 600, function () {
            return ServiceOrder::whereIn('status', ['PENDING', 'IN_PROGRESS', 'WAITING_PARTS'])->count();
        });

        $this->todayServiceOrders = Cache::remember('dashboard_today_so_' . $today, 300, function () {
            return ServiceOrder::whereDate('created_at', today())->count();
        });

        $this->lowStockCount = Cache::remember('dashboard_low_stock_count', 600, function () {
            return Product::whereColumn('stock_current', '<=', 'stock_min_alert')
                ->where('type', 'GOODS')
                ->where('is_active', true)
                ->count();
        });

        $this->totalCustomers = Cache::remember('dashboard_total_customers', 3600, function () {
            return Customer::count();
        });

        $this->monthlyGrossProfit = Cache::remember('dashboard_monthly_profit_' . $month, 600, function () {
            return TransactionItem::query()
                ->join('products', 'transaction_items.product_id', '=', 'products.id')
                ->whereHas('transaction', function ($q) {
                    //$q->where('type', 'STORE_SALE')
                    $q->whereIn('type', ['STORE_SALE', 'SERVICE_FEE'])
                      ->whereMonth('transactions.created_at', date('m'))
                      ->whereYear('transactions.created_at', date('Y'));
                })
                ->select(DB::raw('SUM(transaction_items.subtotal - (transaction_items.quantity * products.price_capital)) as profit'))
                ->value('profit') ?? 0;
        });

        $this->inventoryValue = Cache::remember('dashboard_inventory_value', 600, function () {
            return Product::goods()
                ->select(DB::raw('SUM(stock_current * price_capital) as total_value'))
                ->value('total_value') ?? 0;
        });
    }

    public function render()
    {
        // Data tabel (baris) di-cache lebih singkat karena sering berubah
        $recentOrders = Cache::remember('dashboard_recent_orders', 60, function () {
            return ServiceOrder::with(['customer:id,name', 'vehicle:id,customer_id,plate_number,brand'])
                ->latest()
                ->take(5)
                ->get(['id', 'invoice_code', 'status', 'created_at', 'customer_id', 'vehicle_id']);
        });

        $recentTransactions = Cache::remember('dashboard_recent_transactions', 60, function () {
            return Transaction::with('customer:id,name')
                ->latest()
                ->take(5)
                ->get(['id', 'invoice_code', 'type', 'status', 'final_amount', 'created_at', 'customer_id']);
        });

        $topProducts = Cache::remember('dashboard_top_products', 300, function () {
            return TransactionItem::whereHas('transaction', fn ($q) => $q->where('type', 'STORE_SALE'))
                ->select('item_name', DB::raw('SUM(quantity) as total_qty'))
                ->groupBy('item_name')
                ->orderBy('total_qty', 'desc')
                ->take(5)
                ->get();
        });

        return view('livewire.dashboard', [
            'cashBalance'           => $this->cashBalance,
            'todayRevenue'          => $this->todayRevenue,
            'pendingServiceOrders'  => $this->pendingServiceOrders,
            'todayServiceOrders'    => $this->todayServiceOrders,
            'lowStockCount'         => $this->lowStockCount,
            'totalCustomers'        => $this->totalCustomers,
            'recentOrders'          => $recentOrders,
            'recentTransactions'    => $recentTransactions,
            'monthlyGrossProfit'    => $this->monthlyGrossProfit,
            'inventoryValue'        => $this->inventoryValue,
            'topProducts'           => $topProducts,
        ]);
    }
}
