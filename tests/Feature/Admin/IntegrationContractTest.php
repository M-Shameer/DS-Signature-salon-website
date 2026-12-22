<?php

namespace Tests\Feature\Admin;

use App\Models\Booking;
use App\Models\BusinessHour;
use App\Models\Category;
use App\Models\ClosedDate;
use App\Models\Offer;
use App\Models\Package;
use App\Models\Service;
use App\Models\Staff;
use App\Models\User;
use App\Services\BookingService;
use App\Services\PricingService;
use App\Services\SettingService;
use App\Services\SiteConfigService;
use App\Services\SlotService;
use Carbon\Carbon;
use Database\Seeders\SiteDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

/**
 * The things the customer website will call after integration (see docs/integration-guide.md).
 * If one of these breaks, the customer side breaks too.
 */
class IntegrationContractTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Tuesday 15 December 2026, 8 am in Auckland.
        Carbon::setTestNow(Carbon::create(2026, 12, 15, 8, 0, 0, 'Pacific/Auckland'));
        $this->seed(SiteDemoSeeder::class);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function admin(): User
    {
        return User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'local-test-only-password', 'role' => 'admin', 'is_active' => true]);
    }

    private function bookBalayage(string $phone = '021 123 4567', string $date = '2026-12-16'): Booking
    {
        return app(BookingService::class)->create([
            'name' => 'Test Customer', 'phone' => $phone, 'email' => 'test@example.test',
            'service_id' => Service::where('slug', 'balayage')->value('id'),
            'booking_date' => $date, 'start_time' => '10:00',
        ]);
    }

    // The demo seeder gives the same content the website shows today.
    public function test_demo_seeder_matches_the_website_demo(): void
    {
        $this->assertSame(5, Category::active()->count());
        $this->assertSame(12, Service::active()->count());
        $this->assertSame(4, Service::active()->featured()->count());
        $this->assertSame(3, Package::active()->count());
        $this->assertSame(2, Offer::currentlyValid()->count());
        $this->assertSame('scissors', Category::where('slug', 'hair-styling-cutting')->value('icon'));

        $aroha = Staff::active()->where('slug', 'aroha')->firstOrFail();
        $this->assertSame('Senior Stylist', $aroha->role);
        $this->assertSame(12, $aroha->services()->count());
    }

    // Accessors give ready-made text, so website views never calculate.
    public function test_model_accessors_for_website_views(): void
    {
        $this->assertSame('1 hr 15 min', Service::where('slug', 'signature-facial')->first()->formatted_duration);
        $this->assertSame('30 min', Service::where('slug', 'mens-cut')->first()->formatted_duration);
        $this->assertSame('3 hr', Service::where('slug', 'balayage')->first()->formatted_duration);

        $bridal = Package::with('services')->where('slug', 'bridal-glow')->first();
        $this->assertEquals(355, $bridal->original_price);
        $this->assertEquals(45, $bridal->savings);
        $this->assertSame(210, $bridal->duration_minutes);

        $welcome = Offer::where('code', 'WELCOME20')->first();
        $this->assertSame('20% OFF', $welcome->discount_label);
        $this->assertSame('WELCOME20', $welcome->promo_code);
        $this->assertSame('31/01/2027', $welcome->valid_until->format('d/m/Y'));
        $this->assertSame('$20 OFF', Offer::where('code', 'GLOW20')->first()->discount_label);

        $this->assertSame('9:00 am – 5:30 pm', BusinessHour::where('day_of_week', 1)->first()->display_hours);
        $this->assertSame('Closed', BusinessHour::where('day_of_week', 0)->first()->display_hours);
    }

    // Prices only come from the server; promo codes work in any case and only where they apply.
    public function test_pricing_with_promo_codes(): void
    {
        $pricing = app(PricingService::class);
        $balayage = Service::where('slug', 'balayage')->value('id');
        $facial = Service::where('slug', 'signature-facial')->value('id');

        $price = $pricing->calculate($balayage, null, 'welcome20');
        $this->assertEquals(['original' => 220.0, 'discount' => 44.0, 'final' => 176.0], array_slice($price, 0, 3));

        $this->assertNull($pricing->calculate($facial, null, 'WELCOME20')['offer_id']); // hair only
        $this->assertEquals(100.0, $pricing->calculate($facial, null, 'GLOW20')['final']);
    }

    // Slots, bookable dates and the "H:i" format the website sends.
    public function test_slots_and_bookable_dates(): void
    {
        $slots = app(SlotService::class);
        $balayage = Service::where('slug', 'balayage')->value('id');

        $list = $slots->getAvailableSlots(Carbon::parse('2026-12-16', 'Pacific/Auckland'), $balayage, null, null);
        $this->assertSame('09:00:00', $list[0]['start_time']);
        $this->assertTrue($slots->isSlotAvailable(Carbon::parse('2026-12-16', 'Pacific/Auckland'), '10:00', $balayage));

        ClosedDate::create(['date' => '2026-12-17', 'reason' => 'Staff training']);
        $dates = app(SlotService::class)->getBookableDates();
        $this->assertContains('2026-12-16', $dates);
        $this->assertNotContains('2026-12-17', $dates); // closed date
        $this->assertNotContains('2026-12-20', $dates); // Sunday
    }

    // Lookup needs reference AND phone; phone format does not matter; wrong phone gives nothing.
    public function test_customer_lookup_and_cancel(): void
    {
        $booking = $this->bookBalayage('021 123 4567');
        $service = app(BookingService::class);

        $this->assertSame($booking->id, $service->findForCustomer(strtolower($booking->reference), '+64 21 123 4567')->id);
        $this->assertNull($service->findForCustomer($booking->reference, '021 999 9999'));
        $this->assertNull($service->findForCustomer('DS-NOTREAL', '021 123 4567'));
        $this->assertNull($service->findForCustomer($booking->reference, 'not a phone'));

        $service->cancelByCustomer($booking);
        $this->assertSame('cancelled', $booking->fresh()->status->value);
        $this->assertSame('Cancelled online by customer', $booking->fresh()->cancel_reason);
    }

    // Too close to the appointment: online cancel is refused.
    public function test_customer_cannot_cancel_inside_notice_period(): void
    {
        $booking = $this->bookBalayage('021 123 4567', '2026-12-16'); // 26 hours away
        app(SettingService::class)->set('cancellation_notice_hours', '48');

        $this->expectException(ValidationException::class);
        app(BookingService::class)->cancelByCustomer($booking);
    }

    // setting() reads saved values, then the default list; the map link must be Google Maps.
    public function test_settings_defaults_and_map_url_validation(): void
    {
        $this->assertSame('Look Good, Feel Beautiful', setting('tagline'));
        $this->assertSame('fallback', setting('unknown_key', 'fallback'));

        $this->actingAs($this->admin());
        $form = array_merge(SettingService::DEFAULTS, ['auto_confirm' => '0', 'map_url' => 'https://evil.example/maps?q=1']);
        foreach (['logo', 'logo_badge', 'hero_image', 'about_image'] as $image) {
            unset($form[$image]);
        }
        $this->put('/admin/settings', $form)->assertSessionHasErrors('map_url');

        $form['map_url'] = 'https://www.google.com/maps?q=-37.02,174.89&output=embed';
        $form['tagline'] = 'New tagline';
        $this->put('/admin/settings', $form)->assertSessionHasNoErrors();
        $this->assertSame('New tagline', setting('tagline'));
    }

    // Admin can set the new website fields; gallery category must be a real category slug.
    public function test_admin_saves_new_website_fields(): void
    {
        $this->actingAs($this->admin());

        $category = Category::where('slug', 'makeup')->first();
        $this->put('/admin/categories/'.$category->id, [
            'name' => 'Makeup', 'icon' => 'brush', 'description' => '', 'sort_order' => 4, 'is_active' => 1,
        ])->assertSessionHasNoErrors();
        $this->assertSame('brush', $category->fresh()->icon);

        $this->put('/admin/categories/'.$category->id, [
            'name' => 'Makeup', 'icon' => '<script>', 'sort_order' => 4, 'is_active' => 1,
        ])->assertSessionHasErrors('icon');

        $this->post('/admin/gallery', ['title' => 'Test', 'category' => 'not-a-category', 'sort_order' => 1, 'is_active' => 1])
            ->assertSessionHasErrors('category');
    }

    // Every admin list and edit page opens with real demo data in it.
    public function test_admin_pages_open_with_demo_data(): void
    {
        $booking = $this->bookBalayage();
        $this->actingAs($this->admin());

        foreach (['', '/categories', '/services', '/packages', '/offers', '/staff', '/staff-schedules', '/business-hours',
            '/appointments', '/customers', '/gallery/create', '/testimonials', '/faqs', '/settings', '/activity-logs'] as $path) {
            $this->get('/admin'.$path)->assertOk();
        }

        $this->get('/admin/services/'.Service::first()->id.'/edit')->assertOk()->assertSee('name="summary"', false);
        $this->get('/admin/staff/'.Staff::first()->id.'/edit')->assertOk()->assertSee('name="specialties"', false);
        $this->get('/admin/categories/'.Category::first()->id.'/edit')->assertOk()->assertSee('name="icon"', false);
        $this->get('/admin/appointments/'.$booking->id)->assertOk()->assertSee($booking->reference);
    }

    // Website pages get the site CSP (Google Map allowed); admin pages get the stricter admin CSP.
    public function test_security_headers_for_site_and_admin(): void
    {
        config(['app.debug' => false]);

        $site = $this->get('/');
        $this->assertStringContainsString('frame-src https://www.google.com', $site->headers->get('Content-Security-Policy'));
        $site->assertHeader('X-Content-Type-Options', 'nosniff');

        $admin = $this->get('/admin/login');
        $this->assertStringNotContainsString('frame-src', $admin->headers->get('Content-Security-Policy'));
        $admin->assertHeader('X-Frame-Options', 'DENY');
    }

    // The customer website keeps reading config('salon.*'); the bridge fills it from admin data.
    public function test_site_config_bridge_copies_admin_settings(): void
    {
        config(['salon' => ['name' => 'Old name', 'phone' => '000', 'opening_hours' => []]]);
        app(SettingService::class)->set('salon_name', 'DS Salon');
        app(SettingService::class)->set('instagram_url', 'https://www.instagram.com/example');
        app(SettingService::class)->set('max_days_ahead', '21');

        app(SiteConfigService::class)->apply();

        $this->assertSame('DS Salon', config('salon.name'));
        $this->assertSame('+64210647348', config('salon.phone_link'));
        $this->assertSame(21, config('salon.booking_days_ahead'));
        $this->assertSame('https://www.instagram.com/example', config('salon.social_links.1.url'));
        $this->assertSame('Monday – Friday', config('salon.opening_hours.0.label'));
        $this->assertSame('Mon – Fri', config('salon.opening_hours.0.short_label'));
        $this->assertSame('9:00 am – 4:00 pm', config('salon.opening_hours.1.hours'));
        $this->assertSame('Closed', config('salon.opening_hours.2.hours'));
    }

    // Admin running alone (no config/salon.php): the bridge does nothing.
    public function test_site_config_bridge_skips_without_customer_config(): void
    {
        config(['salon' => null]);
        app(SiteConfigService::class)->apply();
        $this->assertNull(config('salon'));
    }
}
