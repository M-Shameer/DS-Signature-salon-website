<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Makes images smaller with PHP's GD library (no extra package): at most 1600 px wide, saved as WebP.
 * Used by the admin image uploads and by the site:optimize-photos command.
 */
class ImageOptimizer
{
    // The widest an admin upload needs to be on screen.
    public const MAX_WIDTH = 1600;

    // WebP quality 0–100: 80 looks the same to the eye and is much smaller.
    public const QUALITY = 80;

    // Save an uploaded image on the public disk as a small WebP and return its path ("services/abc.webp").
    // If GD/WebP is missing or the file can't be read, the original file is stored unchanged.
    public function store(UploadedFile $file, string $folder): string
    {
        $image = self::available() ? self::load((string) file_get_contents($file->getRealPath())) : null;

        if ($image === null) {
            return $file->store($folder, 'public');
        }

        $path = trim($folder, '/').'/'.bin2hex(random_bytes(20)).'.webp';
        $saved = Storage::disk('public')->put($path, self::encode(self::shrink($image, self::MAX_WIDTH)));

        return $saved ? $path : $file->store($folder, 'public');
    }

    // Convert one file on disk to a WebP file. Returns the new width, or null if it could not be read.
    public static function convertFile(string $source, string $target, int $maxWidth): ?int
    {
        $image = self::load((string) file_get_contents($source));

        if ($image === null) {
            return null;
        }

        $image = self::shrink($image, $maxWidth);
        imagewebp($image, $target, self::QUALITY);

        return imagesx($image);
    }

    // True when this PHP can make WebP files.
    public static function available(): bool
    {
        return function_exists('imagewebp') && function_exists('imagecreatefromstring');
    }

    // Open JPG, PNG or WebP from its bytes; keep see-through PNG areas.
    private static function load(string $bytes): ?GdImage
    {
        $image = @imagecreatefromstring($bytes);

        if ($image === false) {
            return null;
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, false);
        imagesavealpha($image, true);

        return $image;
    }

    // Keep the shape: scale only the width, the height follows (-1).
    private static function shrink(GdImage $image, int $maxWidth): GdImage
    {
        return imagesx($image) > $maxWidth ? imagescale($image, $maxWidth, -1, IMG_BICUBIC) : $image;
    }

    // The WebP bytes of an image.
    private static function encode(GdImage $image): string
    {
        ob_start();
        imagewebp($image, null, self::QUALITY);

        return (string) ob_get_clean();
    }
}
