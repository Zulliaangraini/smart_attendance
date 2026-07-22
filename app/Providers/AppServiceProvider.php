<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        // Memaksa Laravel menggunakan protokol HTTPS jika diakses melalui Ngrok
        if (str_contains(request()->url(), 'ngrok-free.dev') || str_contains(request()->url(), 'ngrok.io')) {
            URL::forceScheme('https');
        }
    }
}