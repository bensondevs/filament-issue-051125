<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Enums\PostDisplaySite;
use App\Filament\Resources\Posts\PostResource;
use App\Models\Post;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ListPosts extends ListRecords
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $postCounts = Post::query()
            ->select('site', DB::raw('COUNT(*) as count'))
            ->groupBy('site')
            ->pluck('count', 'site');

        if ($postCounts->keys()->count() < 2) {
            return [];
        }

        $tabs = collect(PostDisplaySite::cases())->mapWithKeys(fn (PostDisplaySite $site): array => [
            $site->getKey() => Tab::make()
                ->icon($site->getIcon())
                ->badge($count = $postCounts->get($site->getKey(), 0))
                ->badgeColor($site->getColor())
                ->modifyQueryUsing(fn (Builder $query) => $query->where('site', $site->getKey()))
                ->visible($count),
        ]);

        return [
            'all' => Tab::make()
                ->icon(Heroicon::Bars3)
                ->badge($postCounts->sum())
                ->badgeColor('gray'),
            ...$tabs->all(),
        ];
    }
}
