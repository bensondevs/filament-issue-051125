<?php

namespace App\Actions\Blog\Contracts;

use App\Models\Post;

interface SavesPost
{
    public function __invoke(
        Post $post,
        array $data,
    ): Post;
}
