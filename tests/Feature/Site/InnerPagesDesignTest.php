<?php

namespace Tests\Feature\Site;

use App\Models\Staff;
use Tests\TestCase;

/** Premium cards on the inner pages: "Popular" badge, package ribbon, price row. */
class InnerPagesDesignTest extends TestCase
{
    use SeedsSiteData;

    // Only featured services get the "Popular" badge (dummy data: 4 featured services).
    public function test_popular_badge_only_on_featured_services(): void
    {
        $html = $this->get('/services')->assertOk()->getContent();

        $this->assertSame(4, substr_count($html, 'class="badge-popular"'));
        $this->assertStringContainsString('class="price-row"', $html);
    }

    public function test_package_card_shows_ribbon_and_savings(): void
    {
        $this->get('/packages')
            ->assertSee('<p class="package-ribbon">Save $45.00</p>', false)
            ->assertSee('You save $45.00')
            ->assertSee('class="package-includes"', false);
    }

    // The stylist placeholder keeps the arch shape and is hidden from screen readers.
    public function test_team_card_photo_placeholder(): void
    {
        // No photo uploaded for Aroha in the admin panel.
        Staff::where('slug', 'aroha')->update(['photo' => null]);

        $this->get('/team')
            ->assertSee('<div class="staff-photo staff-photo-placeholder" aria-hidden="true">', false)
            ->assertSee('Book with Aroha');
    }
}
