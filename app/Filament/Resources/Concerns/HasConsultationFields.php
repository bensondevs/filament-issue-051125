<?php

namespace App\Filament\Resources\Concerns;

use App\Enums\ConsultationStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

trait HasConsultationFields
{
    public static function getConsultationFields(): array
    {
        return [
            DateTimePicker::make('at')
                ->label('Date')
                ->required(),
            TextInput::make('email')
                ->required(),
            Select::make('status')
                ->selectablePlaceholder(false)
                ->options(ConsultationStatus::class)
                ->required()
                ->searchable(),
        ];
    }
}
