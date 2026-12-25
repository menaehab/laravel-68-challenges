<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // TODO:
        // 1. Register SettingsService as scoped.
        // 2. Contextually bind ReceiptSender -> EmailChannel and KitchenAlertSender -> SmsChannel.
    }

    public function boot(): void
    {
        //
    }
}
