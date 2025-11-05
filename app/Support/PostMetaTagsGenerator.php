<?php

namespace App\Support;

use App\Data\Blog\MetaTag;
use App\Enums\PostBlockType;
use App\Models\Post;
use App\Models\RelatedPost;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\URL;

class PostMetaTagsGenerator
{
    public function __construct(protected Post $post) {}

    public static function make(Post $post): static
    {
        return new static($post);
    }

    public function generate(): array
    {
        return collect()
            ->merge($this->generateBaseTags())
            ->merge($this->generateOpenGraphTags())
            ->merge($this->generateTwitterTags())
            ->add($this->generateApplicationJsonLdTag())
            ->map(fn (MetaTag $tag): string => $tag->asHtmlTag())
            ->all();
    }

    public function generateApplicationJsonLdTag(): MetaTag
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $this->getTitle(),
            'description' => $this->getExcerpt(),
            'author' => $this->post->authors
                ->map(fn (User $author) => [
                    '@type' => 'Person',
                    'name' => $author->name,
                ])
                ->all(),
            'datePublished' => optional($this->post->created_at)?->toIso8601String(),
            'dateModified' => optional($this->post->updated_at)?->toIso8601String(),
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $this->getUrl(),
            ],
            '@graph' => [
                [
                    '@type' => 'WebPage',
                    '@id' => $this->getUrl(),
                    'url' => $this->getUrl(),
                    'name' => $this->getTitle(),
                    'isPartOf' => ['@id' => $this->getUrl()],
                    'about' => ['@id' => $this->getUrl()],
                    'datePublished' => $this->post->created_at?->toIso8601String(),
                    'dateModified' => $this->post->updated_at?->toIso8601String(),
                    'description' => $this->getExcerpt(),
                    'inLanguage' => 'en-US',
                    'potentialAction' => [['@type' => 'ReadAction', 'target' => [$this->getUrl()]]],
                ],
                [
                    '@type' => 'Organization',
                    '@id' => $this->post->site->getWebsiteUrl(),
                    'name' => $this->post->site->getName(),
                    'url' => $this->post->site->getWebsiteUrl(),
                    'logo' => [
                        '@type' => 'ImageObject',
                        'inLanguage' => 'en-US',
                        '@id' => $this->post->site->getWebsiteUrl() . '#/schema/logo/image/', // @TODO Prepare
                        'url' => $this->post->site->getWebsiteUrl(), // @TODO Prepare
                        'contentUrl' => $this->post->site->getWebsiteUrl() . '/blogs', // @TODO Prepare
                        'width' => 2048,
                        'height' => 768,
                        'caption' => $this->post->site->getName(), // @TODO Prepare
                    ],
                    'image' => [
                        '@id' => $this->post->site->getWebsiteUrl() . '#/schema/logo/image/',
                    ],
                    'sameAs' => [
                        // @TODO Prepare social links
                    ],
                ],

                // @TODO Prepare for authors backlinks
            ],
        ];

        return new MetaTag(
            type: 'script',
            key: 'type',
            value: 'application/ld+json',
            content: json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
        );
    }

    public function generateBaseTags(): array
    {
        return [
            new MetaTag('meta', 'name', 'description', $this->getExcerpt()),
            new MetaTag('link', 'rel', 'canonical', $this->getUrl()),
            new MetaTag('meta', 'name', 'author', $this->getAuthorNames()),
        ];
    }

    public function generateOpenGraphTags(): array
    {
        $basePostTags = [
            new MetaTag('meta', 'property', 'og:title', $this->getTitle()),
            new MetaTag('meta', 'property', 'og:description', $this->getDescriptionForOpenGraph()),
            new MetaTag('meta', 'property', 'og:type', 'article'),
            new MetaTag('meta', 'property', 'og:url', $this->getUrl()),
            new MetaTag('meta', 'property', 'og:image', $this->getCoverImageUrl()),
        ];

        $relatedPostTags = collect($this->getRelatedPostUrls())
            ->map(fn (string $url) => new MetaTag('meta', 'property', 'og:see_also', $url))
            ->all();

        return array_merge($basePostTags, $relatedPostTags);
    }

    public function generateTwitterTags(): array
    {
        return [
            new MetaTag('meta', 'name', 'twitter:card', 'summary_large_image'),
            new MetaTag('meta', 'name', 'twitter:title', $this->getTitle()),
            new MetaTag('meta', 'name', 'twitter:description', $this->getDescriptionForSocialMedia()),
            new MetaTag('meta', 'name', 'twitter:image', $this->getCoverImageUrl()),
        ];
    }

    public function getTitle(): string
    {
        return $this->post->title;
    }

    public function getCoverImageUrl(): string
    {
        return once(function (): string {
            $url = $this->post->getFirstMediaUrl('cover_image');

            if (blank($url)) {
                $url = Setting::getBlogDefaultBannerImageUrl();
            }

            return URL::to($url);
        });
    }

    public function getAuthorNames(): string
    {
        return $this->post->authors
            ->pluck('name')
            ->implode(', ');
    }

    public function getUrl(): string
    {
        $site = $this->post->site;

        return $site->renderPostFullUrl($this->post->slug);
    }

    public function getFirstParagraphContent(): string
    {
        return once(
            fn (): string => (string) $this->post->blocks
                ->where('type', PostBlockType::Paragraph)
                ->first()
                ?->content,
        );
    }

    public function getExcerpt(): string
    {
        return once(function (): string {
            $text = str($this->getFirstParagraphContent())
                ->stripTags()
                ->squish()
                ->toString();

            $words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);

            if (count($words) <= 50 && mb_strlen($text) <= 300) {
                return $text;
            }

            $excerpt = implode(' ', array_slice($words, 0, 50));

            while (mb_strlen($excerpt) > 300) {
                array_pop($words);
                $excerpt = implode(' ', $words);
            }

            return rtrim($excerpt);
        });
    }

    public function getDescriptionForOpenGraph(): string
    {
        return once(function (): string {
            $text = str($this->getFirstParagraphContent())
                ->stripTags()
                ->squish()
                ->toString();

            if (mb_strlen($text) <= 160) {
                return $text;
            }

            $truncated = mb_substr($text, 0, 160);
            $lastSpace = mb_strrpos($truncated, ' ');
            $safeCutoff = $lastSpace !== false ? $lastSpace : 160;

            return rtrim(mb_substr($truncated, 0, $safeCutoff));
        });
    }

    public function getDescriptionForSocialMedia(): string
    {
        return once(function (): string {
            $text = str($this->getFirstParagraphContent())
                ->stripTags()
                ->squish()
                ->toString();

            $words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);

            if (count($words) <= 200) {
                return $text;
            }

            $excerpt = implode(' ', array_slice($words, 0, 200));

            return rtrim($excerpt);
        });
    }

    public function getRelatedPosts(): Collection
    {
        $relatedPosts = $this->post->relatedPosts;

        if (! $relatedPosts instanceof Collection || $relatedPosts->isEmpty()) {
            $relatedPosts = RelatedPost::query()
                ->whereHas(
                    'relatedPost',
                    fn (Builder $query) => $query->whereKeyNot($this->post->getKey()),
                )
                ->limit(2)
                ->latest('updated_at')
                ->get();
        }

        $byRelatedPostUrl = fn (RelatedPost $relatedPost) => $relatedPost->relatedPost;

        if ($relatedPosts->isNotEmpty()) {
            return $relatedPosts->map($byRelatedPostUrl);
        }

        return Post::query()->whereKeyNot($this->post->getKey())
            ->inRandomOrder()
            ->limit(2)
            ->latest('updated_at')
            ->get();
    }

    public function getRelatedPostUrls(): array
    {
        return $this->getRelatedPosts()
            ->map(fn (Post $post) => $post->getUrl())
            ->all();
    }
}
