<?php

namespace Tests\Feature\Site;

use Tests\TestCase;

/** Light/dark mode: the toggle button and the early theme.js script. */
class DarkModeTest extends TestCase
{
    use SeedsSiteData;

    // The navbar has an accessible sun/moon toggle (hidden until app.js wires it).
    public function test_toggle_button_is_rendered(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="themeToggle"', false)
            ->assertSee('aria-label="Dark mode" aria-pressed="false" hidden', false);
    }

    // theme.js is an external file in <head> without "defer", so there is no colour flash.
    public function test_theme_script_loads_in_the_layout_head(): void
    {
        $html = $this->get('/services')->assertOk()->getContent();
        $head = strstr($html, '</head>', true);

        $this->assertStringContainsString('<script src="'.asset('js/theme.js').'"></script>', $head);
    }

    // Error pages use their own layout, so they need the script too.
    public function test_theme_script_loads_on_error_pages(): void
    {
        $this->get('/this-page-does-not-exist')
            ->assertNotFound()
            ->assertSee('<script src="'.asset('js/theme.js').'"></script>', false);
    }

    // The file exists and saves the choice safely (try/catch around localStorage).
    public function test_theme_script_file_is_safe(): void
    {
        $js = file_get_contents(public_path('js/theme.js'));

        $this->assertStringContainsString('try {', $js);
        $this->assertStringContainsString('prefers-color-scheme: dark', $js);
        $this->assertStringContainsString("setAttribute('data-bs-theme'", $js);
    }
}
