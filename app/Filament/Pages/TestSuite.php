<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\TestSuite\HasAssessmentSavedResults;
use App\Filament\Pages\Concerns\TestSuite\HasPromptResultsSimulation;
use App\Filament\Pages\Concerns\TestSuite\HasPromptSimulationHistory;
use App\Models\AssessmentQuestion;
use App\Models\SavedAssessmentResult;
use App\Models\Setting;
use App\Support\PromptGenerator;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;

/**
 * @property Schema $form
 */
class TestSuite extends Page implements HasSchemas
{
    use HasAssessmentSavedResults;
    use HasPromptResultsSimulation;
    use HasPromptSimulationHistory;
    use InteractsWithSchemas;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected string $view = 'filament.pages.test-suite';

    protected static string | \UnitEnum | null $navigationGroup = 'Core';

    public ?array $testSuiteFormState = [];

    public function mount(): void
    {
        $this->form->fill([
            'free_assessment_prompt_en' => Setting::gptFreeAssessmentPrompt(),
            'free_assessment_prompt_id' => Setting::gptFreeAssessmentPrompt('id'),
            'paid_assessment_prompt_en' => Setting::gptPaidAssessmentPrompt(),
            'paid_assessment_prompt_id' => Setting::gptPaidAssessmentPrompt('id'),
            'saved_results' => $this->getSavedResultsFormState(),
            'simulated_prompt_results' => $this->getSimulatedPromptResultsFormState(),
        ]);
    }

    public function getFormStatePath(): string
    {
        return 'testSuiteFormState';
    }

    protected function getAssessmentResponsesFromFormState(): array
    {
        $state = $this->{$this->getFormStatePath()};

        return collect($state)
            ->filter(fn (mixed $value, string $key): bool => AssessmentQuestion::query()->find($key) instanceof AssessmentQuestion)
            ->filter(fn (mixed $value, string $key): bool => filled($value) && ! str($key)->contains('value_for_other'))
            ->map(function (mixed $value, string $key) use ($state): array {
                $question = AssessmentQuestion::query()->find($key);

                return match (true) {
                    $question->typeIsRadioMultipleChoice() => [
                        'question_id' => $key,
                        'id' => $value,
                        'answer' => $value,
                        'value_for_other' => $state[$question->getOtherOptionInputName()] ?? null,
                    ],
                    $question->typeIsCheckboxMultipleSelect() => [
                        'question_id' => $key,
                        'answer' => $value,
                        'value_for_other' => $state[$question->getOtherOptionInputName()] ?? null,
                    ],
                    default => [
                        'question_id' => $key,
                        'answer' => $value,
                    ],
                };
            })
            ->values()
            ->all();
    }

    protected function simulateResults(): void
    {
        $generator = PromptGenerator::makeFromAssessmentResponse(
            $this->getAssessmentResponsesFromFormState(),
        );

        $formStatePath = &$this->{$this->getFormStatePath()};
        $formStatePath['free_assessment_prompt_en'] = $generator->getGptFreePrompt();
        $formStatePath['free_assessment_prompt_id'] = $generator->getGptFreePrompt('id');
        $formStatePath['paid_assessment_prompt_en'] = $generator->getGptPaidPrompt();
        $formStatePath['paid_assessment_prompt_id'] = $generator->getGptPaidPrompt('id');

        Notification::make()
            ->success()
            ->title('Simulation results have been generated')
            ->send();
    }

    protected function assessmentQuizTabSchema(): array
    {
        $questions = $this->assessmentQuizQuestionsSchema();
        $questions[] = Actions::make([
            Action::make('Simulate')
                ->button()
                ->action(fn () => $this->simulateResults()),

            Action::make('Save')
                ->button()
                ->action(function (): void {
                    $savedResult = new SavedAssessmentResult;
                    $savedResult->assessment_results = $this->getAssessmentResponsesFromFormState();
                    $savedResult->save();

                    $this->testSuiteFormState['saved_results'] = $this->getSavedResultsFormState();

                    Notification::make()
                        ->success()
                        ->title('Assessment results have been saved')
                        ->send();
                }),
        ]);

        return $questions;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make()
                ->tabs([
                    Tab::make('Assessment quiz')
                        ->schema(fn () => $this->assessmentQuizTabSchema()),

                    $this->assessmentSavedResultsTab(),

                    $this->promptResultsSimulationTab(),

                    $this->promptSimulationHistoryTab(),
                ]),
        ]);
    }
}
