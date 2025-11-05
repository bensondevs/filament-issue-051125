<?php

namespace App\Models;

use App\Enums\PostBlockType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class PostBlock extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    public function casts(): array
    {
        return [
            'type' => PostBlockType::class,
        ];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
