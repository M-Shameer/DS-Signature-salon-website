<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\BusinessHourSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Feature\Site\SeedsSiteData;
use Tests\TestCase;

/**
 * Checks added for the client hand-over: 403 page, security headers, admin login lockout,
 * password strength, booking status values and image-only uploads.
 */
class SecurityHardeningTest extends TestCase
{
    use SeedsSiteData;

    private function admin(string $email = 'test-admin@example.test'): User
    {
        return User::create(['name' => 'Test Admin', 'email' => $email, 'password' => 'local-test-only-password', 'role' => 'admin', 'is_active' => true]);
    }

    // 403 page

    public function test_403_page_uses_the_site_error_layout(): void
    {
        Route::get('/test-forbidden', fn () => abort(403, 'internal reason'));

        $this->get('/test-forbidden')
            ->assertForbidden()
            ->assertSee('Access denied')
            ->assertSee(route('home'))
            ->assertSee(route('contact'))
            ->assertDontSee('internal reason');
    }

    public function test_staff_user_on_admin_page_sees_403_page(): void
    {
        $staff = User::create(['name' => 'Staff', 'email' => 'staff@example.test', 'password' => 'local-test-only-password', 'role' => 'staff', 'is_active' => true]);

        $this->actingAs($staff)->get('/admin')->assertForbidden()->assertSee('Access denied');
    }

    // Security headers

    public function test_admin_pages_send_strict_headers(): void
    {
        $response = $this->actingAs($this->admin())->get('/admin');

        $response->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    }

    public function test_admin_login_page_is_not_indexed(): void
    {
        $this->get('/admin/login')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_site_pages_do_not_send_admin_only_headers(): void
    {
        $this->get('/')->assertOk()
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeaderMissing('X-Robots-Tag');
    }

    public function test_no_hsts_outside_production(): void
    {
        $this->get('https://localhost/')->assertHeaderMissing('Strict-Transport-Security');
        $this->get('https://localhost/admin/login')->assertHeaderMissing('Strict-Transport-Security');
    }

    public function test_hsts_only_over_https_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->get('https://localhost/')->assertHeader('Strict-Transport-Security', 'max-age=31536000');
        $this->get('https://localhost/admin/login')->assertHeader('Strict-Transport-Security', 'max-age=31536000');
        $this->get('http://localhost/')->assertHeaderMissing('Strict-Transport-Security');
    }

    // Admin login lockout

    public function test_admin_login_locks_after_five_wrong_passwords_and_logs_without_password(): void
    {
        $this->admin();
        $this->freezeSecond();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'test-admin@example.test', 'password' => 'Wrong-Secret-'.$i])
                ->assertSessionHasErrors('email');
        }

        // Even the right password is refused while locked.
        $this->post('/admin/login', ['email' => 'test-admin@example.test', 'password' => 'local-test-only-password'])
            ->assertSessionHasErrors(['email' => 'Too many login attempts. Please try again in 60 seconds.']);
        $this->assertGuest();

        $this->assertSame(5, ActivityLog::where('action', 'admin_login_failed')->count());
        $this->assertSame(1, ActivityLog::where('action', 'admin_login_locked')->count());
        $this->assertFalse(ActivityLog::where('description', 'like', '%Wrong-Secret%')->exists());
        $this->assertFalse(ActivityLog::where('description', 'like', '%local-test-only-password%')->exists());
    }

    public function test_lockout_is_per_email(): void
    {
        $this->admin();
        $this->admin('second-admin@example.test');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'test-admin@example.test', 'password' => 'wrong']);
        }

        $this->post('/admin/login', ['email' => 'second-admin@example.test', 'password' => 'local-test-only-password'])
            ->assertRedirect('/admin');
    }

    // Passwords

    public static function weakPasswords(): array
    {
        return [
            'too short' => ['Ab1!xyz'],
            'no upper case' => ['lowercase-only-1'],
            'no lower case' => ['UPPERCASE-ONLY-1'],
            'no number' => ['No-Numbers-Here'],
            'no symbol' => ['NoSymbols123'],
        ];
    }

    #[DataProvider('weakPasswords')]
    public function test_weak_password_is_rejected(string $password): void
    {
        $user = $this->admin();

        $this->actingAs($user)->put('/admin/account', [
            'name' => 'Test Admin',
            'email' => 'test-admin@example.test',
            'current_password' => 'local-test-only-password',
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertSessionHasErrors('password');
    }

    public function test_eight_character_strong_password_is_accepted(): void
    {
        $user = $this->admin();

        $this->actingAs($user)->put('/admin/account', [
            'name' => 'Test Admin',
            'email' => 'test-admin@example.test',
            'current_password' => 'local-test-only-password',
            'password' => 'Ab1!wxyz',
            'password_confirmation' => 'Ab1!wxyz',
        ])->assertSessionHasNoErrors();
    }

    // Booking status

    public function test_invalid_booking_status_change_is_rejected(): void
    {
        $this->seed(BusinessHourSeeder::class);
        $this->travelTo(Carbon::create(2026, 12, 7, 8, 0, 0, 'Pacific/Auckland'));

        $this->post('/book', [
            'item' => 'service:1', 'staff_id' => '', 'booking_date' => '2026-12-08', 'start_time' => '10:00',
            'name' => 'Emma Wilson', 'phone' => '021 123 4567', 'email' => 'emma@example.co.nz',
            'customer_notes' => '', 'promo_code' => '', 'agree' => '1', 'website' => '',
        ])->assertRedirect();
        $booking = Booking::latest('id')->firstOrFail();
        $before = $booking->status->value;

        $this->actingAs($this->admin())
            ->patch("/admin/appointments/{$booking->id}/status", ['status' => 'approved-by-hacker'])
            ->assertSessionHasErrors('status');

        $this->assertSame($before, $booking->fresh()->status->value);
    }

    // Uploads

    public function test_non_image_upload_is_rejected(): void
    {
        $this->actingAs($this->admin())->post('/admin/services', [
            'category_id' => Category::query()->value('id'), 'name' => 'Upload Test Cut', 'price' => 50,
            'duration_minutes' => 30, 'is_active' => 1,
            'image' => UploadedFile::fake()->create('script.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors('image');

        $this->assertFalse(Service::where('name', 'Upload Test Cut')->exists());
    }

    public function test_oversized_image_dimensions_are_rejected(): void
    {
        $this->actingAs($this->admin())->post('/admin/services', [
            'category_id' => Category::query()->value('id'), 'name' => 'Huge Image Cut', 'price' => 50,
            'duration_minutes' => 30, 'is_active' => 1,
            'image' => UploadedFile::fake()->image('huge.png', 6001, 100),
        ])->assertSessionHasErrors('image');
    }

    public function test_description_longer_than_5000_characters_is_rejected(): void
    {
        $this->actingAs($this->admin())->post('/admin/services', [
            'category_id' => Category::query()->value('id'), 'name' => 'Long Text Cut', 'price' => 50,
            'duration_minutes' => 30, 'is_active' => 1,
            'description' => str_repeat('a', 5001),
        ])->assertSessionHasErrors('description');
    }
}
