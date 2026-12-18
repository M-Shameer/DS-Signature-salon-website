<?php

namespace Tests\Feature\Site;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BrandLogoTest extends TestCase
{
    use SeedsSiteData;

    public static function publicPages(): array
    {
        $urls = [
            '/', '/services', '/services/balayage', '/packages', '/offers', '/team', '/gallery', '/about',
            '/faq', '/contact', '/policies', '/book', '/my-booking',
        ];

        return array_combine($urls, array_map(fn (string $url) => [$url], $urls));
    }

    // The footer shows the official logo with its real proportions and an alt text.
    public function test_footer_shows_official_logo(): void
    {
        $this->get('/')
            ->assertSee('src="'.asset('images/site/logo-official.webp').'"', false)
            ->assertSee('class="footer-logo" width="220" height="150" loading="lazy"', false)
            ->assertSee('alt="'.e(config('salon.name')).' logo"', false);
    }

    // The share tags use the 1200x630 picture and the big Twitter/X card.
    public function test_share_tags_use_og_image(): void
    {
        $image = asset('images/site/og-image.jpg');

        $this->get('/about')
            ->assertSee('<meta property="og:image" content="'.$image.'">', false)
            ->assertSee('<meta property="og:image:width" content="1200">', false)
            ->assertSee('<meta property="og:image:height" content="630">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertSee('<meta name="twitter:image" content="'.$image.'">', false);
    }

    // The HairSalon data points to the official logo and the share picture.
    public function test_salon_schema_has_logo_and_image(): void
    {
        $html = $this->get('/')->getContent();
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $match);
        $schema = json_decode($match[1], true);

        $this->assertSame(asset('images/site/logo-official.webp'), $schema['logo']);
        $this->assertSame(asset('images/site/og-image.jpg'), $schema['image']);
    }

    // The About page shows the official logo big on a dark band.
    public function test_about_page_shows_salon_sign(): void
    {
        $this->get('/about')
            ->assertSee('<section class="section section-dark">', false)
            ->assertSee('Our salon sign')
            ->assertSee('class="brand-sign" width="800" height="545"', false);
    }

    // Error pages show the round badge.
    public function test_error_page_shows_badge(): void
    {
        $this->get('/no-such-page')
            ->assertNotFound()
            ->assertSee('src="'.asset('images/site/logo-badge.png').'"', false);
    }

    // The old footer logo file was deleted, so no page may still point to it.
    #[DataProvider('publicPages')]
    public function test_no_page_uses_old_logo(string $url): void
    {
        $this->get($url)->assertOk()->assertDontSee('logo-full-dark');
    }
}
