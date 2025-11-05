<?php

namespace App\Http\Resources;

use App\Enums\PostBlockType;
use App\Models\PostBlock;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin PostBlock
 */
class PostBlockResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $resource = [
            'type' => $this->type->getKey(),
            'content' => $this->type->shouldStripTags()
                ? strip_tags($this->content)
                : $this->content,
        ];

        if (PostBlockType::Image->is($this->type)) {
            $resource['image'] = [
                'height' => $this->image_height,
                'width' => $this->image_width,
                'alt' => $this->image_alt,
                'title' => $this->image_title,
            ];
        } elseif (PostBlockType::UploadedImage->is($this->type)) {
            $resource['content'] = $content = url($this->getFirstMediaUrl('post_images'));
            $resource['image'] = [
                'content' => $content,
                'height' => $this->image_height,
                'width' => $this->image_width,
                'alt' => $this->image_alt,
                'title' => $this->image_title,
            ];
        }

        return $resource;
    }
}
