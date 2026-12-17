<?php

namespace Tests\Feature\Site;

use App\Console\Commands\OptimizePhotos;
use App\Models\Setting;
use App\Support\Site\SitePhotos;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Real photos and their placeholders. The tests use their own folder (public/images/site/photos-test),
 * so the salon's real photos are never touched, and the folder is removed afterwards.
 */
class SitePhotosTest extends TestCase
{
    use SeedsSiteData;

    private string $folder;

    protected function setUp(): void
    {
        parent::setUp();

        config(['salon.photos_folder' => 'images/site/photos-test']);
        $this->folder = public_path('images/site/photos-test');
        File::ensureDirectoryExists($this->folder);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->folder);

        parent::tearDown();
    }

    // Draw a plain JPG with GD (needs no real photo).
    private function makeJpg(string $name, int $width, int $height): void
    {
        $image = imagecreatetruecolor($width, $height);
        imagefill($image, 0, 0, imagecolorallocate($image, 201, 154, 114));
        imagejpeg($image, $this->folder.'/'.$name.'.jpg');
    }

    // No files: every page shows the gradient placeholders.
    public function test_placeholders_without_photos(): void
    {
        // The gallery pictures saved by the admin panel are missing from the disk.
        Storage::disk('public')->deleteDirectory('gallery');

        $this->assertNull(SitePhotos::find('hero'));

        $this->get('/')
            ->assertSee('class="photo-placeholder hero-image"', false)
            ->assertSee('class="photo-placeholder about-image"', false)
            ->assertDontSee('photos-test/', false);

        $this->get('/gallery')
            ->assertDontSee('class="gallery-photo"', false)
            ->assertSee('class="gallery-tile gallery-tone-1"', false);
    }

    // A file that exists is shown with its real size, alt text and lazy loading (except the hero).
    public function test_existing_photos_are_shown(): void
    {
        $this->makeJpg('hero', 1200, 1350);
        $this->makeJpg('about', 800, 600);

        $hero = asset('images/site/photos-test/hero.jpg');
        $this->get('/')
            ->assertSee('<img src="'.$hero.'" alt="Inside '.e(config('salon.name')).'" width="1200" height="1350"', false)
            ->assertSee('fetchpriority="high"', false)
            ->assertSee('src="'.asset('images/site/photos-test/about.jpg').'"', false)
            // Staff and gallery photos come from the database (uploaded in the admin panel).
            ->assertSee('src="'.Storage::disk('public')->url('staff/demo-aroha.webp').'" alt="Photo of Aroha"', false);

        $this->get('/gallery')
            ->assertSee('data-src="'.Storage::disk('public')->url('gallery/demo-gallery-1.webp').'"', false)
            ->assertSee('loading="lazy" class="gallery-photo"', false);
    }

    // Images uploaded in Admin → Settings win over the website's own files.
    public function test_admin_settings_images_win(): void
    {
        $this->makeJpg('hero', 1200, 1350);
        Storage::disk('public')->put('settings/hero.png', $this->pngBytes(900, 1000));
        Storage::disk('public')->put('settings/badge.png', $this->pngBytes(100, 100));
        Setting::create(['key' => 'hero_image', 'value' => 'settings/hero.png', 'group' => 'images']);
        Setting::create(['key' => 'logo_badge', 'value' => 'settings/badge.png', 'group' => 'images']);

        $this->get('/')
            ->assertSee('src="'.Storage::disk('public')->url('settings/hero.png').'" alt="Inside', false)
            ->assertSee('width="900" height="1000"', false)
            ->assertSee('<img src="'.Storage::disk('public')->url('settings/badge.png').'" alt=""', false)
            ->assertDontSee('photos-test/hero.jpg', false);
    }

    // An empty or missing setting file falls back to the website's own logo files.
    public function test_logo_falls_back_to_files(): void
    {
        Setting::create(['key' => 'logo', 'value' => 'settings/missing.png', 'group' => 'images']);

        $this->assertSame(asset('images/site/logo-official.webp'), SitePhotos::logoUrl());
        $this->assertSame(asset('images/site/logo-badge.png'), SitePhotos::badgeUrl());
    }

    // A small PNG made with GD, as the bytes of a file.
    private function pngBytes(int $width, int $height): string
    {
        ob_start();
        imagepng(imagecreatetruecolor($width, $height));

        return ob_get_clean();
    }

    // The WebP copy is used before the original.
    public function test_webp_is_preferred(): void
    {
        $this->makeJpg('about', 800, 600);
        imagewebp(imagecreatetruecolor(800, 600), $this->folder.'/about.webp');

        $this->assertStringEndsWith('about.webp', SitePhotos::find('about')->url);
    }

    // Fresh Git clone: only the WebP is there (the .jpg is in .gitignore), the photo still shows.
    public function test_webp_alone_is_enough(): void
    {
        imagewebp(imagecreatetruecolor(1000, 750), $this->folder.'/about.webp');

        $this->get('/')
            ->assertSee('src="'.asset('images/site/photos-test/about.webp').'"', false)
            ->assertDontSee('class="photo-placeholder about-image"', false);
    }

    // A file that is not a picture is ignored (placeholder instead of a broken image).
    public function test_broken_file_is_ignored(): void
    {
        file_put_contents($this->folder.'/hero.jpg', 'not a picture');

        $this->assertNull(SitePhotos::find('hero'));
    }

    // The command makes smaller WebP copies: hero up to 1600 px, the rest up to 1000 px.
    public function test_optimize_command_makes_small_webp_copies(): void
    {
        $this->makeJpg('hero', 2400, 1200);
        $this->makeJpg('gallery-2', 2000, 1000);
        $this->makeJpg('aroha', 600, 600);

        $this->artisan('site:optimize-photos')->assertSuccessful();

        $this->assertSame([1600, 800], array_slice(getimagesize($this->folder.'/hero.webp'), 0, 2));
        $this->assertSame([1000, 500], array_slice(getimagesize($this->folder.'/gallery-2.webp'), 0, 2));
        $this->assertSame([600, 600], array_slice(getimagesize($this->folder.'/aroha.webp'), 0, 2)); // never made bigger
        $this->assertFileExists($this->folder.'/hero.jpg'); // the original stays

        // Second run: nothing new to do.
        $this->artisan('site:optimize-photos')->expectsOutputToContain('Skipped hero')->assertSuccessful();
    }

    public function test_max_width_rule(): void
    {
        $this->assertSame(1600, OptimizePhotos::maxWidthFor('hero'));
        $this->assertSame(1000, OptimizePhotos::maxWidthFor('about'));
    }
}
