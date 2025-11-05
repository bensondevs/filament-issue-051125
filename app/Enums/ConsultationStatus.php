<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

enum ConsultationStatus: string
{
    use EnumExtensions;

    case Requested = 'requested';
    case Rescheduled = 'rescheduled';
    case Approved = 'approved';
    case Cancelled = 'cancelled';
    case Done = 'done';

    public function getColor(): string
    {
        return match ($this) {
            self::Requested => 'gray',
            self::Rescheduled => 'warning',
            self::Approved => 'info',
            self::Cancelled => 'danger',
            self::Done => 'success',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Requested => 'heroicon-o-chat-bubble-left-right',
            self::Rescheduled => 'heroicon-o-arrow-path',
            self::Approved => 'heroicon-o-check-circle',
            self::Cancelled => 'heroicon-o-x-circle',
            self::Done => 'heroicon-o-check-badge',
        };
    }

    public function asListTableTab(): Tab
    {
        return Tab::make($this->getName())
            ->icon($this->getIcon())
            ->modifyQueryUsing(fn (Builder $query) => $query->where(
                'consultations.status',
                $this->getKey(),
            ));
    }
}
