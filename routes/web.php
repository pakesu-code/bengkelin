<?php

use App\Http\Controllers\PrintController;
use App\Livewire\Dashboard;
use App\Livewire\Finance\TransactionHistory;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use App\Livewire\Services\ServiceIndex;
use App\Livewire\Services\ServiceTransaction;
use App\Livewire\Services\ServiceDashboard;
use App\Livewire\Services\CommissionReport;
use App\Livewire\Store\BrandIndex;
use App\Livewire\Store\CategoryIndex;
use App\Livewire\Store\InventoryLogIndex;
use App\Livewire\Store\PointOfSale;
use App\Livewire\Store\ProductIndex;
use App\Livewire\Store\PurchaseOrder;
use App\Livewire\Store\StockOpname;
use App\Livewire\Store\StoreDashboard;
use App\Livewire\Store\StockReport;
use App\Livewire\Store\UnitIndex;
use App\Livewire\Store\WarehouseIndex;
use App\Livewire\Store\PurchaseReturn;
use App\Livewire\Store\CashBankTransfer;
use App\Livewire\Store\CashierShift;
use App\Livewire\Bengkel\ServiceOrderCreate;
use App\Livewire\Bengkel\ServiceOrderIndex;
use App\Livewire\Bengkel\ServiceOrderShow;
use App\Livewire\Bengkel\CustomerIndex;
use App\Livewire\Bengkel\VehicleIndex;
use App\Livewire\Notifications\Index as NotificationIndex;
use App\Livewire\Accounting\CoaIndex;
use App\Livewire\Accounting\GeneralLedger;
use App\Livewire\Accounting\FinancialReport;
use App\Livewire\Accounting\BulkPayroll;
use App\Livewire\Accounting\OpeningBalanceManager;
use App\Livewire\Accounting\ClosingManager;
use App\Livewire\Accounting\ExpenseManager;
use App\Livewire\Accounting\RevenueManager;
use App\Livewire\Accounting\ExpenseCategoryIndex;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::get('/login', function () {
    return view('livewire.auth.login');
})->name('login');

//Route::get('/dashboard', \App\Livewire\Dashboard::class)->name('dashboard')->middleware('auth');

// PERBAIKAN: Rute dashboard dengan logika pengecekan Role langsung di dalam Route
Route::get('/dashboard', function () {
    // 1. Cek apakah yang login adalah member
    if (auth()->user()->role === 'member') {
        // Alihkan langsung ke route profile.edit (http://bengkel.test/settings/profile)
        return redirect()->route('profile.edit'); 
    }

    // 2. Jika bukan member (admin, staff, cashier, dll), tampilkan komponen Dashboard
    return app()->make(\App\Livewire\Dashboard::class)();
})->name('dashboard')->middleware('auth');

Route::get('/logout', function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/', function () { return redirect()->route('dashboard'); });
    Route::get('/home', function () { return redirect()->route('dashboard'); })->name('home');

    Route::redirect('settings', 'settings/profile');
    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');
    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');

    Route::get('/notifications', NotificationIndex::class)->name('notifications');
    Route::get('/print/store-receipt/{invoice}', [PrintController::class, 'storeReceipt'])->name('print.store-receipt');
    Route::get('/print/store-return/{invoice}', [PrintController::class, 'returnReceipt'])->name('print.store-return');

    // --- FITUR KASIR & PENJUALAN (Admin & Kasir) ---
    Route::middleware(['role:admin,cashier'])->group(function () {
        Route::get('/store/point-of-sale', PointOfSale::class)->name('store.pos');
        Route::get('/store/cashier-shift', CashierShift::class)->name('store.cashier-shift');
        Route::get('/store/sales', TransactionHistory::class)->name('sales.index');
        Route::get('/store/return', PurchaseReturn::class)->name('store.return');
        Route::get('/store/internaltransfer', CashBankTransfer::class)->name('store.internaltransfer');
        Route::get('/finance/transaction-history', TransactionHistory::class)->name('transaction-history');
    });

    // --- FITUR SERVIS BENGKEL, JASA & CUSTOMER (Admin, Staff, Teknisi, Kasir) ---
    Route::middleware(['role:admin,staff,technician,cashier'])->group(function () {
        Route::get('/bengkel/service-orders', ServiceOrderIndex::class)->name('bengkel.service-orders');
        Route::get('/bengkel/customer-index', CustomerIndex::class)->name('bengkel.customer-index');
        Route::get('/bengkel/vehicle-index', VehicleIndex::class)->name('bengkel.vehicle-index');
        Route::get('/bengkel/service-order-create', ServiceOrderCreate::class)->name('bengkel.service-order-create');
        Route::get('/bengkel/service-order-show/{id}', ServiceOrderShow::class)->name('bengkel.service-order-show');

        // Jasa Servis PRD
        Route::get('/service/transaction', ServiceTransaction::class)->name('services.service-transaction');
        Route::get('/service/', ServiceIndex::class)->name('service.index');
        Route::get('/service/dashboard', ServiceDashboard::class)->name('service.dashboard');
        Route::get('/service/commission-report', CommissionReport::class)->name('service.commission-report');
    });

    // --- FITUR GUDANG & ONDERDIL (Admin, Staff, Teknisi) ---
    Route::middleware(['role:admin,staff,technician'])->group(function () {
        Route::get('/store/category', CategoryIndex::class)->name('category.index');
        Route::get('/store/brand', BrandIndex::class)->name('brand.index');
        Route::get('/store/unit', UnitIndex::class)->name('unit.index');
        Route::get('/store/product', ProductIndex::class)->name('product.index');
        Route::get('/store/warehouse', WarehouseIndex::class)->name('warehouse.index');
        Route::get('/store/purchase-order', PurchaseOrder::class)->name('store.purchase-order');
        Route::get('/store/stock-opname', StockOpname::class)->name('store.stock-opname');
        Route::get('/store/inventory-log', InventoryLogIndex::class)->name('inventory-log');

        Route::get('/laporan/stok', StockReport::class)->name('report.stock');
        Route::get('/laporan/penjualan', TransactionHistory::class)->name('report.sales');
    });

    // --- FITUR PENDAPATAN & BIAYA OPERASIONAL (Admin & Kasir) ---
    Route::middleware(['role:admin,cashier'])->group(function () {
        Route::get('/accounting/revenue-manager', RevenueManager::class)->name('accounting.revenue-manager');
        Route::get('/accounting/expense-manager', ExpenseManager::class)->name('accounting.expense-manager');
        Route::get('/accounting/expense-category', ExpenseCategoryIndex::class)->name('accounting.expense-category');
    });

    // --- FITUR KEUANGAN, AKUNTANSI & PENGGAJIAN (Khusus Admin) ---
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/accounting/coa/', CoaIndex::class)->name('accounting.coa-index');
        Route::get('/accounting/buku-besar/', GeneralLedger::class)->name('accounting.general-ledger');
        Route::get('/accounting/payroll/', BulkPayroll::class)->name('accounting.payroll');
        Route::get('/accounting/financial-report/', FinancialReport::class)->name('accounting.financial-report');
        Route::get('/accounting/transfer', CashBankTransfer::class)->name('accounting.transfer');
        Route::get('/accounting/closing-periode/', ClosingManager::class)->name('accounting.closing');
        Route::get('/accounting/saldo-awal/', OpeningBalanceManager::class)->name('accounting.saldo-awal');
        Route::get('/laporan/penjualan/cetak', [PrintController::class, 'salesReport'])->name('print.sales-report');
    });
});
