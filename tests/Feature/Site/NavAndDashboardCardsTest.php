<?php

namespace Tests\Feature\Site;

use App\Models\ContactMessage;
use App\Models\User;
use Tests\TestCase;

/**
 * Navbar "My Booking" pill/link, logo text from config('salon.name'), and the clickable admin dashboard summary cards.
 */
class NavAndDashboardCardsTest extends TestCase
{
    use SeedsSiteData;

    private function admin(): User
    {
        return User::create([
            'name' => 'Test Admin',
            'email' => 'nav-cards-admin@example.test',
            'password' => 'local-test-only-password',
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    // Only the <header> part of a page (the footer has its own "Manage My Booking" link).
    private function header(string $url): string
    {
        $html = $this->get($url)->assertOk()->getContent();
        $start = strpos($html, '<header class="site-header');

        return substr($html, $start, strpos($html, '</header>') - $start);
    }

    public function test_navbar_has_no_manage_my_booking_link(): void
    {
        $this->assertStringNotContainsString('Manage My Booking', $this->header(route('home')));
    }

    public function test_desktop_navbar_has_my_booking_pill(): void
    {
        $this->assertStringContainsString(
            'class="btn btn-outline-primary btn-sm rounded-pill nav-booking-pill d-none d-xl-inline-block ms-xl-2"',
            $this->header(route('home'))
        );
    }

    public function test_mobile_menu_has_my_booking_link(): void
    {
        $header = $this->header(route('home'));

        $this->assertStringContainsString('<li class="nav-item d-xl-none">', $header);
        $this->assertStringContainsString('<a href="'.route('booking.manage').'"', $header);
        $this->assertSame(2, substr_count($header, '>My Booking</a>'));
    }

    public function test_my_booking_link_and_pill_are_active_on_its_page(): void
    {
        $header = $this->header(route('booking.manage'));

        $this->assertStringContainsString('class="nav-link active"', $header);
        $this->assertStringContainsString('nav-booking-pill d-none d-xl-inline-block ms-xl-2 active"', $header);
        $this->assertSame(2, substr_count($header, 'aria-current="page" >My Booking</a>'));
    }

    public function test_logo_text_comes_from_salon_name(): void
    {
        config(['salon.name' => 'Test Studio Hair & Nails']);
        $header = $this->header(route('home'));

        $this->assertStringContainsString('<span class="site-logo-name">Test Studio</span>', $header);
        $this->assertStringContainsString('<span class="site-logo-sub">Hair &amp; Nails</span>', $header);
        $this->assertStringNotContainsString('DS Signature', $header);
    }

    public function test_dashboard_shows_unread_and_total_messages(): void
    {
        $message = ['name' => 'Kiri', 'email' => 'kiri@example.co.nz', 'subject' => 'Hi', 'message' => 'Hello there'];
        ContactMessage::create($message + ['is_read' => false]);
        ContactMessage::create($message + ['is_read' => false]);
        ContactMessage::create($message + ['is_read' => true]);

        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Messages')
            ->assertSee('2 unread')
            ->assertSee('3 total');
    }

    public function test_every_summary_card_links_to_its_admin_page(): void
    {
        $today = now('Pacific/Auckland')->toDateString();

        $response = $this->actingAs($this->admin())->get(route('admin.dashboard'))->assertOk();

        $cards = [
            'appointments' => route('admin.appointments.index'),
            'customers' => route('admin.customers.index'),
            'services' => route('admin.services.index'),
            'messages' => route('admin.contact-messages.index'),
            'today' => route('admin.appointments.index', ['date' => $today]),
            'today-value' => route('admin.appointments.index', ['date' => $today, 'status' => 'completed']),
            'upcoming' => route('admin.appointments.index'),
            'completed' => route('admin.appointments.index', ['status' => 'completed']),
            'cancelled' => route('admin.appointments.index', ['status' => 'cancelled']),
            'staff' => route('admin.staff.index'),
            'total-value' => route('admin.appointments.index', ['status' => 'completed']),
        ];

        foreach ($cards as $name => $url) {
            // The whole card is the link, and it has a visible keyboard focus ring.
            $response->assertSee(
                '<a href="'.e($url).'" class="card dashboard-card h-100 text-reset text-decoration-none focus-ring" data-card="'.$name.'">',
                false
            );

            // Every link opens a working page.
            $this->get($url)->assertOk();
        }
    }
}
