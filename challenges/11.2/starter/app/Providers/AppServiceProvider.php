<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // TODO: Register SettingsService as a scoped singleton ($this->app->scoped(...)).
    }

    public function boot(): void
    {
        //
    }
}
