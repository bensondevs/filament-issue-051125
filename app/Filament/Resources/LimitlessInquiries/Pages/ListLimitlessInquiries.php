<?php

namespace App\Filament\Resources\LimitlessInquiries\Pages;

use App\Filament\Resources\Concerns\HasInductionStageTabs;
use App\Filament\Resources\LimitlessInquiries\LimitlessInquiryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLimitlessInquiries extends ListRecords
{
    use HasInductionStageTabs;

    protected static string $resource = LimitlessInquiryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
