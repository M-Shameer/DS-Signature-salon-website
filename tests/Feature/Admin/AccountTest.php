<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    private function admin(string $email = 'test-admin@example.test'): User
    {
        return User::create(['name' => 'Test Admin', 'email' => $email, 'password' => 'local-test-only-password', 'role' => 'admin', 'is_active' => true]);
    }

    public function test_wrong_current_password_is_refused(): void
    {
        $user = $this->admin();

        $this->actingAs($user)->put('/admin/account', [
            'name' => 'Changed',
            'email' => 'changed@example.test',
            'current_password' => 'wrong-password-value',
            'password' => 'Brand-New-Password-123',
            'password_confirmation' => 'Brand-New-Password-123',
        ])->assertSessionHasErrors('current_password');

        $user->refresh();
        $this->assertSame('Test Admin', $user->name);
        $this->assertTrue(Hash::check('local-test-only-password', $user->password));
    }

    public function test_admin_can_update_account_and_password(): void
    {
        $user = $this->admin();

        $this->actingAs($user)->put('/admin/account', [
            'name' => 'Changed',
            'email' => 'changed@example.test',
            'current_password' => 'local-test-only-password',
            'password' => 'Brand-New-Password-123',
            'password_confirmation' => 'Brand-New-Password-123',
        ])->assertRedirect('/admin/account')->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('Changed', $user->name);
        $this->assertSame('changed@example.test', $user->email);
        $this->assertTrue(Hash::check('Brand-New-Password-123', $user->password));
        $this->assertTrue(ActivityLog::where('action', 'admin_account_updated')->exists());
    }

    public function test_short_password_and_duplicate_email_are_rejected(): void
    {
        $user = $this->admin();
        $this->admin('other@example.test');

        $this->actingAs($user)->put('/admin/account', [
            'name' => 'Test Admin',
            'email' => 'other@example.test',
            'current_password' => 'local-test-only-password',
            'password' => 'short',
            'password_confirmation' => 'short',
        ])->assertSessionHasErrors(['email', 'password']);
    }
}
