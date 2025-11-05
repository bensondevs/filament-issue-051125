<?php

namespace App\Filament\Resources\AssessmentQuestions\RelationManagers;

use App\Models\AssessmentQuestionOption;
use App\Models\Spectrum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Table;

class OptionRelationManager extends RelationManager
{
    protected static string $relationship = 'options';

    protected static ?string $recordTitleAttribute = 'Answer options';

    public function getTableHeaderActions(): array
    {
        return [
            Action::make('add_options')
                ->slideOver()
                ->closeModalByClickingAway(false)
                ->icon('heroicon-o-plus')
                ->schema([
                    Repeater::make('options')
                        ->schema([
                            TextInput::make('key'),
                            TextInput::make('text'),
                        ]),
                ])
                ->action(function (Schema $schema): void {
                    $inputOptions = $schema->getState()['options'] ?? [];

                    foreach ($inputOptions as $inputOption) {
                        $option = new AssessmentQuestionOption;
                        $option->question()->associate($this->ownerRecord);
                        $option->key = $inputOption['key'] ?? '';
                        $option->text = $inputOption['text'] ?? '';
                        $option->save();
                    }
                }),

            Action::make('add_spectrum')
                ->slideOver()
                ->mountUsing(
                    fn (Schema $schema) => $schema->fill([
                        'spectra' => Spectrum::query()
                            ->get()
                            ->map(fn (Spectrum $spectrum) => [
                                'id' => $spectrum->getKey(),
                                'name' => $spectrum->name,
                                'description' => $spectrum->description,
                                'order' => $spectrum->order,
                            ])
                            ->all(),
                    ]),
                )
                ->icon('heroicon-o-table-cells')
                ->closeModalByClickingAway(false)
                ->schema([
                    Repeater::make('spectra')
                        ->orderColumn('order')
                        ->schema([
                            Hidden::make('id'),
                            TextInput::make('name'),
                            Textarea::make('description'),
                        ]),
                ])
                ->action(function (Schema $schema): void {
                    $inputSpectra = $schema->getState()['spectra'] ?? [];

                    foreach ($inputSpectra as $index => $inputSpectrum) {
                        $spectrum = isset($inputSpectrum['id'])
                            ? Spectrum::query()->find($inputSpectrum['id'])
                            : new Spectrum;
                        $spectrum->name = $inputSpectrum['name'] ?? '';
                        $spectrum->description = $inputSpectrum['description'] ?? '';
                        $spectrum->order = ($index + 1);
                        $spectrum->save();
                    }
                }),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->searchable()
            ->reorderable('order')
            ->headerActions($this->getTableHeaderActions())
            ->columns([
                TextInputColumn::make('key')
                    ->width('100px')
                    ->grow(false),
                TextInputColumn::make('text'),

                ...$this->getSpectrumColumns(),
            ])
            ->recordActions([
                DeleteAction::make(),
            ]);
    }

    protected function getSpectrumColumns(): array
    {
        return Spectrum::query()->get()
            ->sortBy('order')
            ->map(
                fn (Spectrum $spectrum): TextInputColumn => TextInputColumn::make($spectrum->getTableColumnKey())
                    ->label($spectrum->name)
                    ->type('number')
                    ->sortable()
                    ->getStateUsing(fn (AssessmentQuestionOption $option) => $option->getSpectrumValue($spectrum))
                    ->width('100px')
                    ->updateStateUsing(function (AssessmentQuestionOption $option, $state) use ($spectrum) {
                        $option->values()
                            ->whereBelongsTo($spectrum, 'spectrum')
                            ->updateOrCreate([
                                'spectrum_id' => $spectrum->getKey(),
                                'question_option_id' => $option->getKey(),
                                'value' => $state,
                            ]);
                    }),
            )
            ->all();
    }
}
