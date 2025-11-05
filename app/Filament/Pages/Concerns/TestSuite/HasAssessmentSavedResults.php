<?php

namespace App\Filament\Pages\Concerns\TestSuite;

use App\Models\AssessmentCategory;
use App\Models\AssessmentQuestion;
use App\Models\SavedAssessmentResult;
use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;

trait HasAssessmentSavedResults
{
    protected function getSavedResultsFormState(): array
    {
        return SavedAssessmentResult::query()
            ->orderBy('id', 'desc')
            ->get()
            ->mapWithKeys(
                fn (SavedAssessmentResult $savedAssessmentResult): array => $savedAssessmentResult
                    ->asSimulationQuizResponses(),
            )
            ->all();
    }

    public function assessmentSavedResultsTab(): Tab
    {
        return Tab::make('Assessment saved results')
            ->schema(fn () => $this->assessmentSavedResultsTabSchema());
    }

    protected function assessmentSavedResultsTabSchema(): array
    {
        return [
            Repeater::make('saved_results')
                ->collapsible()
                ->collapsed()
                ->reorderable(false)
                ->addable(false)
                ->itemLabel(fn (?array $state) => $this->getAssessmentSavedResultsRepeaterItemLabel($state))
                ->schema(fn () => $this->getAssessmentSavedResultsRepeaterSchema())
                ->deleteAction(fn (Action $action) => $action
                    ->requiresConfirmation()
                    ->action(function (array $arguments, Repeater $component): void {
                        $state = $component->getItemState($arguments['item']);

                        if (empty($state['id'])) {
                            return;
                        }

                        $record = SavedAssessmentResult::query()->find($state['id']);
                        $record->forceDelete();

                        $this->testSuiteFormState['saved_results'] = $this->getSavedResultsFormState();
                    })),
        ];
    }

    private function getAssessmentSavedResultsRepeaterItemLabel(?array $state): string
    {
        $id = $state['id'] ?? null;
        $savedResult = SavedAssessmentResult::query()->find($id);

        return $savedResult?->getRepeaterItemLabel() ?? '?';
    }

    private function getAssessmentSavedResultsRepeaterSchema(): array
    {
        return [
            Actions::make($this->getAssessmentSavedResultsRepeaterActions()),

            Hidden::make('id'),
            Hidden::make('created_at'),

            ...$this->assessmentQuizQuestionsSchema(collapsed: true, readonly: true),
        ];
    }

    private function getAssessmentSavedResultsRepeaterActions(): array
    {
        return [
            Action::make('Use as simulation')
                ->button()
                ->icon('heroicon-o-play-circle')
                ->action(fn (Get $get) => $this->useSavedResultAsSimulation($get('id'))),
        ];
    }

    protected function useSavedResultAsSimulation(int $savedResultId): void
    {
        $savedResult = SavedAssessmentResult::query()->find($savedResultId);

        foreach ($savedResult->assessment_results as $response) {
            $questionId = $response['question_id'] ?? null;
            $answer = $response['answer'] ?? null;

            if (blank($questionId) || blank($answer)) {
                continue;
            }

            $this->testSuiteFormState[$questionId] = $answer;

            $valueForOther = $response['value_for_other'] ?? null;

            if (filled($valueForOther)) {
                $key = $questionId . AssessmentQuestion::getOtherOptionInputNameSuffix();
                $this->testSuiteFormState[$key] = $valueForOther;
            }
        }

        $this->simulateResults();

        Notification::make()
            ->success()
            ->title('Simulation results have been set to the form')
            ->send();
    }

    protected function assessmentQuizQuestionsSchema(
        bool $collapsed = false,
        bool $readonly = false,
    ): array {
        $asSections = fn (AssessmentCategory $category) => $category->asSectionField(
            $collapsed,
            $readonly,
        );

        return AssessmentCategory::all()->map($asSections)->all();
    }
}
