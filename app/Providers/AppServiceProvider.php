<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Paginator::useBootstrapFive(); // ✅ Enables Bootstrap 5 pagination styling
    }


    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

}
