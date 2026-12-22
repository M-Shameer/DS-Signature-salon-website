<?php

namespace Tests\Feature\Site;

use Tests\TestCase;

/**
 * The luxury home design: script heading, trust line, dark testimonials, dividers.
 * Design is checked in the browser; these tests make sure the parts and the rules stay.
 */
class HomeDesignTest extends TestCase
{
    use SeedsSiteData;

    public function test_hero_has_script_heading_trust_line_and_arrow_buttons(): void
    {
        $this->get('/')
            ->assertSee('<span class="hero-script">Feel Beautiful</span>', false)
            ->assertSee('Loved by our clients<span class="visually-hidden">, rated 5 out of 5</span>', false)
            ->assertSee('class="btn btn-primary btn-lg btn-arrow"', false)
            ->assertSee('<i class="bi bi-arrow-right" aria-hidden="true"></i>', false)
            ->assertSee('class="hero-frame"', false);
    }

    // The script font is local (no CDN), licensed, and preloaded only on the home page.
    public function test_script_font_is_local_and_preloaded_on_home(): void
    {
        $this->assertFileExists(public_path('fonts/great-vibes.woff2'));
        $this->assertStringContainsString('Great Vibes', file_get_contents(public_path('fonts/OFL.txt')));

        $preload = '<link rel="preload" href="'.asset('fonts/great-vibes.woff2').'" as="font" type="font/woff2" crossorigin>';
        $this->get('/')->assertSee($preload, false)->assertDontSee('fonts.googleapis.com', false);
        $this->get('/about')->assertDontSee($preload, false);
    }

    public function test_dark_testimonials_section_and_dividers(): void
    {
        $this->get('/')
            ->assertSee('<section class="section section-dark">', false)
            ->assertSee('class="divider mb-5" aria-hidden="true"', false)
            ->assertSee('class="bi bi-quote testimonial-quote" aria-hidden="true"', false);
    }

    // CSP rules: still no inline styles or scripts, even with the new design.
    public function test_home_has_no_inline_styles_or_scripts(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertStringNotContainsString(' style="', $html);
        $this->assertStringNotContainsString('onclick=', $html);
        // Every <script> must load a file (src=) or be the JSON-LD data block.
        preg_match_all('/<script[^>]*>/', $html, $tags);

        foreach ($tags[0] as $tag) {
            $this->assertTrue(
                str_contains($tag, ' src=') || str_contains($tag, 'type="application/ld+json"'),
                'Inline script found: '.$tag
            );
        }
    }
}
