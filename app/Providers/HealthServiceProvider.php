<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class HealthServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadViewsFrom(resource_path('views/filament-spatie-health'), 'filament-spatie-health');
    }
}
