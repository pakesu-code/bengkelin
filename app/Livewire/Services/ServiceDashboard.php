<?php

namespace App\Livewire\Services;

use Livewire\Component;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Carbon\Carbon;

#[Title('Dashboard Layanan Jasa')]
class ServiceDashboard extends Component
{
    public function render()
    {
        // 1. Metrik Penjualan Jasa
        $monthlySales = Transaction::where('type', 'SERVICE_FEE')
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->sum('final_amount');

        $todaySales = Transaction::where('type', 'SERVICE_FEE')
            ->whereDate('created_at', today())
            ->sum('final_amount');

        // 2. Metrik Komisi & Net Koperasi
        $monthlyCommissions = TransactionItem::whereHas('transaction', function($q) {
                $q->where('type', 'SERVICE_FEE')
                  ->whereMonth('created_at', date('m'))
                  ->whereYear('created_at', date('Y'));
            })
            ->sum('commission_amount');

        $netRevenue = $monthlySales - $monthlyCommissions;

        // 3. Top Layanan Jasa (Top 5)
        $topServices = TransactionItem::whereHas('transaction', fn($q) => $q->where('type', 'SERVICE_FEE'))
            ->whereMonth('transaction_items.created_at', date('m'))
            ->select('item_name', DB::raw('COUNT(id) as total_usage'))
            ->groupBy('item_name')
            ->orderBy('total_usage', 'desc')
            ->take(5)
            ->get();

        // 4. Top 5 Staf Pelaksana
        $topStaff = TransactionItem::whereHas('transaction', fn($q) => $q->where('type', 'SERVICE_FEE'))
            ->whereMonth('transaction_items.created_at', date('m'))
            ->whereNotNull('executor_id')
            ->with('executor')
            ->select('executor_id', DB::raw('SUM(commission_amount) as total_comm'))
            ->groupBy('executor_id')
            ->orderBy('total_comm', 'desc')
            ->take(5)
            ->get();

        // 5. Top 5 Pelanggan Jasa (Bulan Ini) - DATA BARU
        $topServiceCustomers = Transaction::where('type', 'SERVICE_FEE')
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->whereNotNull('customer_id')
            //->with('member.user')
            ->select('customer_id', DB::raw('SUM(final_amount) as total_spent'))
            ->groupBy('customer_id')
            ->orderBy('total_spent', 'desc')
            ->take(5)
            ->get();

        // 6. Tren Layanan 30 Hari Terakhir
        $rawSales = Transaction::where('type', 'SERVICE_FEE')
            ->where('created_at', '>=', now()->subDays(30))
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(final_amount) as total')
            )
            ->groupBy('date')
            ->pluck('total', 'date')
            ->toArray();

        $salesTrend = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $salesTrend[] = (object) [
                'date' => $date,
                'total' => $rawSales[$date] ?? 0
            ];
        }

        return view('livewire.services.service-dashboard', [
            'monthlySales' => $monthlySales,
            'todaySales' => $todaySales,
            'monthlyCommissions' => $monthlyCommissions,
            'netRevenue' => $netRevenue,
            'topServices' => $topServices,
            'topStaff' => $topStaff,
            'topServiceCustomers' => $topServiceCustomers,
            'salesTrend' => collect($salesTrend),
        ]);
    }
}