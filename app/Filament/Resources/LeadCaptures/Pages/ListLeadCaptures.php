<?php

namespace App\Filament\Resources\LeadCaptures\Pages;

use App\Filament\Resources\LeadCaptures\LeadCaptureResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListLeadCaptures extends ListRecords
{
    protected static string $resource = LeadCaptureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make()
                ->icon('heroicon-o-bars-3'),
            'free_assessment_viewed' => Tab::make('Free assessment viewed')
                ->icon('heroicon-o-document-magnifying-glass')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNotNull('viewed_free_assessment_results_at')),
            'paid_assessment' => Tab::make('Paid assessment purchased')
                ->icon('heroicon-o-currency-dollar')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNotNull('paid_assessment_results')),
            'reviewed' => Tab::make('Reviewed')
                ->icon('heroicon-o-check-circle')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNotNull('review')),
        ];
    }
}
