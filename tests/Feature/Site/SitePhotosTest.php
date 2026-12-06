<?php

namespace Tests\Feature\Site;

use App\Console\Commands\OptimizePhotos;
use App\Support\Site\SitePhotos;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/**
 * Real photos and their placeholders. The tests use their own folder (public/images/site/photos-test),
 * so the salon's real photos are never touched, and the folder is removed afterwards.
 */
class SitePhotosTest extends TestCase
{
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
        $this->assertNull(SitePhotos::find('hero'));

        $this->get('/')
            ->assertSee('class="photo-placeholder hero-image"', false)
            ->assertSee('class="photo-placeholder about-image"', false)
            ->assertDontSee('photos-test/', false);

        $this->get('/gallery')->assertDontSee('class="gallery-photo"', false);
    }

    // A file that exists is shown with its real size, alt text and lazy loading (except the hero).
    public function test_existing_photos_are_shown(): void
    {
        $this->makeJpg('hero', 1200, 1350);
        $this->makeJpg('about', 800, 600);
        $this->makeJpg('gallery-1', 500, 500);
        $this->makeJpg('aroha', 400, 400);

        $hero = asset('images/site/photos-test/hero.jpg');
        $this->get('/')
            ->assertSee('<img src="'.$hero.'" alt="Inside '.e(config('salon.name')).'" width="1200" height="1350"', false)
            ->assertSee('fetchpriority="high"', false)
            ->assertSee('src="'.asset('images/site/photos-test/about.jpg').'"', false)
            ->assertSee('src="'.asset('images/site/photos-test/aroha.jpg').'" alt="Photo of Aroha"', false);

        $this->get('/gallery')
            ->assertSee('data-src="'.asset('images/site/photos-test/gallery-1.jpg').'"', false)
            ->assertSee('height="500" loading="lazy" class="gallery-photo"', false);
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
