<?php

namespace App\Console\Commands;

use App\Support\ImageOptimizer;
use App\Support\Site\SitePhotos;
use Illuminate\Console\Command;

/**
 * php artisan site:optimize-photos
 *
 * Makes a small WebP copy of every JPG/PNG in public/images/site/photos/ with PHP's GD library
 * (no extra package). The hero may be 1600 px wide, every other photo 1000 px. The pages use the
 * WebP copy first (SitePhotos::find()), so visitors download much less. The originals are kept.
 */
class OptimizePhotos extends Command
{
    protected $signature = 'site:optimize-photos {--force : Make every WebP again, even if it is up to date}';

    protected $description = 'Make small WebP copies of the site photos (hero max 1600px, others 1000px)';

    // Find the photos, then convert each one that is new or changed.
    public function handle(): int
    {
        if (! ImageOptimizer::available()) {
            $this->error('PHP GD with WebP support is not available. Turn on "extension=gd" in php.ini.');

            return self::FAILURE;
        }

        $folder = public_path(SitePhotos::folder());
        // Every JPG/PNG in the folder (WebP files are our own output, so they are left out).
        $files = array_filter(
            glob($folder.'/*') ?: [],
            fn ($file) => in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png'])
        );

        if ($files === []) {
            $this->info('No JPG or PNG photos found in '.SitePhotos::folder().'.');

            return self::SUCCESS;
        }

        foreach ($files as $source) {
            $name = pathinfo($source, PATHINFO_FILENAME);
            $target = $folder.'/'.$name.'.webp';

            // Skip a photo whose WebP copy is newer than the original (already done).
            if (! $this->option('force') && is_file($target) && filemtime($target) >= filemtime($source)) {
                $this->line("Skipped {$name} (WebP is up to date)");

                continue;
            }

            $this->convert($source, $target, self::maxWidthFor($name));
        }

        return self::SUCCESS;
    }

    // The widest the photo needs to be on screen. Public so a test can check the rule.
    public static function maxWidthFor(string $name): int
    {
        return $name === 'hero' ? 1600 : 1000;
    }

    // Make one photo smaller if it is too wide and save it as WebP (the work is done by ImageOptimizer).
    private function convert(string $source, string $target, int $maxWidth): void
    {
        $width = ImageOptimizer::convertFile($source, $target, $maxWidth);

        if ($width === null) {
            $this->warn('Could not read '.basename($source).', skipped.');

            return;
        }

        $before = round(filesize($source) / 1024);
        $after = round(filesize($target) / 1024);
        $this->info(basename($source)." → {$this->relative($target)} ({$before} KB → {$after} KB, {$width} px wide)");
    }

    // "images/site/photos/hero.webp" instead of the full disk path.
    private function relative(string $path): string
    {
        return SitePhotos::folder().'/'.basename($path);
    }
}
