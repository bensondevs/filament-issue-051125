<?php

namespace App\Actions\LeadCapture\Contracts;

use App\Models\LeadCapture;
use Illuminate\Support\Collection;

interface SavesAssessmentAnswers
{
    /**
     * Perform the action invocation.
     */
    public function __invoke(
        LeadCapture $leadCapture,
        Collection $assessmentAnswers,
    ): void;
}
