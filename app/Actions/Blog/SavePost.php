<?php

namespace App\Actions\Blog;

use App\Actions\Blog\Contracts\SavesPost;
use App\Enums\PostDisplaySite;
use App\Models\Post;
use App\Models\RelatedPost;

class SavePost implements SavesPost
{
    public function __invoke(Post $post, array $data): Post
    {
        $post->site = PostDisplaySite::findOrDefault($data['site'] ?? null);
        $post->read_duration = $data['read_duration'] ?? 5;
        $post->title = $data['title'];
        $post->subtitle = $data['subtitle'] ?? $data['title'] ?? '';
        $post->reference_links = $data['reference_links'];
        $post->created_at = $post->updated_at = now();
        $post->keywords = $data['keywords'];
        $post->save();

        $post->relatedPosts()->delete();
        $post->relatedPosts()->saveMany(
            collect($data['related_articles'] ?? [])
                ->filter()
                ->map(
                    fn (string $postId) => new RelatedPost([
                        'related_post_id' => $postId,
                    ]),
                )
                ->all(),
        );

        return $post;
    }
}
