<?php

namespace Tests\Feature;

use App\Mail\BookingCancelled;
use App\Mail\BookingReceived;
use App\Mail\NewBookingAdmin;
use App\Models\Booking;
use App\Models\User;
use App\Services\BookingMailer;
use App\Services\SettingService;
use Database\Seeders\BusinessHourSeeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\Feature\Site\SeedsSiteData;
use Tests\TestCase;

/**
 * Booking emails: the salon hears about every new booking, the customer hears when
 * the admin cancels. Mail::fake() means nothing is really sent.
 * Every test starts on Monday 07/12/2026 at 8:00 am NZ time (demo service 1, stylist Aroha).
 */
class BookingEmailsTest extends TestCase
{
    use SeedsSiteData;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(BusinessHourSeeder::class);
        $this->travelTo(Carbon::create(2026, 12, 7, 8, 0, 0, 'Pacific/Auckland'));
        config(['mail.admin_address' => 'owner@example.test']);
    }

    private function admin(): User
    {
        return User::create(['name' => 'Test Admin', 'email' => 'test-admin@example.test', 'password' => 'local-test-only-password', 'role' => 'admin', 'is_active' => true]);
    }

    // Book online and return the saved booking.
    private function bookOnline(string $email = 'emma@example.co.nz'): Booking
    {
        $this->post('/book', [
            'item' => 'service:1', 'staff_id' => '', 'booking_date' => '2026-12-08', 'start_time' => '10:00',
            'name' => 'Emma Wilson', 'phone' => '021 123 4567', 'email' => $email,
            'customer_notes' => '', 'promo_code' => '', 'agree' => '1', 'website' => '',
        ])->assertRedirect();

        return Booking::latest('id')->firstOrFail();
    }

    public function test_online_booking_emails_the_admin_address_from_env(): void
    {
        Mail::fake();

        $booking = $this->bookOnline();

        Mail::assertSent(NewBookingAdmin::class, fn ($mail) => $mail->hasTo('owner@example.test') && $mail->booking->is($booking));
    }

    public function test_salon_email_setting_is_used_before_env_address(): void
    {
        Mail::fake();
        app(SettingService::class)->set('salon_email', 'salon@example.test');

        $this->bookOnline();

        Mail::assertSent(NewBookingAdmin::class, fn ($mail) => $mail->hasTo('salon@example.test') && ! $mail->hasTo('owner@example.test'));
    }

    public function test_online_booking_emails_the_customer_a_received_message(): void
    {
        Mail::fake();

        $booking = $this->bookOnline();

        Mail::assertSent(BookingReceived::class, function ($mail) use ($booking) {
            $html = $mail->render();

            return $mail->hasTo('emma@example.co.nz') && $mail->booking->is($booking)
                && str_contains($html, $booking->reference) && str_contains($html, '08/12/2026 at 10:00 am');
        });
    }

    public function test_no_received_email_when_customer_has_no_email(): void
    {
        Mail::fake();
        $booking = $this->bookOnline();
        Mail::assertSent(BookingReceived::class, 1);

        // Same rule the mailer uses: no address, no mail.
        $booking->customer->update(['email' => null]);
        app(BookingMailer::class)->received($booking->fresh());

        Mail::assertSent(BookingReceived::class, 1);
    }

    public function test_admin_phone_booking_does_not_send_a_received_email(): void
    {
        Mail::fake();

        $this->actingAs($this->admin())->post('/admin/appointments', [
            'name' => 'Walk In', 'phone' => '021 555 0000', 'email' => 'walk@example.test', 'service_id' => 1,
            'booking_date' => '2026-12-08', 'start_time' => '11:00', 'source' => 'phone',
        ])->assertRedirect();

        Mail::assertNotSent(BookingReceived::class);
    }

    public function test_admin_phone_booking_also_emails_the_salon(): void
    {
        Mail::fake();

        $this->actingAs($this->admin())->post('/admin/appointments', [
            'name' => 'Walk In', 'phone' => '021 555 0000', 'service_id' => 1,
            'booking_date' => '2026-12-08', 'start_time' => '11:00', 'source' => 'phone',
        ])->assertRedirect();

        Mail::assertSent(NewBookingAdmin::class, 1);
    }

    public function test_email_shows_booking_details_safely(): void
    {
        $booking = $this->bookOnline();
        $booking->customer->update(['name' => '<b>Emma</b>']);

        $html = (new NewBookingAdmin($booking->fresh(['customer', 'service', 'staff'])))->render();

        $this->assertStringContainsString($booking->reference, $html);
        $this->assertStringContainsString('08/12/2026 at 10:00 am', $html);
        $this->assertStringContainsString('&lt;b&gt;Emma&lt;/b&gt;', $html);
    }

    public function test_mail_failure_does_not_break_the_booking(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP down'));
        Log::shouldReceive('error')->twice(); // salon mail + customer mail

        $booking = $this->bookOnline();

        $this->assertSame('pending', $booking->status->value);
    }

    public function test_admin_cancel_needs_a_reason(): void
    {
        Mail::fake();
        $booking = $this->bookOnline();

        $this->actingAs($this->admin())
            ->patch('/admin/appointments/'.$booking->id.'/status', ['status' => 'cancelled', 'cancel_reason' => ''])
            ->assertSessionHasErrors('cancel_reason');

        $this->assertSame('pending', $booking->fresh()->status->value);
        Mail::assertNotSent(BookingCancelled::class);
    }

    public function test_admin_cancel_emails_the_customer_with_the_reason(): void
    {
        $booking = $this->bookOnline();
        Mail::fake();

        $this->actingAs($this->admin())
            ->patch('/admin/appointments/'.$booking->id.'/status', ['status' => 'cancelled', 'cancel_reason' => 'Stylist is unwell'])
            ->assertSessionHasNoErrors();

        Mail::assertSent(BookingCancelled::class, function ($mail) {
            return $mail->hasTo('emma@example.co.nz')
                && str_contains($mail->render(), 'Stylist is unwell');
        });
    }

    public function test_no_cancel_email_when_customer_has_no_email(): void
    {
        $booking = $this->bookOnline();
        $booking->customer->update(['email' => null]);
        Mail::fake();

        $this->actingAs($this->admin())
            ->patch('/admin/appointments/'.$booking->id.'/status', ['status' => 'cancelled', 'cancel_reason' => 'Salon closed'])
            ->assertSessionHasNoErrors();

        $this->assertSame('cancelled', $booking->fresh()->status->value);
        Mail::assertNothingSent();
    }

    public function test_confirming_a_booking_sends_no_cancel_email(): void
    {
        $booking = $this->bookOnline();
        Mail::fake();

        $this->actingAs($this->admin())
            ->patch('/admin/appointments/'.$booking->id.'/status', ['status' => 'confirmed'])
            ->assertSessionHasNoErrors();

        Mail::assertNotSent(BookingCancelled::class);
    }
}
