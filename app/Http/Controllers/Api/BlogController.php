<?php

namespace App\Http\Controllers\Api;

use App\Enums\PostDisplaySite;
use App\Http\Controllers\Api\Concerns\ReturnsJsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Http\Resources\ShowPostResource;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;

class BlogController extends Controller
{
    use ReturnsJsonResponse;

    protected function posts(PostDisplaySite $site, int $latestPostCount = 2): array
    {
        $relationships = ['authors.media', 'media'];

        $latestPosts = Post::query()->latest()
            ->with($relationships)
            ->take($latestPostCount)
            ->orderBy('created_at', 'desc')
            ->get();

        $paginationCollection = Post::query()
            ->with($relationships)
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
                fn (Builder $query) => $query->whereNotIn(
                    'posts.id',
                    $latestPosts->pluck('id')->all(),
                ),
            )
            ->orderBy('created_at', 'desc')
            ->paginate(request()->integer('per_page', 10));

        return [
            'latest_posts' => PostResource::collection($latestPosts),
            'posts' => PostResource::collection($paginationCollection),
            'pagination' => [
                'current_page' => $paginationCollection->currentPage(),
                'per_page' => $paginationCollection->perPage(),
                'total' => $paginationCollection->total(),
                'last_page' => $paginationCollection->lastPage(),
            ],
        ];
    }

    public function categories(): JsonResponse
    {
        return response()->json(
            Category::query()
                ->has('posts')
                ->withCount('posts')
                ->get()
                ->map(fn (Category $category) => [
                    'name' => ucfirst($category->name),
                    'slug' => $category->slug,
                    'posts_count' => $category->posts_count,
                ]),
        );
    }

    public function genesisPosts(): JsonResponse
    {
        return response()->json($this->posts(PostDisplaySite::Genesis));
    }

    public function limitlessPosts(): JsonResponse
    {
        return response()->json($this->posts(PostDisplaySite::Limitless));
    }

    public function show(Post $post): JsonResponse
    {
        $post->load(['authors.media', 'media', 'blocks.media']);

        $resource = new ShowPostResource($post);

        return $this->responseJsonOk($resource);
    }
}
