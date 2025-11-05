<?php

namespace App\Support;

use App\Data\AssessmentQuiz\AssessmentAnswer;
use App\Data\AssessmentQuiz\AssessmentResponse;
use App\Models\LeadCapture;
use App\Models\Setting;
use Illuminate\Support\Collection;

class PromptGenerator
{
    protected ?LeadCapture $leadCapture = null;

    public function __construct(public AssessmentResponse $response) {}

    public static function make(LeadCapture $leadCapture): static
    {
        $response = AssessmentResponse::makeFromLeadCapture($leadCapture);

        $generator = new self($response);
        $generator->leadCapture = $leadCapture;

        return $generator;
    }

    public static function makeFromAssessmentResponse(array $responses): static
    {
        $response = AssessmentResponse::make($responses);

        $generator = new self($response);
        $generator->leadCapture = $response->generateLeadCapture();

        return $generator;
    }

    public function getGptFreePrompt(string $locale = 'en'): string
    {
        $promptTemplate = Setting::gptFreeAssessmentPrompt($locale);

        if (blank($promptTemplate)) {
            return '';
        }

        return $this->fillTemplateVariables($promptTemplate);
    }

    public function getGptPaidPrompt(string $locale = 'en'): string
    {
        $promptTemplate = Setting::gptPaidAssessmentPrompt($locale);

        if (blank($promptTemplate)) {
            return '';
        }

        return $this->fillTemplateVariables($promptTemplate);
    }

    protected function getLeadCapture(): LeadCapture
    {
        if ($this->leadCapture instanceof LeadCapture) {
            return $this->leadCapture;
        }

        return $this->leadCapture = $this->response->generateLeadCapture();
    }

    protected function fillTemplateVariables(string $template): string
    {
        $leadCapture = $this->getLeadCapture();

        $dictionary = collect(LeadCapture::assessmentFillableFields())
            ->mapWithKeys(fn (string $column): array => ['[' . $column . ']' => match (true) {
                is_array($leadCapture->$column) => collect($leadCapture->$column)->implode(', '),
                default => $leadCapture->$column,
            }])
            ->filter()
            ->all();
        $dictionary['[assessment_answers_grouped_by_question_category]'] = $this->response->getAnswers()
            ->groupBy(fn (AssessmentAnswer $answer): string => $answer->question->assessmentCategory->name)
            ->map(
                fn (Collection $answers, string $categoryName): string => $categoryName
                    . ' - '
                    . $answers->map(fn (AssessmentAnswer $answer): string => match (true) {
                        is_array($answer->getValue()) => collect($answer->getValue())->implode(', '),
                        default => $answer->getValue(),
                    })->implode(', '),
            )
            ->implode(PHP_EOL);

        return str($template)
            ->replace(array_keys($dictionary), array_values($dictionary))
            ->toString();
    }
}
