<?php

namespace Tests\Feature\Site;

use App\Models\ContactMessage;
use App\Models\User;
use Tests\TestCase;

/**
 * Navbar "Manage My Booking" link, and the clickable admin dashboard summary cards.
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

    public function test_navbar_has_manage_my_booking_link(): void
    {
        // The same <ul> is the desktop menu and the mobile (collapsed) menu.
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<a href="'.route('booking.manage').'"', false)
            ->assertSee('Manage My Booking');
    }

    public function test_manage_my_booking_link_is_active_on_its_page(): void
    {
        $this->get(route('booking.manage'))
            ->assertOk()
            ->assertSee('class="nav-link active"', false)
            ->assertSee('aria-current="page" >Manage My Booking</a>', false);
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
