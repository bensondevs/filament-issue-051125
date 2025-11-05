<?php

namespace App\Http\Resources;

use App\Enums\PostBlockType;
use App\Models\Post;
use App\Models\PostBlock;
use App\Models\Setting;
use App\Support\PostMetaTagsGenerator;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Post
 */
class ShowPostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $metaTagsGenerator = PostMetaTagsGenerator::make($this->resource);

        $blocks = $this->blocks->sortBy('sort');

        return array_merge((new PostResource($this->resource))->toArray($request), [
            'last_modified_at' => $this->updated_at->toIso8601String(),
            'subtitle' => $this->subtitle,
            'read_duration' => $this->read_duration,
            'table_of_contents' => $blocks
                ->whereIn('type', PostBlockType::insideTableOfContents())
                ->map(fn (PostBlock $block) => strip_tags($block->content))
                ->all(),
            'blocks' => PostBlockResource::collection($blocks),
            'reference_links' => $this->when(filled($this->reference_links), fn () => e($this->reference_links)),
            'related_posts' => PostResource::collection($metaTagsGenerator->getRelatedPosts()),
            'advertisements' => $this->getAdvertisements(),
        ]);
    }

    protected function getAdvertisements(): array
    {
        $data = [];

        $stickyAdvertisementImage = Setting::getBlogStickyAdvertisementImage();

        if (filled($stickyAdvertisementImage)) {
            $data['sticky'] = [
                'image' => $stickyAdvertisementImage,
                'alt' => Setting::getBlogStickyAdvertisementImageAlt(),
                'href' => Setting::getBlogStickyAdvertisementHref(),
            ];
        }

        $footerAdvertisementImage = Setting::getBlogFooterAdvertisementImage();

        if (filled($footerAdvertisementImage)) {
            $data['footer'] = [
                'image' => $footerAdvertisementImage,
                'alt' => Setting::getBlogFooterAdvertisementImageAlt(),
                'href' => Setting::getBlogFooterAdvertisementHref(),
            ];
        }

        return $data;
    }
}
