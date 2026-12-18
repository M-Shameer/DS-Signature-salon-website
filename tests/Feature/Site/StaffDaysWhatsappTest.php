<?php

namespace Tests\Feature\Site;

use App\Models\Staff;
use App\Models\StaffLeave;
use App\Models\StaffSchedule;
use App\Services\SlotService;
use Database\Seeders\BusinessHourSeeder;
use Illuminate\Support\Carbon;
use Tests\TestCase;

// Days nobody works are not bookable, and the floating WhatsApp button.
class StaffDaysWhatsappTest extends TestCase
{
    use SeedsSiteData;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(BusinessHourSeeder::class);
        $this->travelTo(Carbon::create(2026, 12, 7, 8, 0, 0, 'Pacific/Auckland')); // a Monday
    }

    // One active staff member who works every weekday; the tests then take days away from her.
    private function onlyStaff(): Staff
    {
        StaffSchedule::query()->delete();
        StaffLeave::query()->delete();
        Staff::query()->update(['is_active' => false]);

        $staff = Staff::create(['name' => 'Solo', 'slug' => 'solo', 'is_active' => true]);
        foreach (range(0, 6) as $day) {
            StaffSchedule::create(['staff_id' => $staff->id, 'day_of_week' => $day, 'is_working' => true, 'start_time' => '09:00', 'end_time' => '17:00']);
        }

        return $staff;
    }

    public function test_date_with_all_staff_on_leave_is_not_bookable(): void
    {
        $staff = $this->onlyStaff();
        StaffLeave::create(['staff_id' => $staff->id, 'date' => '2026-12-08']);

        $dates = app(SlotService::class)->getBookableDates();

        $this->assertNotContains('2026-12-08', $dates);
        $this->assertContains('2026-12-09', $dates);
    }

    public function test_date_stays_bookable_while_another_staff_member_works(): void
    {
        $staff = $this->onlyStaff();
        $other = Staff::create(['name' => 'Other', 'slug' => 'other', 'is_active' => true]);
        StaffSchedule::create(['staff_id' => $other->id, 'day_of_week' => 2, 'is_working' => true, 'start_time' => '09:00', 'end_time' => '17:00']); // Tuesday
        StaffLeave::create(['staff_id' => $staff->id, 'date' => '2026-12-08']);

        $this->assertContains('2026-12-08', app(SlotService::class)->getBookableDates());
    }

    public function test_weekday_nobody_works_is_not_bookable(): void
    {
        $staff = $this->onlyStaff();
        StaffSchedule::where('staff_id', $staff->id)->where('day_of_week', 3)->update(['is_working' => false]);

        $dates = app(SlotService::class)->getBookableDates();

        $this->assertNotContains('2026-12-09', $dates); // Wednesday
        $this->assertContains('2026-12-10', $dates);
    }

    public function test_floating_whatsapp_button_is_rendered_for_md_and_up(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('class="whatsapp-float d-none d-md-flex"', false)
            ->assertSee('target="_blank" rel="noopener noreferrer"', false)
            ->assertSee('aria-label="Chat with us on WhatsApp (opens in a new tab)"', false);
    }

    public function test_floating_whatsapp_button_is_hidden_without_a_url(): void
    {
        config(['salon.whatsapp_url' => '']);

        $this->get('/')->assertOk()->assertDontSee('whatsapp-float', false);
    }

    public function test_floating_whatsapp_button_is_hidden_for_an_unsafe_url(): void
    {
        config(['salon.whatsapp_url' => 'javascript:alert(1)']);

        $this->get('/')->assertOk()->assertDontSee('whatsapp-float', false);
    }
}
