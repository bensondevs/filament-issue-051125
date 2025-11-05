<?php

namespace App\Filament\Resources\CustomFields\Pages;

use App\Enums\InquirySource;
use App\Filament\Resources\CustomFields\CustomFieldResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;

class ListCustomFields extends ListRecords
{
    protected static string $resource = CustomFieldResource::class;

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
            ...collect([InquirySource::Limitless, InquirySource::Genesis])
                ->mapWithKeys(fn (InquirySource $source) => [
                    $source->getKey() => $source->asListTableTab(),
                ])
                ->all(),
        ];
    }
}
