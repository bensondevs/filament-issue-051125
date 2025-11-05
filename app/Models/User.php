<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Concerns\HasHashId;
use App\Support\AvatarUrlGenerator;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @property ?string $location
 * @property ?string $timezone
 */
class User extends Authenticatable implements FilamentUser, HasAvatar, HasMedia
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasHashId;
    use InteractsWithMedia;
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'location',
        'timezone',
        'instagram',
        'github',
        'linkedin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function getFilamentAvatarUrl(): ?string
    {
        $avatarUrl = $this->getFirstMediaUrl('avatar');

        return filled($avatarUrl)
            ? url($avatarUrl)
            : AvatarUrlGenerator::fromName($this->name);
    }

    public function isUltimateAdmin(): bool
    {
        return in_array($this->email, [
            'benson@exclolab.com',
            'loren@exclolab.com',
        ]);
    }

    public function getGithubUrl(): ?string
    {
        if (blank($this->github)) {
            return '';
        }

        return 'https://www.github.com/' . $this->github;
    }

    public function getInstagramUrl(): ?string
    {
        if (blank($this->instagram)) {
            return '';
        }

        return 'https://www.instagram.com/' . $this->instagram;
    }
}
