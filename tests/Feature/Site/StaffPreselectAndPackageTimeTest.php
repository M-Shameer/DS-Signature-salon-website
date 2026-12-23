<?php

namespace Tests\Feature\Site;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Staff;
use Database\Seeders\BusinessHourSeeder;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * "Book with {name}" keeps the stylist, the overlap rule for a stylist's free times,
 * and a package's own booking length (packages.duration_minutes).
 * Every test starts on Monday 07/12/2026 at 8:00 am New Zealand time; Tuesday 08/12 is open 9:00 am – 5:30 pm.
 */
class StaffPreselectAndPackageTimeTest extends TestCase
{
    use SeedsSiteData;

    private Staff $aroha;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(BusinessHourSeeder::class);
        $this->travelTo(Carbon::create(2026, 12, 7, 8, 0, 0, 'Pacific/Auckland'));

        $this->aroha = Staff::where('slug', 'aroha')->firstOrFail();
    }

    private function booking(array $changes = []): array
    {
        return array_merge([
            'item' => 'service:2', // Men's Cut, 30 min
            'staff_id' => (string) $this->aroha->id,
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

    // (a) /book?staff=aroha: Aroha stays selected (not "Any stylist"), also together with ?service=,
    // and the page has the "Stylist: {name} — Change" line booking.js shows when it skips step 2.
    public function test_staff_preselect_is_kept(): void
    {
        $arohaChecked = '/name="staff_id" value="'.$this->aroha->id.'" data-name="Aroha"\s*checked\s*>/';
        $anyChecked = '/name="staff_id" value="" data-name="Any stylist"\s*checked\s*>/';

        $response = $this->get('/book?staff=aroha')->assertOk();
        $this->assertMatchesRegularExpression($arohaChecked, $response->getContent());
        $this->assertDoesNotMatchRegularExpression($anyChecked, $response->getContent());
        $response->assertSee('js-selected-staff', false)->assertSee('js-change-staff', false);

        $response = $this->get('/book?service=balayage&staff=aroha')->assertOk();
        $this->assertMatchesRegularExpression($arohaChecked, $response->getContent());
        $this->assertMatchesRegularExpression('/value="service:6"[^>]*checked\s*>/', $response->getContent());

        // An unknown stylist falls back to "Any stylist".
        $response = $this->get('/book?staff=nobody')->assertOk();
        $this->assertMatchesRegularExpression($anyChecked, $response->getContent());
    }

    // (b) Aroha has a booking 10:00–10:30. A 45-minute service (15-minute slots) fits at 9:15 (ends 10:00)
    // and from 10:30, but no start from 9:30 to 10:15 is offered, because it would overlap.
    public function test_45_minute_service_around_a_booking_for_that_stylist(): void
    {
        Setting::create(['key' => 'slot_interval', 'value' => '15', 'group' => 'booking']);

        $this->post('/book', $this->booking())->assertRedirect();
        $booking = Booking::sole();
        $this->assertSame(['10:00', '10:30'], [substr($booking->start_time, 0, 5), substr($booking->end_time, 0, 5)]);

        $toner = Service::create([
            'category_id' => Service::find(2)->category_id,
            'name' => 'Toner',
            'slug' => 'toner',
            'price' => 45,
            'duration_minutes' => 45,
            'is_active' => true,
        ]);
        $this->aroha->services()->attach($toner->id);

        $slots = $this->getJson('/book/slots?date=2026-12-08&service_id='.$toner->id.'&staff_id='.$this->aroha->id)
            ->assertOk()
            ->json('slots');

        $this->assertContains('09:15', $slots);
        $this->assertContains('10:30', $slots);

        foreach (['09:30', '09:45', '10:00', '10:15'] as $time) {
            $this->assertNotContains($time, $slots);
        }
    }

    // (c) Bridal Glow's services add up to 3 hr 30 min (last start 2:00 pm). With its own
    // duration_minutes = 60 the last start is 4:30 pm and a booking ends one hour later.
    public function test_package_slot_length_uses_the_package_duration(): void
    {
        $this->assertSame('14:00', last($this->getJson('/book/slots?date=2026-12-08&package_id=1')->json('slots')));

        Package::whereKey(1)->update(['duration_minutes' => 60]);

        $this->assertSame('16:30', last($this->getJson('/book/slots?date=2026-12-08&package_id=1')->json('slots')));

        $this->post('/book', $this->booking(['item' => 'package:1', 'staff_id' => '', 'start_time' => '09:00']))
            ->assertRedirect();
        $this->assertSame('10:00', substr(Booking::sole()->end_time, 0, 5));

        // 0 counts as "not set": back to the total of the services.
        Package::whereKey(1)->update(['duration_minutes' => 0]);
        $this->assertSame(210, Package::find(1)->duration_minutes);
    }
}
