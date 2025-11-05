<?php

namespace App\Filament\Pages;

use App\Enums\GptModel;
use App\Models\LeadCapture;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Concerns\HasUnsavedDataChangesAlert;
use Filament\Pages\Concerns\InteractsWithFormActions;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Enums\IconSize;
use Filament\Support\Enums\Width;
use OpenAI;
use OpenAI\Exceptions\ErrorException;
use Throwable;

/**
 * @property Schema $form
 */
class Settings extends BaseSettings
{
    use HasUnsavedDataChangesAlert;
    use InteractsWithFormActions;

    public ?array $data = [];

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string | \UnitEnum | null $navigationGroup = 'Core';

    public static function getNavigationLabel(): string
    {
        return 'Settings';
    }

    public function getMaxContentWidth(): Width
    {
        return Width::SevenExtraLarge;
    }

    public function getTitle(): string
    {
        return 'Settings';
    }

    public function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save changes')
                ->submit('data')
                ->keyBindings(['mod+s']),
        ];
    }

    protected function getRedirectUrl(): ?string
    {
        return null;
    }

    public function schema(): array | Closure
    {
        return [
            Tabs::make('Settings')
                ->schema([
                    Tab::make('Blogging')
                        ->icon('heroicon-o-newspaper')
                        ->schema([
                            Section::make('General')
                                ->description('Set the general blog settings.')
                                ->collapsible()
                                ->schema([
                                    FileUpload::make('blog.default_banner_image')
                                        ->label('Default banner image')
                                        ->helperText('The image will be used as the default image for all blog posts banner if not set.')
                                        ->image()
                                        ->imageEditor()
                                        ->imageCropAspectRatio('16:9')
                                        ->imageResizeTargetWidth('1200')
                                        ->imageResizeTargetHeight('630')
                                        ->imageResizeMode('cover')
                                        ->imageResizeUpscale(false)
                                        ->columnSpanFull(),
                                ]),

                            Section::make('Advertisements')
                                ->description('Set the advertisement images for the blog posts.')
                                ->collapsible()
                                ->columns()
                                ->schema([
                                    Section::make('Sticky')
                                        ->description('The sticky advertisement will be displayed at the top of the blog post.')
                                        ->columnSpan(1)
                                        ->columns()
                                        ->schema([
                                            FileUpload::make('blog.sticky_advertisement_image')
                                                ->label('Image')
                                                ->helperText('Use the portrait image format for best quality.')
                                                ->image()
                                                ->imageEditor()
                                                ->columnSpanFull(),
                                            TextInput::make('blog.sticky_advertisement_alt')
                                                ->label('Alt text')
                                                ->placeholder('Advertisement'),
                                            TextInput::make('blog.sticky_advertisement_href')
                                                ->label('URL')
                                                ->placeholder('https://example.com'),
                                        ]),
                                    Section::make('Footer')
                                        ->description('The footer advertisement will be displayed at the bottom of the blog post.')
                                        ->columnSpan(1)
                                        ->columns()
                                        ->schema([
                                            FileUpload::make('blog.footer_advertisement_image')
                                                ->label('Image')
                                                ->helperText('Use the portrait image format for best quality.')
                                                ->image()
                                                ->imageEditor()
                                                ->columnSpanFull(),
                                            TextInput::make('blog.footer_advertisement_alt')
                                                ->label('Alt text')
                                                ->placeholder('Advertisement'),
                                            TextInput::make('blog.footer_advertisement_href')
                                                ->label('URL')
                                                ->placeholder('https://example.com'),
                                        ]),
                                ]),
                        ]),
                    Tab::make('GPT Configurations')
                        ->icon('heroicon-o-chat-bubble-bottom-center-text')
                        ->schema($this->getGptConfigurationsFormSchema()),
                    Tab::make('Spreadsheet')
                        ->icon('heroicon-o-table-cells')
                        ->schema($this->getSpreadsheetFormSchema())
                        ->columns(),
                ]),
        ];
    }

    protected function getGptConfigurationsFormSchema(): array
    {
        $variables = collect(LeadCapture::assessmentFillableFields())
            ->add('assessment_answers_grouped_by_question_category')
            ->map(fn (string $column): string => '[' . $column . ']')
            ->implode(', ');

        return [
            Repeater::make('gpt.agents')
                ->collapsible()
                ->columns(3)
                ->schema([
                    TextInput::make('gpt.agent_label')
                        ->label('Label'),
                    Select::make('gpt.model')
                        ->label('Model')
                        ->selectablePlaceholder(false)
                        ->options(fn (): array => GptModel::asSelectOptions()),
                    TextInput::make('gpt.api_key')
                        ->label('API Key')
                        ->password()
                        ->revealable()
                        ->reactive()
                        ->helperText(function (?string $state): string {
                            if (! filled($state)) {
                                return '';
                            }

                            try {
                                $client = OpenAI::factory()
                                    ->withApiKey($state)
                                    ->make();

                                $client->models()->list();

                                return '✅ API key is valid.';
                            } catch (ErrorException $e) {
                                return '🚫 Invalid API key: ' . $e->getErrorMessage();
                            } catch (Throwable $e) {
                                return '⚠️ Error checking API key.';
                            }
                        }),
                ]),

            Section::make('GPT Free Prompts')
                ->collapsible()
                ->schema([
                    Textarea::make('gpt.free.system_message_prompt')
                        ->rows(8)
                        ->translatable(),
                    Textarea::make('gpt.free.assessment_prompt')
                        ->rows(8)
                        ->helperText('Usable variables are: ' . $variables)
                        ->translatable(),
                ]),

            Section::make('GPT Paid Prompts')
                ->collapsible()
                ->schema([
                    Textarea::make('gpt.paid.system_message_prompt')
                        ->rows(8)
                        ->translatable(),
                    Textarea::make('gpt.paid.assessment_prompt')
                        ->rows(8)
                        ->helperText('Usable variables are: ' . $variables)
                        ->translatable(),
                ]),
        ];
    }

    protected function getSpreadsheetFormSchema(): array
    {
        return [
            Section::make('Assessment questions source')
                ->icon('heroicon-o-document-arrow-down')
                ->description('The spreadsheet configuration where the assessment questions are populated from.')
                ->columns(3)
                ->headerActions([
                    Action::make('connection_status')
                        ->icon('heroicon-o-check-badge')
                        ->iconButton()
                        ->iconSize(IconSize::Large)
                        ->color('success')
                        ->hiddenLabel(),
                ])
                ->schema([
                    TextInput::make('spreadsheet.assessment_questions_spreadsheet_id')
                        ->label('Spreadsheet ID')
                        ->columnSpanFull(),
                    TextInput::make('spreadsheet.assessment_questions_sheet_name')
                        ->label('Sheet name'),
                    TextInput::make('spreadsheet.assessment_questions_range_from')
                        ->label('Cell range from'),
                    TextInput::make('spreadsheet.assessment_questions_range_until')
                        ->label('Cell range until'),
                ]),

            Section::make('Lead capture storing sheet')
                ->icon('heroicon-o-document-text')
                ->description('The spreadsheet configuration where the captured leads are stored.')
                ->columns(3)
                ->schema([
                    TextInput::make('spreadsheet.lead_capture_spreadsheet_id')
                        ->label('Spreadsheet ID')
                        ->columnSpanFull(),
                    TextInput::make('spreadsheet.lead_capture_sheet_name')
                        ->label('Sheet name'),
                    TextInput::make('spreadsheet.lead_capture_range_from')
                        ->label('Cell range from'),
                    TextInput::make('spreadsheet.lead_capture_range_until')
                        ->label('Cell range until'),
                ]),
        ];
    }
}
