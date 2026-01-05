<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;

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
        RateLimiter::for('fonnte-webhook', function (Request $request) {
            // Fonnte payload biasanya punya sender dan member (group sender)
            // sender = chat id, member = pengirim dalam group. :contentReference[oaicite:2]{index=2}
            $sender = $request->input('member')
                ?? $request->input('sender')
                ?? $request->ip();

            // 20 req / menit per sender (adjust nanti)
            return Limit::perMinute(20)->by('fonnte:' . (string) $sender);
        });
    }
}
