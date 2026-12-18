<?php

namespace App\Support\Site;

use App\Services\SettingService;

/**
 * Website text the salon can edit in Admin → Settings (hero, about, policies).
 * Gives back the saved text, or null when it is empty, so the view shows its own built-in text.
 */
class SiteText
{
    // The saved text for this setting, or null when nothing (or only spaces) was saved.
    public static function get(string $key): ?string
    {
        $text = trim((string) setting($key, ''));

        return $text === '' ? null : $text;
    }

    // Like get(), but also null when the saved text is still the default one
    // (the seeder saves the defaults, and the built-in hero title has its own script styling).
    public static function custom(string $key): ?string
    {
        $text = self::get($key);

        return $text === (SettingService::DEFAULTS[$key] ?? null) ? null : $text;
    }
}
