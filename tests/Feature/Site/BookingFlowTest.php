<?php

namespace Tests\Feature\Site;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Offer;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\BusinessHourSeeder;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Online booking with the real database (SlotService, PricingService, BookingService).
 * Every test starts on Monday 07/12/2026 at 8:00 am New Zealand time.
 * Demo catalogue: service 1 = Women's Cut & Blow Dry ($85, 60 min), service 2 = Men's Cut ($40, 30 min),
 * service 6 = Balayage ($220, 180 min), service 7 = Signature Facial ($120), service 10 = Bridal Makeup,
 * package 1 = Bridal Glow (3 hr 30 min), package 2 = Colour Refresh ($220). One stylist: Aroha.
 * Opening hours: Mon–Fri 9:00 am – 5:30 pm, Sat 9:00 am – 4:00 pm, Sunday closed.
 */
class BookingFlowTest extends TestCase
{
    use SeedsSiteData;

    protected function setUp(): void
    {
        parent::setUp();

        // SeedsSiteData removes the opening hours; the free times need them.
        $this->seed(BusinessHourSeeder::class);

        $this->travelTo(Carbon::create(2026, 12, 7, 8, 0, 0, 'Pacific/Auckland'));
    }

    // A correct booking the tests can change one field at a time (Tuesday 08/12/2026, 10:00 am).
    private function validBooking(array $changes = []): array
    {
        return array_merge([
            'item' => 'service:1',
            'staff_id' => '',
            'booking_date' => '2026-12-08',
            'start_time' => '10:00',
            'name' => 'Emma Wilson',
            'phone' => '021 123 4567',
            'email' => 'emma@example.co.nz',
            'customer_notes' => '',
            'promo_code' => '',
            'agree' => '1',
            'website' => '',
        ], $changes);
    }

    // ---------- The form ----------

    public function test_form_posts_to_the_real_route(): void
    {
        $this->get('/book?service=balayage')
            ->assertOk()
            ->assertSee('action="'.route('booking.store').'"', false)
            ->assertSee('value="service:6" required', false)
            ->assertSee('data-url="'.route('booking.slots').'"', false)
            ->assertSee('data-url="'.route('booking.price').'"', false)
            ->assertDontSee('not switched on yet')
            ->assertDontSee('coming soon');
    }

    // "Book this" on a service: that service is already selected, with a "Change" line for booking.js.
    public function test_preselected_service_is_marked_selected(): void
    {
        $response = $this->get('/book?service=balayage')->assertOk();

        $this->assertMatchesRegularExpression('/value="service:6"[^>]*checked\s*>/', $response->getContent());
        $this->assertDoesNotMatchRegularExpression('/value="service:1"[^>]*checked\s*>/', $response->getContent());
        $response->assertSee('js-selected-item', false)
            ->assertSee('Want more than one service? Choose a package, or mention it in the notes.');
    }

    // Step 5 has a place for the promo message and a (hidden) discount line for booking.js.
    public function test_details_step_has_promo_message_and_discount_line(): void
    {
        $this->get('/book')
            ->assertSee('id="promo-message" class="form-text" role="status" aria-live="polite"', false)
            ->assertSee('<p class="mb-1 js-discount-row" hidden>Discount: <strong data-summary="discount"></strong></p>', false);
    }

    // Admin switches a service off: it is no longer on the form and cannot be booked.
    public function test_inactive_service_cannot_be_booked(): void
    {
        Service::whereKey(6)->update(['is_active' => false]);

        $this->get('/book')->assertDontSee('value="service:6"', false);
        $this->post('/book', $this->validBooking(['item' => 'service:6']))->assertSessionHasErrors('service_id');
        $this->assertSame(0, Booking::count());
    }

    // ---------- Free times (GET /book/slots) ----------

    public function test_slots_are_every_30_minutes_and_end_before_closing(): void
    {
        $slots = $this->getJson('/book/slots?date=2026-12-08&service_id=2')->assertOk()->json('slots');

        $this->assertSame('09:00', $slots[0]);
        $this->assertSame('09:30', $slots[1]);
        $this->assertSame('17:00', end($slots)); // 30 min service, closes 5:30 pm

        // A 3-hour balayage must finish by 5:30 pm, so the last start is 2:30 pm.
        $slots = $this->getJson('/book/slots?date=2026-12-08&service_id=6')->json('slots');
        $this->assertSame('14:30', end($slots));
    }

