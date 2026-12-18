<?php

namespace Tests\Feature\Site;

use App\Models\User;
use App\Services\SettingService;
use Tests\TestCase;

class ContentSettingsTest extends TestCase
{
    use SeedsSiteData;

    // Save the admin settings form (all defaults plus the given changes) as an admin.
    private function saveSettings(array $changes): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'local-test-only-password', 'role' => 'admin', 'is_active' => true]);
        $form = array_merge(SettingService::DEFAULTS, ['auto_confirm' => '0'], $changes);
        foreach (['logo', 'logo_badge', 'hero_image', 'about_image'] as $image) {
            unset($form[$image]);
        }

        $this->actingAs($admin)->put('/admin/settings', $form)->assertSessionHasNoErrors();
    }

    // Text saved in Admin → Settings shows on the home, about and policies pages, escaped, with line breaks.
    public function test_admin_text_shows_on_the_pages(): void
    {
        $this->saveSettings([
            'hero_title' => 'Summer Glow <b>Week</b>',
            'hero_text' => "Line one\nLine two",
            'about_text' => 'Family run since 2010 <script>alert(1)</script>',
            'booking_policy' => 'Book at least a day ahead.',
            'cancellation_policy' => 'Cancel 48 hours before.',
            'privacy_policy' => 'We keep your details private.',
        ]);

        $this->get('/')->assertOk()
            ->assertSee('<h1 class="hero-title">Summer Glow &lt;b&gt;Week&lt;/b&gt;</h1>', false)
            ->assertSee('Line one<br />', false)
            ->assertDontSee('<span class="hero-script">Feel Beautiful</span>', false);

        $this->get('/about')->assertOk()
            ->assertSee('Family run since 2010 &lt;script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('DIS Signature began with a simple idea');

        $this->get('/policies')->assertOk()
            ->assertSee('Book at least a day ahead.')
            ->assertSee('Cancel 48 hours before.')
            ->assertSee('We keep your details private.')
            ->assertDontSee('Draft wording, to be confirmed by the salon.')
            ->assertDontSee('What we collect');
    }

    // Empty settings (or the saved default hero) fall back to the built-in wording.
    public function test_empty_settings_use_the_built_in_text(): void
    {
        $this->saveSettings(['hero_text' => '', 'about_text' => '   ', 'privacy_policy' => '']);

        $this->get('/')->assertOk()
            ->assertSee('<span class="hero-script">Feel Beautiful</span>', false)
            ->assertSee('Book your next appointment online in under a minute.');

        $this->get('/about')->assertOk()->assertSee('DIS Signature began with a simple idea');

        $this->get('/policies')->assertOk()
            ->assertSee('Draft wording, to be confirmed by the salon.')
            ->assertSee('please give at least 24 hours notice')
            ->assertSee('What we collect');
    }
}
