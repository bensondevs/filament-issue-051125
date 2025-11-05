<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class PhoneInputServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->publishes([
            public_path('vendor/filament-phone-input') => public_path('vendor/filament-phone-input'),
        ], 'filament-phone-input-assets');
    }
}
