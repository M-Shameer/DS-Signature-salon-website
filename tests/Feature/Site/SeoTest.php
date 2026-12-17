<?php

namespace Tests\Feature\Site;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use SeedsSiteData;

    // A public page has a canonical link and share tags.
    public function test_public_page_has_seo_tags(): void
    {
        $this->get('/book?service=balayage')
            ->assertSee('<html lang="en-NZ">', false)
            ->assertSee('<link rel="canonical" href="'.route('booking.create').'">', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('name="twitter:card"', false)
            ->assertDontSee('noindex');
    }

    public static function privatePages(): array
    {
        return [['/my-booking']]; // the confirmation page is checked in BookingFlowTest
    }

    // Private pages ask search engines not to list them.
    #[DataProvider('privatePages')]
    public function test_private_page_is_noindex(string $url): void
    {
        $this->get($url)
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertDontSee('rel="canonical"', false)
            ->assertDontSee('property="og:url"', false);
    }

    // The salon data is valid JSON with the details from config.
    public function test_salon_schema_is_valid_json(): void
    {
        config([
            'salon.name' => 'Test </script> Salon',
            'salon.social_links' => [],
        ]);

        $html = $this->get('/')->getContent();

        $this->assertSame(1, preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $match));

        $schema = json_decode($match[1], true);

        $this->assertSame('HairSalon', $schema['@type']);
        $this->assertSame('Test </script> Salon', $schema['name']);
        $this->assertSame(config('salon.phone_link'), $schema['telephone']);
        $this->assertCount(2, $schema['openingHoursSpecification']); // Sunday is closed
        $this->assertArrayNotHasKey('sameAs', $schema); // no social links set
    }

    // sameAs lists the social links that have a url, and skips empty ones.
    public function test_salon_schema_lists_social_links(): void
    {
        config(['salon.social_links' => [
            ['name' => 'Facebook', 'icon' => 'facebook', 'url' => ''],
            ['name' => 'TikTok', 'icon' => 'tiktok', 'url' => 'https://www.tiktok.com/@example'],
            ['name' => 'WhatsApp', 'icon' => 'whatsapp', 'url' => 'https://wa.me/6421000000'],
        ]]);

        $html = $this->get('/')->getContent();
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $match);
        $schema = json_decode($match[1], true);

        $this->assertSame(['https://www.tiktok.com/@example', 'https://wa.me/6421000000'], $schema['sameAs']);
    }

    // The sitemap lists public and service pages, not private ones.
    public function test_sitemap_lists_public_pages(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();

        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));

        $xml = simplexml_load_string($response->getContent());
        $urls = [];

        foreach ($xml->url as $url) {
            $urls[] = (string) $url->loc;
        }

        $this->assertContains(route('home'), $urls);
        $this->assertContains(route('services.show', 'balayage'), $urls);
        $this->assertCount(23, $urls); // 11 pages + 12 services
        $this->assertNotContains(route('booking.manage'), $urls);
    }

    // robots.txt keeps robots out of private pages.
    public function test_robots_txt(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertStringContainsString('Disallow: /my-booking', $robots);
        $this->assertStringContainsString('Disallow: /book/confirmed', $robots);
        $this->assertStringContainsString('Sitemap: ', $robots);
    }
}
