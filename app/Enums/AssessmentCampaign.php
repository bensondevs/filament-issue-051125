<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;
use App\Models\AssessmentQuestion;
use Illuminate\Database\Eloquent\Collection;

enum AssessmentCampaign: string
{
    use EnumExtensions;

    case Genesis = 'genesis';

    case Limitless = 'limitless';

    public function getAssessmentQuestions(): Collection
    {
        return AssessmentQuestion::query()
            ->where('campaign', $this->getKey())
            ->get();
    }
}
