<?php

namespace App\Jobs\AssessmentQuiz;

use App\Models\LeadCapture;
use Google\Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RecordLeadCaptureIntoSpreadsheet implements ShouldQueue
{
    use Queueable;

    public function __construct(public LeadCapture $leadCapture) {}

    /**
     * @throws Exception
     */
    public function handle(): void
    {
        $this->leadCapture->refresh()
            ->loadMissing('assessmentAnswers.assessmentQuestion')
            ->appendToSpreadsheet();
    }
}
