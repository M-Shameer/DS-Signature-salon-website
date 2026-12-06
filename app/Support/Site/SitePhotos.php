<?php

namespace App\Support\Site;

/**
 * Real photos in public/images/site/photos/ (hero, about, staff, gallery-1 … gallery-12).
 * find('hero') gives the photo if the file exists, otherwise null, and the page shows the
 * gradient placeholder. The WebP copy made by "php artisan site:optimize-photos" is used first.
 * C3: hero/about come from setting(), staff and gallery photos from the models.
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
}
