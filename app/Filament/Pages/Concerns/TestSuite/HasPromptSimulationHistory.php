<?php

namespace App\Filament\Pages\Concerns\TestSuite;

use App\Models\PromptTest;
use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Markdown;
use Illuminate\Support\HtmlString;

trait HasPromptSimulationHistory
{
    protected function refreshSimulatedPromptResultsFormState(): void
    {
        $state = $this->getSimulatedPromptResultsFormState();
        $this->testSuiteFormState['simulated_prompt_results'] = $state;
    }

    protected function simulatedPromptResultsHistoryTabSchema(): array
    {
        return [
            Repeater::make('simulated_prompt_results')
                ->columns(6)
                ->collapsed()
                ->addable(false)
                ->itemLabel(fn (?array $state): string => $this->getPromptSimulationRepeaterItemLabel($state))
                ->schema(fn () => $this->getPromptSimulationRepeaterSchema())
                ->deleteAction(
                    fn (Action $action) => $action
                        ->requiresConfirmation()
                        ->action(function (array $arguments, Repeater $component): void {
                            $state = $component->getItemState($arguments['item']);

                            if (empty($state['id'])) {
                                return;
                            }

                            $record = PromptTest::query()->find($state['id']);
                            $record->forceDelete();

                            $this->refreshSimulatedPromptResultsFormState();
                        })
                ),
        ];
    }

    private function getPromptSimulationRepeaterItemLabel(?array $state): string
    {
        $test = PromptTest::query()->find($state['id'] ?? null);

        if (! $test instanceof PromptTest) {
            return '?';
        }

        return '#' . $test->getKey() . ' - ' . $test->created_at?->format('Y-m-d H:i:s');
    }

    private function getPromptSimulationRepeaterSchema(): array
    {
        return [
            Hidden::make('id'),

            TextInput::make('type')
                ->readOnly()
                ->columnSpan(3),
            TextInput::make('locale')
                ->readOnly()
                ->columnSpan(3),

            Textarea::make('system_message')
                ->rows(5)
                ->columnSpan(2)
                ->readOnly(),
            Textarea::make('prompt')
                ->rows(5)
                ->columnSpan(2)
                ->readOnly(),
            Textarea::make('response')
                ->readOnly()
                ->columnSpan(2)
                ->rows(5)
                ->hintAction(fn (?string $state) => $this->getPromptSimulationResponseVisualiseAction($state)),
        ];
    }

    private function getPromptSimulationResponseVisualiseAction(?string $jsonString): Action
    {
        $response = json_decode(strval($jsonString), true);
        $markdown = $this->renderMarkdownSections($response);

        return Action::make('Visualise')
            ->icon('heroicon-o-eye')
            ->modal()
            ->modalContent(fn () => new HtmlString(Markdown::inline($markdown)))
            ->modalHeading(false)
            ->modalSubmitAction(false)
            ->modalCancelAction(false);
    }

    private function renderMarkdownSections(array $data, int $level = 2): string
    {
        $markdown = '';

        foreach ($data as $key => $value) {
            // Use title/narrative if available
            if (is_array($value) && isset($value['title'], $value['narrative'])) {
                $markdown .= ($markdown ? "\n\n" : '') . ' **' . $value['title'] . '**' . "\n\n";
                $markdown .= $value['narrative'];

                continue;
            }

            // Use the key as fallback heading
            $title = is_string($key)
                ? ucfirst(str_replace('_', ' ', preg_replace('/^section_/', '', $key)))
                : null;

            if ($title) {
                $markdown .= ($markdown ? "\n\n" : '') . ' **' . $title . '**' . "\n\n";
            }

            if (is_array($value)) {
                $markdown .= $this->renderMarkdownSections($value, $level + 1);
            } else {
                $markdown .= $value;
            }
        }

        return $markdown;
    }

    public function promptSimulationHistoryTab(): Tab
    {
        return Tab::make('Prompt simulation history')
            ->visible(fn () => PromptTest::query()->exists())
            ->schema(fn () => $this->simulatedPromptResultsHistoryTabSchema());
    }
}
