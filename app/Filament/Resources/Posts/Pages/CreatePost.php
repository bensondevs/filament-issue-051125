<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Actions\Blog\SavePost;
use App\Filament\Resources\Posts\PostResource;
use App\Models\Post;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePost extends CreateRecord
{
    protected static string $resource = PostResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return app(SavePost::class)(
            post: new Post,
            data: $data,
        );
    }
}
