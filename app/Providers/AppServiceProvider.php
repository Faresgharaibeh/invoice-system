<?php

namespace App\Providers;

use App\Models\Invoice;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            $overdueInvoicesCount = 0;

            if (auth()->check() && auth()->user()->isAdmin()) {
                $overdueInvoicesCount = Invoice::where('status', 'overdue')->count();
            }

            $view->with('overdueInvoicesCount', $overdueInvoicesCount);
        });
    }
}