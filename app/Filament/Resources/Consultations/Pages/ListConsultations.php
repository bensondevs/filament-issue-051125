<?php

namespace App\Filament\Resources\Consultations\Pages;

use App\Enums\ConsultationStatus;
use App\Filament\Resources\Consultations\ConsultationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;

class ListConsultations extends ListRecords
{
    protected static string $resource = ConsultationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make()
                ->icon('heroicon-o-bars-3'),
            ...collect(ConsultationStatus::cases())
                ->mapWithKeys(fn (ConsultationStatus $status) => [
                    $status->getKey() => $status->asListTableTab(),
                ])
                ->all(),
        ];
    }
}
