<?php

namespace App\Providers;

use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Support\ServiceProvider;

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
        // Di balik proxy HTTPS (GitHub Codespaces atau hosting), percayai header X-Forwarded-* agar URL dan
        // form tetap https. Hanya aktif bila TRUSTED_PROXIES diisi di .env; di laptop (tanpa proxy) header
        // tersebut diabaikan sehingga tidak bisa dipalsukan, misalnya untuk mengakali pembatasan login per IP.
        $proxies = config('app.trusted_proxies');
        if (filled($proxies)) {
            TrustProxies::at($proxies === '*' ? '*' : array_map('trim', explode(',', $proxies)));
        }
    }
}
