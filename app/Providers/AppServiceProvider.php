<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // <-- Tambahkan import ini

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Paksa HTTPS di lingkungan local (saat menggunakan tunnel) maupun production
        if (config('app.env') !== 'local' || str_contains(request()->header('x-forwarded-proto'), 'https')) {
            URL::forceScheme('https');
        }
    }
}
