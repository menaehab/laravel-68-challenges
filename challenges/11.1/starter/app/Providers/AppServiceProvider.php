<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // TODO: Bind PaymentGateway::class to StripePaymentGateway::class.
    }

    public function boot(): void
    {
        //
    }
}
