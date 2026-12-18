<?php

namespace Tests\Feature\Site;

use App\Models\Category;
use App\Models\ClosedDate;
use App\Models\User;
use App\Services\SlotService;
use Database\Seeders\BusinessHourSeeder;
use Illuminate\Support\Carbon;
use Tests\TestCase;

// Part-day closures (2–4 pm) and the home category strip.
class PartialClosuresTest extends TestCase
{
    use SeedsSiteData;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(BusinessHourSeeder::class);
        $this->travelTo(Carbon::create(2026, 12, 7, 8, 0, 0, 'Pacific/Auckland'));
    }

    public function test_slots_overlapping_a_part_day_closure_are_hidden(): void
    {
        ClosedDate::create(['date' => '2026-12-08', 'start_time' => '14:00', 'end_time' => '16:00']);

        $slots = $this->getJson('/book/slots?date=2026-12-08&service_id=2')->assertOk()->json('slots');

        $this->assertContains('10:00', $slots);
        $this->assertNotContains('14:00', $slots);
        $this->assertNotContains('15:30', $slots);
        $this->assertContains('16:00', $slots);
    }

    public function test_part_day_closure_keeps_the_date_bookable_but_full_day_removes_it(): void
    {
        ClosedDate::create(['date' => '2026-12-08', 'start_time' => '14:00', 'end_time' => '16:00']);
        ClosedDate::create(['date' => '2026-12-09']);

        $dates = app(SlotService::class)->getBookableDates();

        $this->assertContains('2026-12-08', $dates);
        $this->assertNotContains('2026-12-09', $dates);
    }

    public function test_admin_form_rejects_end_before_start(): void
    {
        $this->actingAs(User::create(['name' => 'Test Admin', 'email' => 'pc-admin@example.test', 'password' => 'local-test-only-password', 'role' => 'admin', 'is_active' => true]))
            ->post('/admin/closed-dates', ['date' => '2026-12-10', 'start_time' => '16:00', 'end_time' => '14:00'])
            ->assertSessionHasErrors('end_time');
    }

    public function test_home_strip_hides_categories_without_active_services(): void
    {
        Category::create(['name' => 'Empty Corner', 'slug' => 'empty-corner', 'sort_order' => 99, 'is_active' => true]);

        $this->get('/')->assertOk()->assertDontSee('Empty Corner');
    }
}
