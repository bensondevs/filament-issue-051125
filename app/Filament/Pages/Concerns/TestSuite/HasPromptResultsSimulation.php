<?php

namespace App\Filament\Pages\Concerns\TestSuite;

use App\Models\PromptTest;
use App\Models\Setting;
use App\Services\OpenAI\ChatGptService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Mail\Markdown;
use Illuminate\Support\HtmlString;

trait HasPromptResultsSimulation
{
    protected function getSimulatedPromptResultsFormState(): array
    {
        return PromptTest::query()
            ->orderBy('id', 'desc')
            ->get()
            ->mapWithKeys(
                fn (PromptTest $promptTest): array => [
                    $promptTest->getKey() => [
                        'id' => $promptTest->getKey(),
                        'type' => $promptTest->type,
                        'locale' => $promptTest->locale,
                        'system_message' => $promptTest->system_message,
                        'prompt' => $promptTest->prompt,
                        'response' => $promptTest->response,
                    ],
                ],
            )
            ->all();
    }

    public function promptResultsSimulationTab(): Tab
    {
        return Tab::make('Simulated prompt result')
            ->columns()
            ->dehydrated(false)
            ->schema(fn () => $this->simulatedPromptResultsTabSchema());
    }

    protected function simulatedPromptResultsTabSchema(): array
    {
        return [
            Actions::make($this->getSimulatedPromptResultsActions())
                ->columnSpanFull(),

            Textarea::make('free_assessment_prompt_en')
                ->rows(20)
                ->readOnly()
                ->label('Free assessment prompt (English)'),

            Textarea::make('paid_assessment_prompt_en')
                ->rows(20)
                ->readOnly()
                ->label('Paid assessment prompt (English)'),

            Textarea::make('free_assessment_prompt_id')
                ->rows(20)
                ->readOnly()
                ->label('Free assessment prompt (Indonesian)'),

            Textarea::make('paid_assessment_prompt_id')
                ->rows(20)
                ->readOnly()
                ->label('Paid assessment prompt (Indonesian)'),
        ];
    }

    private function getSimulatedPromptResultsActions(): array
    {
        return [
            Action::make('prompt_all')
                ->label('Test all prompts')
                ->button()
                ->icon('heroicon-o-sparkles')
                ->color('success')
                ->disabled(
                    fn () => blank($this->{$this->getFormStatePath()}['free_assessment_prompt_en'] ?? null) &&
                    blank($this->{$this->getFormStatePath()}['free_assessment_prompt_id'] ?? null) &&
                    blank($this->{$this->getFormStatePath()}['paid_assessment_prompt_en'] ?? null) &&
                    blank($this->{$this->getFormStatePath()}['paid_assessment_prompt_id'] ?? null))
                ->action(function (): void {
                    $state = $this->{$this->getFormStatePath()};

                    if (isset($state['free_assessment_prompt_en'])) {
                        $this->simulatePrompt();
                    }

                    if (isset($state['free_assessment_prompt_id'])) {
                        $this->simulatePrompt('free', 'id');
                    }

                    if (isset($state['paid_assessment_prompt_en'])) {
                        $this->simulatePrompt('paid');
                    }

                    if (isset($state['paid_assessment_prompt_id'])) {
                        $this->simulatePrompt('paid', 'id');
                    }
                }),
            Action::make('prompt_free_en')
                ->label('Test free prompt (English)')
                ->button()
                ->icon('heroicon-o-globe-alt')
                ->color('info')
                ->disabled(fn () => blank($this->{$this->getFormStatePath()}['free_assessment_prompt_en'] ?? null))
                ->action(fn () => $this->simulatePrompt()),
            Action::make('prompt_free_id')
                ->label('Test free prompt (Indonesian)')
                ->button()
                ->icon('heroicon-o-globe-alt')
                ->color('info')
                ->disabled(fn () => blank($this->{$this->getFormStatePath()}['free_assessment_prompt_id'] ?? null))
                ->action(fn () => $this->simulatePrompt('free', 'id')),
            Action::make('prompt_paid_en')
                ->label('Test paid prompt (English)')
                ->button()
                ->icon('heroicon-o-currency-dollar')
                ->color('danger')
                ->disabled(fn () => blank($this->{$this->getFormStatePath()}['paid_assessment_prompt_en'] ?? null))
                ->action(fn () => $this->simulatePrompt('paid')),
            Action::make('prompt_paid_id')
                ->label('Test paid prompt (Indonesian)')
                ->button()
                ->icon('heroicon-o-currency-dollar')
                ->color('danger')
                ->disabled(fn () => blank($this->{$this->getFormStatePath()}['paid_assessment_prompt_id'] ?? null))
                ->action(fn () => $this->simulatePrompt('paid', 'id')),
        ];
    }

    protected function simulatePrompt(string $type = 'free', string $locale = 'en'): HtmlString
    {
        $markdownParser = fn (string $parseable) => Markdown::parse(nl2br($parseable));

        $systemMessage = Setting::get('gpt.' . $type . '.system_message_prompt.' . $locale);
        $prompt = $this->{$this->getFormStatePath()}[$type . '_assessment_prompt_' . $locale];

        $response = ChatGptService::make($systemMessage)->create($prompt);

        $promptTest = new PromptTest;
        $promptTest->system_message = $systemMessage;
        $promptTest->prompt = $prompt;
        $promptTest->response = $response;
        $promptTest->type = $type;
        $promptTest->locale = $locale;
        $promptTest->save();

        if (method_exists($this, 'refreshSimulatedPromptResultsFormState')) {
            $this->refreshSimulatedPromptResultsFormState();
        }

        $this->dispatch('$refresh');

        Notification::make()
            ->success()
            ->title('New result has been added to the history')
            ->send();

        return $markdownParser($response);
    }
}
