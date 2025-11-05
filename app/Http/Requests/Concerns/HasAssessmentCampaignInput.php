<?php

namespace App\Http\Requests\Concerns;

use App\Enums\AssessmentCampaign;
use Illuminate\Validation\Rule;

trait HasAssessmentCampaignInput
{
    /**
     * Get current campaign.
     */
    public function campaign(): AssessmentCampaign
    {
        $input = $this->input('campaign');

        return AssessmentCampaign::findOrDefault($input);
    }

    /**
     * Get standard campaign input rules.
     */
    public function campaignInputRules(): array
    {
        return ['required', Rule::enum(AssessmentCampaign::class)];
    }
}
