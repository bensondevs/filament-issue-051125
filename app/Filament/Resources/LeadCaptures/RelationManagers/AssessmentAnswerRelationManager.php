<?php

namespace App\Filament\Resources\LeadCaptures\RelationManagers;

use App\Enums\AssessmentQuestionType;
use App\Models\AssessmentAnswer;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AssessmentAnswerRelationManager extends RelationManager
{
    protected static string $relationship = 'assessmentAnswers';

    protected static ?string $recordTitleAttribute = 'Assessment answers';

    public function table(Table $table): Table
    {
        return $table
            ->searchable()
            ->columns([
                TextColumn::make('assessmentQuestion.number')
                    ->label('No.'),
                TextColumn::make('assessmentQuestion.question')
                    ->label('Question')
                    ->formatStateUsing(fn (?string $state) => $state)
                    ->description(fn (AssessmentAnswer $record) => $record->assessmentQuestion->helper_text)
                    ->wrap()
                    ->lineClamp(6)
                    ->toggleable(),
                TextColumn::make('assessmentQuestion.type')
                    ->label('Question type')
                    ->formatStateUsing(fn (?AssessmentQuestionType $state) => $state?->getName())
                    ->toggleable(),
                TextColumn::make('answer')
                    ->getStateUsing(fn (AssessmentAnswer $model) => $model->answer)
                    ->wrap()
                    ->lineClamp(6)
                    ->toggleable(),
            ]);
    }
}
