<?php

namespace App\Actions\LeadCapture;

use App\Actions\LeadCapture\Contracts\SavesAssessmentAnswers;
use App\Data\AssessmentQuiz\AssessmentAnswer as AnswerData;
use App\Models\LeadCapture;
use Illuminate\Support\Collection;

class SaveAssessmentAnswers implements SavesAssessmentAnswers
{
    /**
     * Perform the save assessment answers invocation.
     */
    public function __invoke(
        LeadCapture $leadCapture,
        Collection $assessmentAnswers,
    ): void {
        $assessmentAnswers->each(function (AnswerData $assessmentAnswer) use ($leadCapture) {
            $answer = $assessmentAnswer->answer();
            $answer->leadCapture()->associate($leadCapture);
            $answer->save();
        });
    }
}
