<?php

namespace App\Forms\Components;

use App\Models\User;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;

class UserSelect extends Select
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->allowHtml();

        $this->setupOptions();
    }

    protected function hydrateSelectOptions(?string $search = null): array
    {
        $users = User::query()
            ->when(filled($search), fn (Builder $query): Builder => $query->where(
                'name',
                'like',
                '%' . $search . '%',
            ))
            ->get();

        $mapper = fn (User $user): array => $this->getOptionFromUser($user);

        return $users->mapWithKeys($mapper)->all();
    }

    protected function getOptionFromUser(User $user): array
    {
        $emailSpan = '<span class="font-xs text-gray-500">' . $user->email . '</span>';

        return [$user->getKey() => $user->name . '<br />' . $emailSpan];
    }

    public function setupOptions(): static
    {
        $this->options(fn () => $this->hydrateSelectOptions());
        $this->getSearchResultsUsing(fn (?string $search) => $this->hydrateSelectOptions($search));

        return $this;
    }
}
