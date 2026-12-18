<?php

namespace Tests\Feature\Site;

use App\Models\Booking;
use Database\Seeders\BusinessHourSeeder;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * "Manage my booking": lookup with reference + phone, and cancel.
 * Each test books Women's Cut & Blow Dry for Tuesday 08/12/2026 at 10:00 am (NZ time)
 * on Monday 07/12/2026 at 8:00 am, so the appointment is 26 hours away.
 */
class ManageBookingTest extends TestCase
{
    use SeedsSiteData;

    private const NOT_FOUND = "We couldn't find a booking with those details.";

    private string $reference;

    protected function setUp(): void
    {
        parent::setUp();

        // SeedsSiteData removes the opening hours; the free times need them.
        $this->seed(BusinessHourSeeder::class);

        $this->travelTo(Carbon::create(2026, 12, 7, 8, 0, 0, 'Pacific/Auckland'));

        $this->post('/book', [
            'item' => 'service:1',
            'staff_id' => '',
            'booking_date' => '2026-12-08',
            'start_time' => '10:00',
            'name' => 'Emma Wilson',
            'phone' => '021 123 4567',
            'email' => 'emma@example.co.nz',
            'agree' => '1',
            'website' => '',
        ])->assertRedirect();

        $this->reference = Booking::sole()->reference;
    }

    private function bookingStatus(): string
    {
        return Booking::sole()->status->value;
    }

    // ---------- Lookup ----------

    public function test_reference_and_phone_show_the_booking(): void
    {
        // Small letters and another phone format still match.
        $this->post('/my-booking', ['reference' => strtolower($this->reference), 'phone' => '+64 21 123 4567'])
            ->assertOk()
            ->assertSee($this->reference)
            ->assertSee('Tue 08/12/2026')
            ->assertSee('10:00 am')
            ->assertSee('Pending')
            ->assertSee('action="'.route('booking.cancel').'"', false)
            ->assertSee('Cancel this booking');
    }

    // Wrong phone and wrong reference get exactly the same message.
    public function test_wrong_phone_or_reference_gives_the_same_error(): void
    {
        $this->post('/my-booking', ['reference' => $this->reference, 'phone' => '021 999 9999'])
            ->assertRedirect(route('booking.manage'))
            ->assertSessionHasErrors(['reference' => self::NOT_FOUND]);

        $this->post('/my-booking', ['reference' => 'DS-AAAAAAAAAAAA', 'phone' => '021 123 4567'])
            ->assertRedirect(route('booking.manage'))
            ->assertSessionHasErrors(['reference' => self::NOT_FOUND]);

        $this->followingRedirects()
            ->post('/my-booking', ['reference' => $this->reference, 'phone' => '021 999 9999'])
            ->assertSee('We couldn&#039;t find a booking with those details.', false)
            ->assertDontSee('Emma Wilson')
            ->assertDontSee('Cancel this booking');
    }

    // Bookings live in the database now: reference + phone work from any device (a new session).
    public function test_booking_is_found_from_another_device(): void
    {
        $this->flushSession();

        $this->post('/my-booking', ['reference' => $this->reference, 'phone' => '021 123 4567'])
            ->assertOk()
            ->assertSee($this->reference);
    }

    // The salon cancels in the admin panel: the customer sees it on Manage booking.
    public function test_admin_cancel_shows_on_manage_booking(): void
    {
        Booking::sole()->update(['status' => 'cancelled']);

        $this->post('/my-booking', ['reference' => $this->reference, 'phone' => '021 123 4567'])
            ->assertSee('Cancelled')
            ->assertDontSee('Cancel this booking');
    }

    public function test_lookup_validation(): void
    {
        $this->post('/my-booking', ['reference' => '', 'phone' => ''])
            ->assertSessionHasErrors(['reference', 'phone']);

        $this->post('/my-booking', ['reference' => '<script>', 'phone' => '12'])
            ->assertSessionHasErrors(['reference', 'phone']);
    }

    // The 6th try within a minute gets our 429 page (stops guessing references).
    public function test_lookup_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/my-booking', ['reference' => 'DS-AAAAAAAAAAA'.$i, 'phone' => '021 123 4567']);
        }

        $this->post('/my-booking', ['reference' => $this->reference, 'phone' => '021 123 4567'])
            ->assertStatus(429)
            ->assertSee('Too many');
    }

    // ---------- Cancel ----------

    public function test_booking_can_be_cancelled_more_than_24_hours_ahead(): void
    {
        $this->post('/my-booking/cancel', ['reference' => $this->reference, 'phone' => '0211234567'])
            ->assertRedirect(route('booking.manage'))
            ->assertSessionHas('success');

        $this->assertSame('cancelled', $this->bookingStatus());

        // The time is free again.
        $slots = $this->getJson('/book/slots?date=2026-12-08&service_id=1')->json('slots');
        $this->assertContains('10:00', $slots);

        // A cancelled booking cannot be cancelled again; the page says why.
        $this->post('/my-booking', ['reference' => $this->reference, 'phone' => '021 123 4567'])
            ->assertSee('Cancelled')
            ->assertSee('This booking is cancelled, so it cannot be cancelled.')
            ->assertDontSee('Cancel this booking');
    }

    public function test_cancel_needs_the_right_phone(): void
    {
        $this->post('/my-booking/cancel', ['reference' => $this->reference, 'phone' => '021 999 9999'])
            ->assertSessionHasErrors(['reference' => self::NOT_FOUND]);

        $this->assertSame('pending', $this->bookingStatus());
    }

    // 24 hours and 1 minute before: still allowed.
    public function test_cancel_just_before_the_24_hour_limit(): void
    {
        $this->travelTo(Carbon::create(2026, 12, 7, 9, 59, 0, 'Pacific/Auckland'));

        $this->post('/my-booking/cancel', ['reference' => $this->reference, 'phone' => '021 123 4567'])
            ->assertSessionHas('success');

        $this->assertSame('cancelled', $this->bookingStatus());
    }

    // 23 hours 59 minutes before: refused, and the page tells the customer to phone.
    public function test_cancel_is_refused_within_24_hours(): void
    {
        $this->travelTo(Carbon::create(2026, 12, 7, 10, 1, 0, 'Pacific/Auckland'));

        $this->post('/my-booking', ['reference' => $this->reference, 'phone' => '021 123 4567'])
            ->assertDontSee('Cancel this booking')
            ->assertSee('can no longer be cancelled online');

        $this->post('/my-booking/cancel', ['reference' => $this->reference, 'phone' => '021 123 4567'])
            ->assertSessionHasErrors('reference')
            ->assertSessionMissing('success');

        $this->assertSame('pending', $this->bookingStatus());
    }

    // GET never changes data: there is no GET route for cancelling.
    public function test_cancel_is_post_only(): void
    {
        $this->get('/my-booking/cancel?reference='.$this->reference.'&phone=0211234567')->assertStatus(405);

        $this->assertSame('pending', $this->bookingStatus());
    }

    // The old "not switched on yet" message is gone.
    public function test_lookup_form_is_switched_on(): void
    {
        $this->get('/my-booking')
            ->assertSee('action="'.route('booking.lookup').'"', false)
            ->assertDontSee('not switched on yet')
            ->assertDontSee('js-coming-soon', false);
    }
}
