<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'hashid' => $this->hashid,
            'name' => $this->name,
            'avatar_url' => $this->getFilamentAvatarUrl(),
            'linkedin' => $this->linkedin,
            'username' => $this->username,
            'github' => $this->when(filled($this->github), [
                'username' => $this->github,
                'url' => $this->getGithubUrl(),
            ]),
            'instagram' => $this->when(filled($this->instagram), [
                'username' => $this->instagram,
                'url' => $this->getInstagramUrl(),
            ]),
            'timezone' => $this->timezone,
            'location' => $this->location,
            'title' => $this->title ?? 'Post-maker',
            'about' => $this->about,
        ];
    }
}
