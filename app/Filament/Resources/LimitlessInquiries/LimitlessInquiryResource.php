<?php

namespace App\Filament\Resources\LimitlessInquiries;

use App\Enums\InquirySource;
use App\Filament\Resources\Concerns\HasInquiryCustomFields;
use App\Filament\Resources\Concerns\HasInquiryStatusFields;
use App\Filament\Resources\LimitlessInquiries\Pages\CreateLimitlessInquiry;
use App\Filament\Resources\LimitlessInquiries\Pages\EditLimitlessInquiry;
use App\Filament\Resources\LimitlessInquiries\Pages\ListLimitlessInquiries;
use App\Models\LimitlessInquiry;
use Carbon\CarbonInterface;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LimitlessInquiryResource extends Resource
{
    use HasInquiryCustomFields;
    use HasInquiryStatusFields;

    protected static ?string $model = LimitlessInquiry::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-rocket-launch';

    protected static string | \UnitEnum | null $navigationGroup = 'Inquiries';

    protected static function getCustomFieldResource(): InquirySource
    {
        return InquirySource::Limitless;
    }

    public static function form(Schema $schema): Schema
    {
        $components = self::getInquiryFormFields();
        $components[] = self::getInquiryStatusFormGrid();

        return $schema->components($components);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->searchable()
            ->reorderable()
            ->columns([
                TextColumn::make('created_at')
                    ->label('Submitted on')
                    ->formatStateUsing(fn (?CarbonInterface $state) => $state?->format('d M Y'))
                    ->description(fn (?CarbonInterface $state) => $state?->format('H:i:s'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                ...self::getInquiryStatusTableColumns(),
                ...self::getInquiryCustomColumns(),
            ])
            ->filters([
                Filter::make('created_at')
                    ->schema([
                        DateTimePicker::make('created_from')
                            ->label('Submitted after'),
                        DateTimePicker::make('created_until')
                            ->label('Submitted before'),
                    ])
                    ->query(
                        fn (Builder $query, array $data): Builder => $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->where(
                                    'created_at',
                                    '>=',
                                    $date,
                                ),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->where(
                                    'created_at',
                                    '<=',
                                    $date,
                                ),
                            ),
                    ),
                ...self::getInquiryStatusTableFilters(),
                ...self::getInquiryCustomFilters(),
            ])
            ->recordActions(ActionGroup::make([
                EditAction::make(),
                DeleteAction::make(),
            ]))
            ->toolbarActions([
                BulkActionGroup::make([
                    ...self::getInquiryStatusTableBulkActions(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLimitlessInquiries::route('/'),
            'create' => CreateLimitlessInquiry::route('/create'),
            'edit' => EditLimitlessInquiry::route('/{record}/edit'),
        ];
    }
}
