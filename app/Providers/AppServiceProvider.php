<?php

namespace App\Providers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Observers\TransactionItemObserver;
use App\Observers\TransactionObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (str_starts_with(PHP_OS, 'WIN')) {
            $this->app->singleton('files', function () {
                return new \App\Services\WindowsSafeFilesystem;
            });
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Mencegah N+1 Query Problem
        \Illuminate\Database\Eloquent\Model::preventLazyLoading(!app()->isProduction());
        
        Transaction::observe(TransactionObserver::class);
        TransactionItem::observe(TransactionItemObserver::class);
    }
}
