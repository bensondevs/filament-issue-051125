<?php

namespace App\Filament\Resources\GenesisInquiries\Pages;

use App\Filament\Resources\Concerns\HasInductionStageTabs;
use App\Filament\Resources\GenesisInquiries\GenesisInquiryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGenesisInquiries extends ListRecords
{
    use HasInductionStageTabs;

    protected static string $resource = GenesisInquiryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
