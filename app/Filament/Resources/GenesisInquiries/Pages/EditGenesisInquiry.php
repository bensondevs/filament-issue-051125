<?php

namespace App\Filament\Resources\GenesisInquiries\Pages;

use App\Filament\Resources\GenesisInquiries\GenesisInquiryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGenesisInquiry extends EditRecord
{
    protected static string $resource = GenesisInquiryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
