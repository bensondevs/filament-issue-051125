<?php

namespace App\Listeners\AssessmentQuiz;

use App\Events\Purchase\PaymentReceived;
use App\Jobs\AssessmentQuiz\PromptPaidGptAssessment;

class ExecutePaidAssessment
{
    public function __construct() {}

    public function handle(PaymentReceived $event): void
    {
        if (! $leadCapture = $event->purchase->leadCapture) {
            activity()
                ->performedOn($event->purchase)
                ->log('Lead capture of the purchase is not found.');

            return;
        }

        PromptPaidGptAssessment::dispatch($leadCapture);
    }
}
