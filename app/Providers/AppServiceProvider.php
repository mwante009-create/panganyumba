<?php

namespace App\Providers;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\RentalApplication;
use App\Observers\LeaseObserver;
use App\Observers\PaymentObserver;
use App\Observers\RentalApplicationObserver;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Pagination\Paginator;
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

        Blade::if('permission', function ($permission) {
            return Auth::check()
                && Auth::user()->hasPermission($permission);
        });

        RentalApplication::observe(
            RentalApplicationObserver::class
        );

        Lease::observe(
            LeaseObserver::class
        );

        Payment::observe(
            PaymentObserver::class
        );
    }
}