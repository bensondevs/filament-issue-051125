<?php

namespace App\Filament\Resources\LimitlessInquiries\Pages;

use App\Filament\Resources\LimitlessInquiries\LimitlessInquiryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditLimitlessInquiry extends EditRecord
{
    protected static string $resource = LimitlessInquiryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
