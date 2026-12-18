<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use App\Support\ImageOptimizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Site\SeedsSiteData;
use Tests\TestCase;

/**
 * Admin image uploads are shrunk to at most 1600 px wide and saved as WebP.
 */
class ImageUploadTest extends TestCase
{
    use SeedsSiteData;

    private function admin(): User
    {
        return User::create(['name' => 'Test Admin', 'email' => 'test-admin@example.test', 'password' => 'local-test-only-password', 'role' => 'admin', 'is_active' => true]);
    }

    // Size of the stored file (width, height, mime).
    private function info(string $path): array
    {
        $size = getimagesizefromstring(Storage::disk('public')->get($path));

        return [$size[0], $size[1], $size['mime']];
    }

    private function serviceForm(array $extra): array
    {
        return $extra + [
            'category_id' => Category::query()->value('id'), 'name' => 'Image Test Cut', 'price' => 50,
            'duration_minutes' => 30, 'is_active' => 1,
        ];
    }

    public function test_wide_service_image_is_resized_to_1600_and_saved_as_webp(): void
    {
        $this->actingAs($this->admin())->post('/admin/services', $this->serviceForm([
            'image' => UploadedFile::fake()->image('big.jpg', 3200, 1600),
        ]))->assertSessionHasNoErrors();

        $path = Service::where('name', 'Image Test Cut')->firstOrFail()->image;

        $this->assertStringEndsWith('.webp', $path);
        $this->assertSame([1600, 800, 'image/webp'], $this->info($path));
    }

    public function test_small_image_keeps_its_size_but_becomes_webp(): void
    {
        $this->actingAs($this->admin())->post('/admin/services', $this->serviceForm([
            'image' => UploadedFile::fake()->image('small.png', 400, 300),
        ]))->assertSessionHasNoErrors();

        $path = Service::where('name', 'Image Test Cut')->firstOrFail()->image;

        $this->assertSame([400, 300, 'image/webp'], $this->info($path));
    }

    public function test_settings_image_is_optimised_too(): void
    {
        $store = fn () => app(ImageOptimizer::class)->store(UploadedFile::fake()->image('hero.jpg', 2400, 1200), 'settings');

        $this->assertSame([1600, 800, 'image/webp'], $this->info($store()));
    }

    public function test_unreadable_file_is_stored_unchanged(): void
    {
        $file = UploadedFile::fake()->createWithContent('broken.jpg', 'not really an image');

        $path = app(ImageOptimizer::class)->store($file, 'gallery');

        $this->assertStringEndsWith('.jpg', $path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_every_admin_controller_uses_the_optimizer(): void
    {
        foreach (['Service', 'Package', 'Staff', 'GalleryImage', 'Offer', 'Setting'] as $name) {
            $code = file_get_contents(app_path("Http/Controllers/Admin/{$name}Controller.php"));

            $this->assertStringContainsString('ImageOptimizer', $code, $name);
            $this->assertStringNotContainsString("->store('", $code, $name);
        }
    }
}
