<?php

namespace App\Filament\Resources\Concerns;

use App\Enums\InductionStage;
use Filament\Schemas\Components\Tabs\Tab;

trait HasInductionStageTabs
{
    public function getTabs(): array
    {
        return [
            'all' => Tab::make()
                ->icon('heroicon-o-bars-3'),
            ...collect(InductionStage::cases())
                ->mapWithKeys(fn (InductionStage $stage) => [
                    $stage->getKey() => $stage->asListTableTab(),
                ])
                ->all(),
        ];
    }
}
