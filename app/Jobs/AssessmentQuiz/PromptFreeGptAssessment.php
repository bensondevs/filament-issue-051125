<?php

namespace App\Jobs\AssessmentQuiz;

use App\Models\LeadCapture;
use App\Services\OpenAI\ChatGptService;
use App\Support\PromptGenerator;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class PromptFreeGptAssessment implements ShouldQueue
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

        $prompt = PromptGenerator::make($this->leadCapture)->getGptFreePrompt($locale);

        $response = ChatGptService::make()->create($prompt);

        $this->leadCapture->free_assessment_results = $response;
        $this->leadCapture->save();
    }
}
