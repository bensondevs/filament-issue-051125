<?php

namespace App\Filament\Resources\AssessmentQuestions;

use App\Enums\AssessmentQuestionType;
use App\Filament\Resources\AssessmentQuestions\Pages\CreateAssessmentQuestion;
use App\Filament\Resources\AssessmentQuestions\Pages\EditAssessmentQuestion;
use App\Filament\Resources\AssessmentQuestions\Pages\ListAssessmentQuestions;
use App\Filament\Resources\AssessmentQuestions\RelationManagers\OptionRelationManager;
use App\Models\AssessmentQuestion;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AssessmentQuestionResource extends Resource
{
    protected static ?string $model = AssessmentQuestion::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static string | \UnitEnum | null $navigationGroup = 'Assessment Quiz';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->schema([
                        TextInput::make('code'),
                        TextInput::make('number'),
                        Select::make('type')
                            ->options(fn () => AssessmentQuestionType::asSelectOptions())
                            ->reactive(),
                    ]),
                TextInput::make('question')
                    ->columnSpanFull()
                    ->translatable(),
                Textarea::make('helper_text')
                    ->columnSpanFull()
                    ->rows(3)
                    ->translatable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->searchable()
            ->columns([
                TextColumn::make('code')
                    ->searchable()
                    ->toggleable()
                    ->sortable(),
                TextColumn::make('english_question')
                    ->getStateUsing(fn (AssessmentQuestion $record) => $record->getTranslation('question', 'en'))
                    ->description(fn (AssessmentQuestion $record) => $record->getTranslation('helper_text', 'en'))
                    ->toggleable()
                    ->sortable()
                    ->searchable(),
                TextColumn::make('indonesian_question')
                    ->getStateUsing(fn (AssessmentQuestion $record) => $record->getTranslation('question', 'id'))
                    ->description(fn (AssessmentQuestion $record) => $record->getTranslation('helper_text', 'id'))
                    ->toggleable()
                    ->sortable()
                    ->searchable(),
                TextColumn::make('type')
                    ->toggleable()
                    ->sortable()
                    ->formatStateUsing(fn (?AssessmentQuestionType $state) => $state?->getName()),
                TextColumn::make('filled_lead_capture_field')
                    ->sortable()
                    ->toggleable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            OptionRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssessmentQuestions::route('/'),
            'create' => CreateAssessmentQuestion::route('/create'),
            'edit' => EditAssessmentQuestion::route('/{record}/edit'),
        ];
    }
}
