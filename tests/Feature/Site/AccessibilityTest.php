<?php

namespace Tests\Feature\Site;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AccessibilityTest extends TestCase
{
    use SeedsSiteData;

    public static function pages(): array
    {
        return PagesTest::publicPages();
    }

    // Every page has exactly one <h1> and every image has an alt attribute.
    #[DataProvider('pages')]
    public function test_one_h1_and_image_alt(string $url): void
    {
        $html = $this->get($url)->getContent();

        $this->assertSame(1, substr_count($html, '<h1'), 'Exactly one h1');

        preg_match_all('/<img\b[^>]*>/', $html, $images);

        foreach ($images[0] as $image) {
            $this->assertStringContainsString('alt="', $image);
        }
    }
}