    // A long package (Bridal Glow, 3 hr 30 min) still gets a start every 30 minutes on a free day:
    // 9:00 am up to 2:00 pm, because 2:00 pm + 3.5 hours = 5:30 pm closing.
    public function test_long_package_gets_many_slots(): void
    {
        $slots = $this->getJson('/book/slots?date=2026-12-11&package_id=1')->assertOk()->json('slots');

        $this->assertSame(
            ['09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '12:00', '12:30', '13:00', '13:30', '14:00'],
            $slots
        );
    }

    // One stylist: a booking in the middle of the day blocks every long slot that would overlap it.
    // Bridal Makeup 12:30–2:00 pm leaves Bridal Glow only 9:00 am (ends 12:30) and 2:00 pm (ends 5:30).
    public function test_long_package_around_a_midday_booking(): void
    {
        $this->post('/book', $this->validBooking([
            'item' => 'service:10',
            'booking_date' => '2026-12-11',
            'start_time' => '12:30',
        ]))->assertRedirect();

        $this->assertSame(['09:00', '14:00'], $this->getJson('/book/slots?date=2026-12-11&package_id=1')->json('slots'));

        // Another day is not affected.
        $this->assertCount(11, $this->getJson('/book/slots?date=2026-12-10&package_id=1')->json('slots'));
    }

    public function test_no_slots_on_closed_day_past_day_or_too_far_ahead(): void
    {
        $this->getJson('/book/slots?date=2026-12-13&service_id=1')->assertExactJson(['slots' => []]); // Sunday
        $this->getJson('/book/slots?date=2026-12-06&service_id=1')->assertExactJson(['slots' => []]); // yesterday
        $this->getJson('/book/slots?date=2027-03-01&service_id=1')->assertExactJson(['slots' => []]); // > 60 days
    }

    // Times that have passed, and times inside the 2-hour minimum notice, are not offered.
    public function test_times_too_soon_today_are_not_offered(): void
    {
        $this->travelTo(Carbon::create(2026, 12, 7, 10, 10, 0, 'Pacific/Auckland'));

        $slots = $this->getJson('/book/slots?date=2026-12-07&service_id=2')->json('slots');

        $this->assertSame('12:30', $slots[0]);
    }

    public function test_slots_route_validates_its_input(): void
    {
        $this->getJson('/book/slots?service_id=1')->assertStatus(422);                         // no date
        $this->getJson('/book/slots?date=08-12-2026&service_id=1')->assertStatus(422);          // wrong format
        $this->getJson('/book/slots?date=2026-12-08')->assertStatus(422);                       // no item
        $this->getJson('/book/slots?date=2026-12-08&service_id=1&package_id=2')->assertStatus(422); // both
    }

    // The JSON has only the times: no staff ids, no end times, no bookings.
    public function test_slots_json_has_only_times(): void
    {
        $this->getJson('/book/slots?date=2026-12-08&service_id=1')
            ->assertJsonPath('slots.0', '09:00')
            ->assertJsonMissingPath('slots.0.start_time');
    }

    // ---------- Price (GET /book/price) ----------

    public function test_price_with_percent_and_fixed_codes(): void
    {
        $this->getJson('/book/price?service_id=1&code=welcome20')
            ->assertJson(['original' => 85, 'discount' => 17, 'final' => 68, 'code_applied' => true, 'message' => 'Promo code applied.']);

        $this->getJson('/book/price?service_id=7&code=GLOW20')
            ->assertJson(['original' => 120, 'discount' => 20, 'final' => 100, 'code_applied' => true]);
    }

    // Both demo codes are for services only, so a package gets no discount.
    public function test_unknown_or_wrong_item_code_gives_no_discount(): void
    {
        foreach (['NOPE', 'GLOW20'] as $code) {
            $this->getJson('/book/price?service_id=1&code='.$code)
                ->assertJson(['original' => 85, 'discount' => 0, 'final' => 85, 'code_applied' => false])
                ->assertJsonPath('message', 'This promo code is not valid for your choice, or it has expired.');
        }

        $this->getJson('/book/price?package_id=2&code=WELCOME20')
            ->assertJson(['original' => 220, 'discount' => 0, 'final' => 220, 'code_applied' => false]);
    }

    public function test_price_route_returns_only_what_the_page_needs(): void
    {
        $json = $this->getJson('/book/price?service_id=1&code=WELCOME20')->json();

        $this->assertSame(['original', 'discount', 'final', 'code_applied', 'message'], array_keys($json));
        $this->getJson('/book/price?service_id=1&code=<script>')->assertStatus(422);
        $this->getJson('/book/price?service_id=99')->assertStatus(422); // unknown service
    }

    // ---------- Saving (POST /book) ----------

    public function test_valid_booking_is_saved_and_confirmed(): void
    {
        $response = $this->post('/book', $this->validBooking());

        $booking = Booking::with('customer')->sole();
        $response->assertRedirect(route('booking.confirmed', $booking->reference));
        $this->assertMatchesRegularExpression('/^DS-[A-Z0-9]{12}$/', $booking->reference);
        $this->assertSame('pending', $booking->status->value);
        $this->assertSame('online', $booking->source->value);
        $this->assertSame('10:00:00', $booking->start_time);
        $this->assertSame('11:00:00', $booking->end_time);
        $this->assertSame('+64211234567', $booking->customer->phone);

        $this->get(route('booking.confirmed', $booking->reference))
            ->assertOk()
            ->assertSee($booking->reference)
            ->assertSee('Women&#039;s Cut &amp; Blow Dry', false)
            ->assertSee('Aroha')
            ->assertSee('Tue 08/12/2026')
            ->assertSee('10:00 am')
            ->assertSee('$85.00')
            ->assertSee('Pending')
            ->assertSee('noindex', false)
            ->assertDontSee('sample');
    }

    // Price fields sent by the browser are not in the rules, so they never reach the booking.
    public function test_tampered_price_from_the_browser_is_ignored(): void
    {
        $this->post('/book', $this->validBooking([
            'price' => '1.00',
            'original_price' => '1.00',
            'discount_amount' => '85.00',
            'final_price' => '0.00',
            'offer_id' => '1',
            'status' => 'confirmed',
        ]))->assertRedirect();

        $booking = Booking::sole();
        $this->assertEquals(85, $booking->original_price);
        $this->assertEquals(0, $booking->discount_amount);
        $this->assertEquals(85, $booking->final_price);
        $this->assertNull($booking->offer_id);
        $this->assertSame('pending', $booking->status->value);
    }

    public function test_promo_code_is_applied_on_the_server(): void
    {
        $this->post('/book', $this->validBooking(['promo_code' => 'WELCOME20']))->assertRedirect();

        $booking = Booking::sole();
        $this->assertEquals(17, $booking->discount_amount);
        $this->assertEquals(68, $booking->final_price);
        $this->assertSame(Offer::where('code', 'WELCOME20')->value('id'), $booking->offer_id);
        $this->assertSame(1, Offer::where('code', 'WELCOME20')->value('used_count'));
    }

    public function test_bad_promo_code_is_refused_on_the_form(): void
    {
        $this->post('/book', $this->validBooking(['promo_code' => 'NOPE']))
            ->assertRedirect(route('booking.create'))
            ->assertSessionHasErrors(['promo_code' => 'This promo code is not valid for your choice, or it has expired.']);

        $this->assertSame(0, Booking::count());
    }

    // Double booking: the same time (or an overlapping one) cannot be booked twice.
    public function test_double_booking_is_refused(): void
    {
        $this->post('/book', $this->validBooking())->assertRedirect();

        $this->post('/book', $this->validBooking(['name' => 'Second Person', 'phone' => '022 765 4321']))
            ->assertRedirect(route('booking.create'))
            ->assertSessionHasErrors(['start_time' => 'This time is no longer available. Choose another time.']);

        // Choosing the stylist by name does not get round it either.
        $this->post('/book', $this->validBooking(['staff_id' => '1', 'phone' => '022 765 4321']))->assertSessionHasErrors('start_time');

        // 9:30–10:30 overlaps the 10:00–11:00 booking.
        $this->post('/book', $this->validBooking(['start_time' => '09:30']))->assertSessionHasErrors('start_time');

        $this->assertSame(1, Booking::count());

        $slots = $this->getJson('/book/slots?date=2026-12-08&service_id=1')->json('slots');
        $this->assertNotContains('10:00', $slots);
        $this->assertNotContains('09:30', $slots);
        $this->assertContains('09:00', $slots);
        $this->assertContains('11:00', $slots);
    }

    // A customer the salon has blocked cannot book online; the message shows on the form.
    public function test_blocked_customer_cannot_book(): void
    {
        Customer::create(['name' => 'Blocked Person', 'phone' => '+64211234567', 'is_blocked' => true]);

        // Another phone format of the same number is still caught.
        $this->post('/book', $this->validBooking(['phone' => '+64 21 123 4567']))
            ->assertRedirect(route('booking.create'))
            ->assertSessionHasErrors(['phone' => 'Unable to make this booking. Please contact the salon.']);

        $this->assertSame(0, Booking::count());
    }

    // An online booking shows up in the admin panel's appointments list.
    public function test_online_booking_appears_in_admin_appointments(): void
    {
        $this->post('/book', $this->validBooking())->assertRedirect();
        $booking = Booking::sole();

        $admin = User::create([
            'name' => 'Test Admin', 'email' => 'test-admin@example.test',
            'password' => 'local-test-only-password', 'role' => 'admin', 'is_active' => true,
        ]);

        $this->actingAs($admin)->get('/admin/appointments')
            ->assertOk()
            ->assertSee($booking->reference)
            ->assertSee('Emma Wilson');
    }

    public function test_booking_validation_errors(): void
    {
        $this->post('/book', $this->validBooking([
            'item' => '',
            'booking_date' => '2026-12-01',
            'start_time' => '9am',
            'name' => '',
            'phone' => '555',
            'email' => 'not-an-email',
            'customer_notes' => str_repeat('a', 501),
            'agree' => '',
        ]))->assertSessionHasErrors([
            'item', 'booking_date', 'start_time', 'name', 'phone', 'email', 'customer_notes', 'agree',
        ]);

        $this->post('/book', $this->validBooking(['item' => 'service:99']))->assertSessionHasErrors('service_id');
        $this->post('/book', $this->validBooking(['item' => 'staff:1']))->assertSessionHasErrors('item');
        $this->post('/book', $this->validBooking(['staff_id' => '42']))->assertSessionHasErrors('staff_id');

        // A closed day (Sunday) passes the date rules but has no free time.
        $this->post('/book', $this->validBooking(['booking_date' => '2026-12-13']))->assertSessionHasErrors('start_time');

        $this->assertSame(0, Booking::count());
    }

    // The form comes back with the visitor's input and the step errors.
    public function test_errors_come_back_with_old_input(): void
    {
        $this->followingRedirects()
            ->from('/book')
            ->post('/book', $this->validBooking(['phone' => '555']))
            ->assertSee('js-booking-errors', false)
            // booking.js removes the message by this id once the phone is changed
            ->assertSee('id="phone-error"', false)
            ->assertSee('value="Emma Wilson"', false)
            ->assertSee('value="service:1" required', false)
            ->assertSee('data-old-time="10:00"', false)
            ->assertSee('Please enter a New Zealand phone number');
    }

    public function test_honeypot_rejects_bots(): void
    {
        $this->post('/book', $this->validBooking(['website' => 'http://spam.example']))
            ->assertSessionHasErrors('website');

        $this->assertSame(0, Booking::count());
    }

    public function test_booking_submit_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/book', $this->validBooking(['name' => '']));
        }

        $this->post('/book', $this->validBooking())->assertStatus(429)->assertSee('Too many');
    }

    public function test_json_routes_are_rate_limited(): void
    {
        for ($i = 0; $i < 60; $i++) {
            $this->getJson('/book/slots?date=2026-12-08&service_id=1')->assertOk();
        }

        $this->getJson('/book/price?service_id=1')->assertStatus(429);
    }

    // ---------- Confirmation page ----------

    public function test_confirmation_page_needs_a_booking_from_this_session(): void
    {
        $this->get('/book/confirmed/DS-ABCDEFGHJKMN')->assertNotFound();

        $this->post('/book', $this->validBooking());
        $reference = Booking::sole()->reference;

        // Another visitor (a new session) cannot open it.
        $this->flushSession();
        $this->get(route('booking.confirmed', $reference))->assertNotFound();
    }
}
