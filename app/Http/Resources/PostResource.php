<?php

namespace App\Http\Resources;

use App\Models\Post;
use App\Support\PostMetaTagsGenerator;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Post
 */
class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $metaTagsGenerator = PostMetaTagsGenerator::make($this->resource);

        return [
            'title' => $this->title,
            'slug' => $this->slug,
            'cover_image_url' => $metaTagsGenerator->getCoverImageUrl(),
            'authors' => UserResource::collection($this->authors),
            'published_at' => $this->created_at->toIso8601String(),
            'url' => $this->getUrl(),
            'categories' => CategoryResource::collection($this->categories),
        ];
    }
}
