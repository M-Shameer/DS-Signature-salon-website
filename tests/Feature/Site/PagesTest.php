<?php

namespace Tests\Feature\Site;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesTest extends TestCase
{
    public static function publicPages(): array
    {
        $urls = [
            '/', '/services', '/services/balayage', '/packages', '/offers', '/team', '/gallery', '/about',
            '/faq', '/contact', '/policies', '/book', '/book/confirmed/DIS-7K4Q2M', '/my-booking',
        ];

        return array_combine($urls, array_map(fn (string $url) => [$url], $urls));
    }

    // Every public page opens.
    #[DataProvider('publicPages')]
    public function test_page_returns_200(string $url): void
    {
        $this->get($url)->assertOk();
    }
}
