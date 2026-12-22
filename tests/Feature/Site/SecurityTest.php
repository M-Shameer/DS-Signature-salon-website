<?php

namespace Tests\Feature\Site;

use App\Models\Booking;
use App\Models\User;
use Database\Seeders\BusinessHourSeeder;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Security checks across the whole app (see docs/security-checklist.md):
 * admin URLs are closed to guests and staff, one customer never sees another
 * customer's booking, and strange URLs or parameters never cause a 500 error.
 */
class SecurityTest extends TestCase
{
    use SeedsSiteData;

    // A few admin pages and actions from different modules.
    private const ADMIN_URLS = [
        '/admin',
        '/admin/appointments',
        '/admin/customers',
        '/admin/contact-messages',
        '/admin/settings',
        '/admin/activity-logs',
    ];

    private function user(string $role): User
    {
        return User::create([
            'name' => 'Test '.$role,
            'email' => $role.'@example.test',
            'password' => 'local-test-only-password',
            'role' => $role,
            'is_active' => true,
        ]);
    }

    // Book Women's Cut & Blow Dry on Tuesday 08/12/2026 and return the reference.
    private function book(string $time, string $name, string $phone): string
    {
        $this->post('/book', [
            'item' => 'service:1',
            'staff_id' => '',
            'booking_date' => '2026-12-08',
            'start_time' => $time,
            'name' => $name,
            'phone' => $phone,
            'email' => 'guest@example.co.nz',
            'agree' => '1',
            'website' => '',
        ])->assertRedirect();

        return Booking::latest('id')->first()->reference;
    }

    // ---------- Admin area ----------

    public function test_guests_are_sent_to_the_admin_login(): void
    {
        foreach (self::ADMIN_URLS as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }

        // Changing data is closed too, not only viewing.
        $this->post('/admin/faqs', ['question' => 'Hacked?', 'answer' => 'Yes'])->assertRedirect('/admin/login');
        $this->assertDatabaseMissing('faqs', ['question' => 'Hacked?']);
    }

    public function test_staff_users_cannot_open_the_admin_area(): void
    {
        $this->actingAs($this->user('staff'));

        foreach (self::ADMIN_URLS as $url) {
            $this->get($url)->assertForbidden();
        }

        $this->post('/admin/faqs', ['question' => 'Hacked?', 'answer' => 'Yes'])->assertForbidden();
        $this->assertDatabaseMissing('faqs', ['question' => 'Hacked?']);
    }

    // ---------- Customer privacy ----------

    public function test_a_customer_cannot_see_another_customers_booking(): void
    {
        $this->seed(BusinessHourSeeder::class);
        $this->travelTo(Carbon::create(2026, 12, 7, 8, 0, 0, 'Pacific/Auckland'));

        $emma = $this->book('10:00', 'Emma Wilson', '021 123 4567');
        $this->book('11:00', 'Liam Brown', '022 765 4321');

        // Liam types Emma's reference with his own phone: same generic error, no details.
        $this->followingRedirects()
            ->post('/my-booking', ['reference' => $emma, 'phone' => '022 765 4321'])
            ->assertSee('We couldn&#039;t find a booking with those details.', false)
            ->assertDontSee('Emma Wilson')
            ->assertDontSee('10:00 am');

        // Nor can he cancel it.
        $this->post('/my-booking/cancel', ['reference' => $emma, 'phone' => '022 765 4321']);
        $this->assertSame('pending', Booking::where('reference', $emma)->sole()->status->value);

        // The confirmation page only opens in the session that made the booking.
        $this->flushSession();
        $this->get('/book/confirmed/'.$emma)->assertNotFound();
    }

    // ---------- Strange URLs and parameters ----------

    public function test_unknown_or_odd_urls_give_404_not_500(): void
    {
        $urls = [
            '/services/does-not-exist',
            "/services/1'%20OR%20'1'='1",
            '/services/%3Cscript%3Ealert(1)%3C%2Fscript%3E',
            '/book/confirmed/DS-NOTAREALREF1',
            '/book/confirmed/..%2F..%2Fetc%2Fpasswd',
            '/no-such-page',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertNotFound();
        }

        $this->actingAs($this->user('admin'));
        $this->get('/admin/services/999999/edit')->assertNotFound();
        $this->get('/admin/services/abc/edit')->assertNotFound();
        $this->get('/admin/contact-messages/999999')->assertNotFound();
    }

    public function test_odd_query_parameters_never_cause_a_server_error(): void
    {
        $urls = [
            '/book?service=does-not-exist&package=nope&staff=nobody',
            '/book?service[]=x&staff[]=y',
            '/book/slots?date=not-a-date&service_id=abc',
            '/book/slots?date[]=2026-12-08&service_id[]=1',
            '/book/price?service_id=-1&code=%27%3B--',
            '/book/price?service_id[]=1&code[]=x',
        ];

        foreach ($urls as $url) {
            $status = $this->get($url)->getStatusCode();
            $this->assertLessThan(500, $status, "$url gave $status");
        }
    }
}
