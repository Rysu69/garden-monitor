<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (
            request()->header('X-Forwarded-Proto') === 'https' ||
            str_contains((string) request()->getHost(), 'pinggy') ||
            str_contains((string) request()->getHost(), 'lhr.life') ||
            str_contains((string) request()->getHost(), 'trycloudflare')
        ) {
            URL::forceScheme('https');
        }
    }
}
