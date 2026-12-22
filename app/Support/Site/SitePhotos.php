<?php

namespace App\Support\Site;

use Illuminate\Support\Facades\Storage;

/**
 * Real photos in public/images/site/photos/ (hero, about, staff, gallery-1 … gallery-12).
 * find('hero') gives the photo if the file exists, otherwise null, and the page shows the
 * gradient placeholder. The WebP copy made by "php artisan site:optimize-photos" is used first.
 * Images uploaded in the admin panel (hero, about, logo, badge, gallery) win over these files.
 */
class SitePhotos
{
    // Folder inside public/ where the photos live (config/salon.php; tests use their own folder).
    public static function folder(): string
    {
        return config('salon.photos_folder');
    }

    // Smallest file first: WebP (made by the command), then the original.
    private const EXTENSIONS = ['webp', 'jpg', 'jpeg', 'png'];

    // The photo as {url, width, height}, or null when there is no such file.
    // width/height are the real pixel sizes, so the browser keeps the space free (no layout shift).
    public static function find(string $name): ?object
    {
        foreach (self::EXTENSIONS as $extension) {
            $file = self::folder().'/'.$name.'.'.$extension;
            $path = public_path($file);

            if (! is_file($path)) {
                continue;
            }

            $size = getimagesize($path);

            // Not a readable picture: treat it as missing.
            if ($size === false) {
                continue;
            }

            return (object) [
                'url' => asset($file),
                'width' => $size[0],
                'height' => $size[1],
            ];
        }

        return null;
    }

    // A file on the public disk (storage/app/public, where the admin panel saves uploads)
    // as {url, width, height}, or null when the path is empty or the file is missing/broken.
    public static function fromStorage(?string $path): ?object
    {
        $disk = Storage::disk('public');

        if (! $path || ! $disk->exists($path)) {
            return null;
        }

        $size = getimagesize($disk->path($path));

        if ($size === false) {
            return null;
        }

        return (object) [
            'url' => $disk->url($path),
            'width' => $size[0],
            'height' => $size[1],
        ];
    }

    // Hero/about photo: the image uploaded in Admin → Settings first, otherwise the website's own file.
    public static function fromSetting(string $settingKey, string $fallbackName): ?object
    {
        return self::fromStorage(setting($settingKey)) ?? self::find($fallbackName);
    }

    // Full logo: uploaded in Admin → Settings (setting 'logo'), otherwise the official logo file.
    public static function logoUrl(): string
    {
        return self::fromStorage(setting('logo'))?->url ?? asset('images/site/logo-official.webp');
    }

    // Round badge: uploaded in Admin → Settings (setting 'logo_badge'), otherwise the badge file.
    public static function badgeUrl(): string
    {
        return self::fromStorage(setting('logo_badge'))?->url ?? asset('images/site/logo-badge.png');
    }
}
