<?php

namespace App\Data\AssessmentQuiz;

use App\Models\AssessmentAnswer as Model;
use App\Models\AssessmentQuestion;
use App\Models\AssessmentQuestionOption;
use Illuminate\Support\Collection;

class AssessmentAnswer
{
    protected ?Model $answer = null;

    public function __construct(
        public AssessmentQuestion $question,
        public ?array $options = null,
        public ?AssessmentQuestionOption $option = null,
        public ?string $valueForOther = null,
        public ?string $freeValue = null,
    ) {
        $this->answer();
    }

    public function answer(): Model
    {
        if ($this->answer instanceof Model) {
            return $this->answer;
        }

        $answer = new Model;
        $answer->assessmentQuestion()->associate($this->question);

        if ($this->option instanceof AssessmentQuestionOption) {
            $answer->assessmentQuestionOption()->associate($this->option);
            $answer->key = $this->option->key;
        }

        $answer->answer = match (true) {
            $this->question->typeIsRadioMultipleChoice() => match (true) {
                $this->option?->isOther() => $this->valueForOther,
                default => $this->option?->text,
            } ?? $this->freeValue ?? '-',
            default => $this->freeValue,
        } ?? '-';

        return $answer;
    }

    public function answers(): Collection
    {
        $answers = new Collection;

        foreach ($this->options as $option) {
            $answer = new Model;
            $answer->assessmentQuestion()->associate($this->question);

            $optionId = is_array($option) && isset($option['id']) ? $option['id'] : $option;
            $optionModel = AssessmentQuestionOption::query()->find($optionId);
            if ($optionModel instanceof AssessmentQuestionOption) {
                $answer->assessmentQuestionOption()->associate($optionModel);
                $answer->key = $optionModel->key;
            }

            $answer->answer = match (true) {
                $this->question->typeIsCheckboxMultipleSelect() => match (true) {
                    $optionModel?->isOther() => $this->valueForOther ?? '-',
                    default => $optionModel?->text ?? '-',
                },
                default => $this->freeValue,
            } ?? '-';

            $answers->push($answer);
        }

        return $answers;
    }

    public function getValue(): string | array | null
    {
        return match (true) {
            filled($this->options) => $this->answers()
                ->map(fn (Model $answer) => $answer->answer)
                ->all(),
            default => $this->answer()->getAnswer(),
        };
    }
}
