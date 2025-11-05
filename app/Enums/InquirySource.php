<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

enum InquirySource: string
{
    use EnumExtensions;

    case Hello = 'hello';
    case Genesis = 'genesis';
    case Limitless = 'limitless';
    case AssessmentQuiz = 'assessment_quiz';

    public function getColor(): string
    {
        return match ($this) {
            self::Genesis => 'info',
            self::Limitless => 'danger',
            self::AssessmentQuiz => 'warning',
            self::Hello => 'black',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Genesis => 'heroicon-o-sparkles',
            self::Limitless => 'heroicon-o-rocket-launch',
            self::AssessmentQuiz => 'heroicon-o-question-mark-circle',
            self::Hello => 'heroicon-o-hand-raised',
        };
    }

    public function asListTableTab(): Tab
    {
        return Tab::make()
            ->icon($this->getIcon())
            ->badgeColor($this->getColor())
            ->modifyQueryUsing(fn (Builder $query) => $query->where(
                'custom_fields.resource',
                $this->getKey(),
            ));
    }
}
