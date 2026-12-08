<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('contact-submit', function (Request $request) {
            $email = strtolower(trim((string) $request->input('email')));

            return [
                Limit::perMinute(3)->by('contact-ip:'.$request->ip()),
                Limit::perMinute(2)->by('contact-email:'.($email !== '' ? $email : $request->ip())),
                Limit::perDay(30)->by('contact-day-ip:'.$request->ip()),
                Limit::perDay(10)->by('contact-day-email:'.($email !== '' ? $email : $request->ip())),
            ];
        });

        RateLimiter::for('booking-check', function (Request $request) {
            $email = strtolower(trim((string) $request->input('email')));

            return [
                Limit::perMinute(3)->by('check-ip:'.$request->ip()),
                Limit::perMinute(2)->by('check-email:'.($email !== '' ? $email : $request->ip())),
                Limit::perDay(20)->by('check-day-ip:'.$request->ip()),
                Limit::perDay(8)->by('check-day-email:'.($email !== '' ? $email : $request->ip())),
            ];
        });
    }
}
