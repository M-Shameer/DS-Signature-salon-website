<?php
namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminThemeToggleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_layout_renders_accessible_theme_toggle_and_early_theme_script(): void
    {
        $admin = User::create(['name'=>'Test Admin','email'=>'test-admin@example.test','password'=>'local-test-only-password','role'=>'admin','is_active'=>true]);

        $html = $this->actingAs($admin)->get('/admin')->assertOk()->getContent();

        $this->assertStringContainsString('id="themeToggle"', $html);
        $this->assertStringContainsString('aria-label="Dark mode"', $html);
        $this->assertStringContainsString('aria-pressed="false"', $html);
        // theme.js is in <head>, before the stylesheet, and without defer/async.
        $this->assertMatchesRegularExpression('#<script src="[^"]*js/theme\.js"></script>#', $html);
        $this->assertLessThan(strpos($html, 'css/admin.css'), strpos($html, 'js/theme.js'));
    }

    public function test_login_page_renders_theme_toggle_and_early_theme_script(): void
    {
        $html = $this->get('/admin/login')->assertOk()->getContent();

        $this->assertStringContainsString('id="themeToggle"', $html);
        $this->assertStringContainsString('aria-pressed="false"', $html);
        $this->assertMatchesRegularExpression('#<script src="[^"]*js/theme\.js"></script>#', $html);
    }
}
