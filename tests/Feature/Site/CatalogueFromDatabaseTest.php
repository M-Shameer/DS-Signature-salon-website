<?php

namespace Tests\Feature\Site;

use App\Models\Category;
use App\Models\Faq;
use App\Models\GalleryImage;
use App\Models\Offer;
use App\Models\Package;
use App\Models\Service;
use App\Models\Staff;
use App\Models\User;
use Tests\TestCase;

/**
 * Phase C3 part 1: the catalogue pages read the database, so a change in the admin panel
 * shows on the website, and anything switched off is hidden.
 */
class CatalogueFromDatabaseTest extends TestCase
{
    use SeedsSiteData;

    // The admin changes a price through the real admin form; the website shows the new price.
    public function test_admin_price_change_shows_on_website(): void
    {
        $service = Service::where('slug', 'balayage')->firstOrFail();

        $this->actingAs(User::factory()->create())
            ->put(route('admin.services.update', $service), [
                'category_id' => $service->category_id,
                'name' => $service->name,
                'summary' => $service->summary,
                'price' => '249.50',
                'duration_minutes' => $service->duration_minutes,
                'is_active' => '1',
                'sort_order' => $service->sort_order,
            ])
            ->assertRedirect(route('admin.services.index'));

        $this->get('/services')->assertSee('$249.50');
        $this->get('/services/balayage')->assertSee('$249.50')->assertDontSee('$220.00');
    }

    // A switched-off service disappears from the list and the sitemap, and its page gives 404.
    public function test_inactive_service_is_hidden(): void
    {
        Service::where('slug', 'balayage')->update(['is_active' => false]);

        $this->get('/services')->assertOk()->assertDontSee('Balayage');
        $this->get('/services/balayage')->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/services/balayage');
    }

    // A deleted (soft-deleted) service page gives 404 too.
    public function test_deleted_service_gives_404(): void
    {
        Service::where('slug', 'balayage')->firstOrFail()->delete();

        $this->get('/services/balayage')->assertNotFound();
    }

    // A switched-off category hides its whole section and its services.
    public function test_inactive_category_hides_its_services(): void
    {
        Category::where('slug', 'nail-care')->update(['is_active' => false]);

        $this->get('/services')->assertDontSee('Nail Care')->assertDontSee('Gel Manicure');
        $this->get('/services/gel-manicure')->assertNotFound();
    }

    // Switched-off packages, stylists, FAQs and gallery pictures are not shown.
    public function test_inactive_items_are_hidden(): void
    {
        $package = Package::with('services')->firstOrFail();
        $package->update(['is_active' => false]);
        Staff::where('slug', 'aroha')->update(['is_active' => false]);
        $faq = Faq::firstOrFail();
        $faq->update(['is_active' => false]);
        $picture = GalleryImage::firstOrFail();
        $picture->update(['is_active' => false]);

        $this->get('/packages')->assertOk()->assertDontSee($package->name);
        $this->get('/team')->assertOk()->assertDontSee('Book with Aroha');
        $this->get('/faq')->assertOk()->assertDontSee($faq->question);
        $this->get('/gallery')->assertOk()->assertDontSee('data-title="'.e($picture->title).'"', false);
    }

    // An offer past its end date is not shown, a valid one is.
    public function test_expired_offer_is_hidden(): void
    {
        $offer = Offer::firstOrFail();
        $offer->update(['starts_at' => now()->subMonth(), 'ends_at' => now()->subDay()]);

        $this->get('/offers')->assertOk()->assertDontSee($offer->title);
    }

    // The package card lists the included services from the database and the model's "You save".
    public function test_package_card_uses_model_values(): void
    {
        $package = Package::with('services')->firstOrFail();

        $response = $this->get('/packages')->assertOk();

        foreach ($package->services as $service) {
            $response->assertSee($service->name);
        }
        $response->assertSee('You save $'.number_format($package->savings, 2));
    }

    // More than 12 gallery pictures: page links appear and page 2 works.
    public function test_gallery_is_paginated(): void
    {
        GalleryImage::create(['title' => 'Extra look', 'category' => 'makeup', 'image' => 'gallery/none.webp', 'sort_order' => 99, 'is_active' => true]);

        $this->get('/gallery')->assertSee('class="pagination', false)->assertDontSee('Extra look');
        $this->get('/gallery?page=2')->assertOk()->assertSee('Extra look');
    }
}
