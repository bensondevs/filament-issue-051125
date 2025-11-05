<?php

namespace App\Models;

use App\Enums\PostDisplaySite;
use App\Models\Concerns\HasHashId;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

/**
 * @property string $title
 * @property string $slug
 * @property Collection<int, Category> $categories
 * @property Collection<int, User> $authors
 * @property Collection<int, Tag> $tags
 * @property CarbonInterface $created_at
 */
class Post extends Model implements HasMedia
{
    use HasFactory;
    use HasHashId;
    use HasSlug;
    use InteractsWithMedia;

    protected $fillable = [
        'site',
        'read_duration',
        // @TODO Continue the rest of the fields
    ];

    public function casts(): array
    {
        return [
            'site' => PostDisplaySite::class,
            'read_duration' => 'integer',
        ];
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(PostBlock::class)->with('media');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            Category::class,
            PostCategory::class,
        );
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            PostAuthor::class,
        );
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(
            Tag::class,
            PostTag::class,
        );
    }

    public function relatedPosts(): HasMany
    {
        return $this->hasMany(RelatedPost::class, 'post_id');
    }

    public function asSelectOption(): string
    {
        $content = '[' . $this->site->getLabel() . '] <b>' . $this->title . '</b><br />';
        $content .= 'On: ' . $this->created_at->format('d M Y') . '<br />';

        if ($this->authors->isNotEmpty()) {
            $content .= '<span class="text-gray-50">Authored by: '
                . $this->authors->pluck('name')->implode(', ')
                . '</span>';
        }

        return $content;
    }

    public function getUrl(): string
    {
        return $this->site->renderPostFullUrl($this->slug);
    }
}
