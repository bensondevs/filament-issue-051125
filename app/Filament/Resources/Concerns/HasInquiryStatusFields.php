<?php

namespace App\Filament\Resources\Concerns;

use App\Enums\ActionStatus;
use App\Enums\InductionStage;
use Filament\Actions\BulkAction;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Collection;

trait HasInquiryStatusFields
{
    public static function getInquiryActionStatusFormField(): Select
    {
        return Select::make('action_status')
            ->options(fn (): array => ActionStatus::asSelectOptions())
            ->default(ActionStatus::default())
            ->selectablePlaceholder(false)
            ->required();
    }

    public static function getInquiryInductionStageFormField(): Select
    {
        return Select::make('induction_stage')
            ->options(fn (): array => InductionStage::asSelectOptions())
            ->nullable();
    }

    public static function getInquiryStatusFormGrid(): Grid
    {
        return Grid::make()->schema([
            self::getInquiryActionStatusFormField(),
            self::getInquiryInductionStageFormField(),
        ]);
    }

    public static function getInquiryStatusTableColumns(): array
    {
        return [
            SelectColumn::make('action_status')
                ->options(fn (): array => ActionStatus::asSelectOptions())
                ->selectablePlaceholder(false)
                ->sortable()
                ->toggleable(),
            SelectColumn::make('induction_stage')
                ->options(fn (): array => InductionStage::asSelectOptions())
                ->sortable()
                ->toggleable(),
        ];
    }

    public static function getInquiryStatusTableFilters(): array
    {
        return [
            SelectFilter::make('action_status')
                ->options(fn (): array => ActionStatus::asSelectOptions())
                ->multiple(),
            SelectFilter::make('induction_stage')
                ->options(fn (): array => InductionStage::asSelectOptions())
                ->multiple(),
        ];
    }

    public static function getInquiryStatusTableBulkActions(): array
    {
        return [
            BulkAction::make('bulkSetActionStatuses')
                ->icon('heroicon-o-adjustments-horizontal')
                ->form([self::getInquiryActionStatusFormField()])
                ->action(
                    fn (Collection $records, array $data) => $records->each(
                        fn ($record) => $record
                            ->update([
                                'action_status' => ActionStatus::findOrDefault(
                                    $data['action_status'] ?? null,
                                ),
                            ]),
                    ),
                )
                ->deselectRecordsAfterCompletion(),
            BulkAction::make('bulkSetInductionStages')
                ->icon('heroicon-o-presentation-chart-line')
                ->form([self::getInquiryInductionStageFormField()])
                ->action(
                    fn (Collection $records, array $data) => $records->each(
                        fn ($record) => $record
                            ->update([
                                'induction_stage' => InductionStage::findOrDefault(
                                    $data['induction_stage'] ?? null,
                                ),
                            ]),
                    ),
                )
                ->deselectRecordsAfterCompletion(),
        ];
    }
}
