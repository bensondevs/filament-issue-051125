<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;
use Filament\Support\Icons\Heroicon;

enum PostDisplaySite: string
{
    use EnumExtensions;

    case Genesis = 'genesis';
    case Limitless = 'limitless';
    case Hello = 'hello';

    public static function asColumnColors(): array
    {
        return [
            self::Genesis->getKey() => self::Genesis->getColor(),
            self::Limitless->getKey() => self::Limitless->getColor(),
            self::Hello->getKey() => self::Hello->getColor(),
        ];
    }

    public function getWebsiteUrl(): string
    {
        return match ($this) {
            self::Genesis => config('app.genesis_url'),
            self::Limitless => config('app.limitless_url'),
            self::Hello => config('app.hello_url'),
        };
    }

    public function getIcon(): Heroicon
    {
        return match ($this) {
            self::Genesis => Heroicon::Sparkles,
            self::Limitless => Heroicon::RocketLaunch,
            self::Hello => Heroicon::HandRaised,
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Genesis => 'info',
            self::Limitless => 'danger',
            self::Hello => 'black',
        };
    }

    public function renderFullUrl(string $path): string
    {
        $url = rtrim($this->getWebsiteUrl(), '/');
        $path = trim($path, '/');

        return implode('/', [$url, $path]);
    }

    public function renderPostFullUrl(string $slug): string
    {
        $url = rtrim($this->getWebsiteUrl(), '/');
        $path = trim(config('app.blog_uri_path'), '/');
        $slug = ltrim($slug, '/');

        return implode('/', [$url, $path, $slug]);
    }
}
