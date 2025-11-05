<?php

namespace App\Data\AssessmentQuiz;

use App\Models\AssessmentQuestion;
use App\Models\LeadCapture;
use Illuminate\Database\Eloquent\Collection;

class AssessmentResponse
{
    public array $assessmentResponses = [];

    public ?Collection $questions = null;

    public ?\Illuminate\Support\Collection $answers = null;

    public static function make(array $assessmentResponses): self
    {
        $response = new self;
        $response->assessmentResponses = $assessmentResponses;
        $response->loadQuestions();
        $response->loadAnswers();

        return $response;
    }

    public static function makeFromLeadCapture(LeadCapture $leadCapture): self
    {
        $response = new self;

        $questionIds = $leadCapture->assessmentAnswers
            ->pluck('question_id')
            ->unique()
            ->all();
        $response->questions = $questions = AssessmentQuestion::query()->find($questionIds);

        $response->assessmentResponses = $leadCapture->assessmentAnswers
            ->groupBy('question_id')
            ->map(function (int $questionId, Collection $answers) use ($questions): array {
                $question = $questions->firstWhere('id', $questionId);

                if (! $question instanceof AssessmentQuestion) {
                    return [];
                }

                if ($question->typeIsCheckboxMultipleSelect()) {
                    return $answers
                        ->map(fn (\App\Models\AssessmentAnswer $answer) => $answer->getAnswer())
                        ->all();
                }

                $answer = $answers->first();

                if (! $answer instanceof \App\Models\AssessmentAnswer) {
                    return [];
                }

                return [
                    'question_id' => $questionId,
                    'answer' => $answer->getAnswer(),
                ];
            })
            ->filter();
        $response->loadQuestions();

        return $response;
    }

    protected function loadQuestions(): void
    {
        $questionIds = collect($this->assessmentResponses)
            ->pluck('question_id')
            ->all();

        $this->questions = AssessmentQuestion::query()
            ->whereIn('id', $questionIds)
            ->get();
    }

    public function getQuestions(): Collection
    {
        if (! $this->questions instanceof Collection) {
            $this->loadQuestions();
        }

        return $this->questions;
    }

    public function getQuestionByFillableLeadCaptureField(string $field): ?AssessmentQuestion
    {
        return $this->getQuestions()
            ->firstWhere('filled_lead_capture_field', $field);
    }

    protected function loadAnswers(): void
    {
        $mapper = function (array $answer): ?AssessmentAnswer {
            $question = $this->getQuestions()
                ->firstWhere('id', $answer['question_id']);

            if (! $question instanceof AssessmentQuestion) {
                return null;
            }

            $option = filled($answer['answer'] ?? null) && ! is_array($answer['answer'])
                ? $question->options->firstWhere('id', $answer['answer'])
                : null;
            $options = filled($answer['answer'] ?? null) && is_array($answer['answer'])
                ? $answer['answer']
                : null;
            $valueForOther = filled($answer['value_for_other'] ?? null)
                ? $answer['value_for_other']
                : null;

            return new AssessmentAnswer(
                question: $question,
                options: $options,
                option: $option,
                valueForOther: $valueForOther,
                freeValue: $answer['free_value'] ?? (is_string($answer['answer']) ? $answer['answer'] : null),
            );
        };

        $this->answers = collect($this->assessmentResponses)
            ->map($mapper);
    }

    public function getAnswers(): \Illuminate\Support\Collection
    {
        if (! $this->answers instanceof \Illuminate\Support\Collection) {
            $this->loadAnswers();
        }

        return $this->answers;
    }

    public function getAnswerByQuestion(AssessmentQuestion $question): ?AssessmentAnswer
    {
        return $this->getAnswers()
            ->filter(fn (AssessmentAnswer $answer): bool => $answer->question->is($question))
            ->first();
    }

    public function generateLeadCapture(): LeadCapture
    {
        $leadCapture = new LeadCapture;

        foreach (LeadCapture::assessmentFillableFields() as $field) {
            $question = $this->getQuestionByFillableLeadCaptureField($field);

            if (! $question instanceof AssessmentQuestion) {
                continue;
            }

            $answer = $this->getAnswerByQuestion($question);

            $leadCapture->{$field} = $answer->getValue();
        }

        return $leadCapture;
    }
}
