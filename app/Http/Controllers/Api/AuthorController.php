<?php

namespace App\Http\Controllers\Api;

use App\Enums\PostDisplaySite;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\PostResource;
use App\Http\Resources\UserResource;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthorController extends Controller
{
    public function show(User $author): JsonResource
    {
        UserResource::withoutWrapping();

        return UserResource::make($author);
    }

    public function categories(User $author): JsonResource
    {
        $categories = Category::query()
            ->whereHas(
                'posts',
                fn (Builder $query) => $query->whereHas(
                    'authors',
                    fn (Builder $query) => $query->whereKey($author->getKey()),
                ),
            )
            ->get();

        CategoryResource::withoutWrapping();

        return CategoryResource::collection($categories);
    }

    protected function posts(User $author, PostDisplaySite $site): JsonResource
    {
        $relationships = ['authors.media', 'media'];

        $paginationCollection = Post::query()
            ->with($relationships)
            ->whereHas('authors', fn (Builder $query) => $query->whereKey($author->getKey()))
            ->where('site', $site)
            ->when(
                request()->filled('category'),
                fn (Builder $query) => $query->whereHas(
                    'categories',
                    fn (Builder $query) => $query->where(
                        'categories.slug',
                        request()->string('category')->toString(),
                    ),
                ),
            )
            ->orderBy('created_at', 'desc')
            ->paginate(request()->integer('per_page', 10));

        return PostResource::collection($paginationCollection);
    }

    public function limitlessPosts(User $author): JsonResource
    {
        return $this->posts($author, PostDisplaySite::Limitless);
    }

    public function genesisPosts(User $author): JsonResource
    {
        return $this->posts($author, PostDisplaySite::Genesis);
    }
}
