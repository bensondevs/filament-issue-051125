<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

enum InductionStage: string
{
    use EnumExtensions;

    case FirstContactMade = 'first_contact_made';
    case MeetingScheduled = 'meeting_scheduled';
    case ProposalSent = 'proposal_sent';
    case Win = 'win';
    case Lost = 'lost';
    case BadLeads = 'bad_leads';

    public function getColor(): string
    {
        return match ($this) {
            self::FirstContactMade => 'info',
            self::MeetingScheduled, self::Win => 'success',
            self::ProposalSent => 'warning',
            self::Lost, self::BadLeads => 'danger',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::FirstContactMade => 'heroicon-m-phone-arrow-up-right',
            self::MeetingScheduled => 'heroicon-m-calendar-days',
            self::ProposalSent => 'heroicon-m-document-text',
            self::Win => 'heroicon-m-trophy',
            self::Lost => 'heroicon-m-x-circle',
            self::BadLeads => 'heroicon-m-exclamation-triangle',
        };
    }

    public function asListTableTab(): Tab
    {
        return Tab::make($this->getName())
            ->icon($this->getIcon())
            ->badgeColor($this->getColor())
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->where(
                'induction_stage',
                $this->getKey(),
            ));
    }
}
