<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // TODO: Define the 'timetable' named rate limiter (5 per minute per user ID or IP).
    }
}
