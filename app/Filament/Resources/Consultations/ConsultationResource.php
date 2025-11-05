<?php

namespace App\Filament\Resources\Consultations;

use App\Enums\ConsultationStatus;
use App\Filament\Resources\Concerns\HasConsultationFields;
use App\Filament\Resources\Consultations\Pages\CreateConsultation;
use App\Filament\Resources\Consultations\Pages\EditConsultation;
use App\Filament\Resources\Consultations\Pages\ListConsultations;
use App\Models\Consultation;
use Exception;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ConsultationResource extends Resource
{
    use HasConsultationFields;

    protected static ?string $model = Consultation::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static string | \UnitEnum | null $navigationGroup = 'Assessment Quiz';

    public static function form(Schema $schema): Schema
    {
        return $schema->components(self::getConsultationFields());
    }

    /**
     * @throws Exception
     */
    public static function table(Table $table): Table
    {
        return $table
            ->searchable()
            ->defaultGroup('at')
            ->defaultSort('at', 'desc')
            ->columns([
                TextColumn::make('at')
                    ->label('Date')
                    ->dateTime('d M Y / H:i')
                    ->toggleable()
                    ->sortable(),
                TextColumn::make('email')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (?ConsultationStatus $state) => $state?->getName())
                    ->color(fn (?ConsultationStatus $state) => $state?->getColor())
                    ->toggleable(),
            ])
            ->filters([
                Filter::make('at')
                    ->schema([
                        DateTimePicker::make('from'),
                        DateTimePicker::make('until'),
                    ])
                    ->query(
                        fn (Builder $query, array $data): Builder => $query
                            ->when(
                                filled($data['from']),
                                fn (Builder $query, $datetime): Builder => $query
                                    ->whereDate('at', '>=', $datetime),
                            )
                            ->when(
                                filled($data['until']),
                                fn (Builder $query, $datetime): Builder => $query
                                    ->whereDate('at', '<=', $datetime),
                            ),
                    ),
                SelectFilter::make('status')
                    ->options(ConsultationStatus::class)
                    ->multiple(),
            ])
            ->groups([
                Group::make('at')
                    ->label('Date')
                    ->date()
                    ->getTitleFromRecordUsing(fn (Consultation $record) => $record->at->format('d M Y'))
                    ->collapsible(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListConsultations::route('/'),
            'create' => CreateConsultation::route('/create'),
            'edit' => EditConsultation::route('/{record}/edit'),
        ];
    }
}
