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
use App\Livewire\Bengkel\ServiceOrderCreate;
use App\Livewire\Bengkel\ServiceOrderIndex;
use App\Livewire\Bengkel\ServiceOrderShow;
use App\Livewire\Bengkel\CustomerIndex;
use App\Livewire\Bengkel\VehicleIndex;
use App\Livewire\Notifications\Index as NotificationIndex;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::get('/login', function () {
    return view('livewire.auth.login');
})->name('login');
Route::get('/dashboard', \App\Livewire\Dashboard::class)->name('dashboard');

Route::get('/logout', function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');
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

    Route::middleware(['role:admin,staff,cashier'])->group(function () {
        // Master Data PRD
        Route::get('/store/category', CategoryIndex::class)->name('category.index');
        Route::get('/store/brand', BrandIndex::class)->name('brand.index');
        Route::get('/store/unit', UnitIndex::class)->name('unit.index');
        Route::get('/store/product', ProductIndex::class)->name('product.index');

        // Gudang PRD
        Route::get('/store/warehouse', WarehouseIndex::class)->name('warehouse.index');
        Route::get('/store/purchase-order', PurchaseOrder::class)->name('store.purchase-order');
        Route::get('/store/stock-opname', StockOpname::class)->name('store.stock-opname');
        Route::get('/store/inventory-log', InventoryLogIndex::class)->name('inventory-log');

        // Penjualan PRD
        Route::get('/store/point-of-sale', PointOfSale::class)->name('store.pos');
        Route::get('/store/sales', TransactionHistory::class)->name('sales.index');
        Route::get('/finance/transaction-history', TransactionHistory::class)->name('transaction-history');

        // Bengkel PRD
        Route::get('/bengkel/service-orders', ServiceOrderIndex::class)->name('bengkel.service-orders');
        Route::get('/bengkel/customer-index', CustomerIndex::class)->name('bengkel.customer-index');
        Route::get('/bengkel/vehicle-index', VehicleIndex::class)->name('bengkel.vehicle-index');
        Route::get('/bengkel/service-order-create', ServiceOrderCreate::class)->name('bengkel.service-order-create');
        Route::get('/bengkel/service-order-show/{id}', ServiceOrderShow::class)->name('bengkel.service-order-show');

        //Jasa PRD
        Route::get('/service/transaction', ServiceTransaction::class)->name('service.transaction');
        Route::get('/service/', ServiceIndex::class)->name('service.index');
        Route::get('/service/dashboard', ServiceDashboard::class)->name('service.dashboard');
        Route::get('/service/commission-report', CommissionReport::class)->name('service.commission-report');

        // Laporan PRD
        Route::get('/laporan/penjualan/cetak', [PrintController::class, 'salesReport'])->name('print.sales-report');
        Route::get('/laporan/stok', StockReport::class)->name('report.stock');
        Route::get('/laporan/penjualan', TransactionHistory::class)->name('report.sales');
    });
});
