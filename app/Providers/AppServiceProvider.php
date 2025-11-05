<?php

namespace App\Providers;

use App\Checks\OpenAiCheck;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Spatie\Health\Checks\Checks\DatabaseCheck;
use Spatie\Health\Checks\Checks\DatabaseConnectionCountCheck;
use Spatie\Health\Checks\Checks\DebugModeCheck;
use Spatie\Health\Checks\Checks\EnvironmentCheck;
use Spatie\Health\Checks\Checks\OptimizedAppCheck;
use Spatie\Health\Checks\Checks\PingCheck;
use Spatie\Health\Checks\Checks\UsedDiskSpaceCheck;
use Spatie\Health\Facades\Health;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Health::checks([
            UsedDiskSpaceCheck::new(),
            DatabaseCheck::new(),
            DatabaseConnectionCountCheck::new()
                ->warnWhenMoreConnectionsThan(50)
                ->failWhenMoreConnectionsThan(100),
            OptimizedAppCheck::new(),
            // DebugModeCheck::new(),
            // EnvironmentCheck::new(),
            PingCheck::new()
                ->name('Hello exclolab site')
                ->url('https://www.exclolab.com'),
            PingCheck::new()
                ->name('Genesis exclolab site')
                ->url('https://genesis.exclolab.com'),
            PingCheck::new()
                ->name('Limitless exclolab site')
                ->url('https://limitless.exclolab.com'),
            // OpenAiCheck::new(),
        ]);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::unguard();
    }
}
