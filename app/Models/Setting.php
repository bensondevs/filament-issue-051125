<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    protected $casts = [
        'value' => 'json',
    ];

    public static function get(string $key = '*', mixed $default = null): mixed
    {
        $settings = cache()->rememberForever(config('settings.cache_key'), function () {
            $settings = [];

            Setting::all()->each(function ($setting) use (&$settings) {
                data_set($settings, $setting->key, $setting->value);
            });

            return $settings;
        });

        if ($key === '*') {
            return $settings;
        }

        return data_get($settings, $key, $default);
    }

    public static function set(string $key, mixed $value): mixed
    {
        $setting = self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        cache()->forget(config('settings.cache_key'));

        return $setting->value;
    }

    public function getTable(): string
    {
        return config('settings.database_table_name', 'settings');
    }

    public static function gptFreeAssessmentPrompt(string $locale = 'en'): ?string
    {
        $key = 'gpt.free.assessment_prompt.' . $locale;

        return self::get($key);
    }

    public static function gptPaidAssessmentPrompt(string $locale = 'en'): ?string
    {
        $key = 'gpt.paid.assessment_prompt.' . $locale;

        return self::get($key);
    }

    public static function getBlogDefaultBannerImageUrl(): ?string
    {
        $key = 'blog.default_banner_image';

        $fileName = self::get($key);

        if (blank($fileName)) {
            return config('app.blog_default_image_fallback');
        }

        return Storage::url($fileName);
    }

    public static function getBlogStickyAdvertisementImage(): ?string
    {
        $key = 'blog.sticky_advertisement_image';

        $fileName = self::get($key);

        if (blank($fileName)) {
            return null;
        }

        return url(Storage::url($fileName));
    }

    public static function getBlogStickyAdvertisementImageAlt(): ?string
    {
        $key = 'blog.sticky_advertisement_alt';

        return self::get($key);
    }

    public static function getBlogStickyAdvertisementHref(): ?string
    {
        $key = 'blog.sticky_advertisement_href';

        return self::get($key);
    }

    public static function getBlogFooterAdvertisementImage(): ?string
    {
        $key = 'blog.footer_advertisement_image';

        $fileName = self::get($key);

        if (blank($fileName)) {
            return null;
        }

        return url(Storage::url($fileName));
    }

    public static function getBlogFooterAdvertisementImageAlt(): ?string
    {
        $key = 'blog.footer_advertisement_alt';

        return self::get($key);
    }

    public static function getBlogFooterAdvertisementHref(): ?string
    {
        $key = 'blog.footer_advertisement_href';

        return self::get($key);
    }
}
