<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // TODO: Bind OrderNotifier -> SmsNotificationChannel
        // and InvoiceNotifier -> EmailNotificationChannel using contextual binding.
    }

    public function boot(): void
    {
        //
    }
}
