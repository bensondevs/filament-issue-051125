<?php

namespace App\Jobs\AssessmentQuiz;

use App\Models\LeadCapture;
use App\Services\OpenAI\ChatGptService;
use App\Support\PromptGenerator;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class PromptPaidGptAssessment implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public LeadCapture $leadCapture,
    ) {
        //
    }

    public function handle(): void
    {
        $locale = $this->leadCapture->getLocale();

        $prompt = PromptGenerator::make($this->leadCapture)->getGptPaidPrompt($locale);

        $response = ChatGptService::make()->create($prompt);

        $this->leadCapture->paid_assessment_results = $response;
        $this->leadCapture->save();
    }
}
