<?php

namespace App\Filament\Pages;

use App\Filament\Pages\HealthCheckResults as BaseHealthCheckResults;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Artisan;
use Spatie\Health\Commands\RunHealthChecksCommand;

class HealthCheckMonitor extends BaseHealthCheckResults
{
    public function mount(): void
    {
        $this->refresh();
    }

    public function getHeading(): string | Htmlable
    {
        return 'Health check monitor';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Core';
    }

    protected function getActions(): array
    {
        return [];
    }

    public function refresh(): void
    {
        Artisan::call(RunHealthChecksCommand::class);

        $this->dispatch('refresh-component');
    }
}
