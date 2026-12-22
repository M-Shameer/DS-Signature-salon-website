<?php

namespace Tests\Feature\Site;

use App\Models\Service;
use Tests\TestCase;

class PriceFromTest extends TestCase
{
    use SeedsSiteData;

    // A starting price reads "From $45.00" on the card, the detail page and the booking form.
    public function test_from_price_shows_from(): void
    {
        $service = Service::active()->firstOrFail();
        $service->update(['price' => 45, 'price_is_from' => true]);

        foreach (['/services', '/services/'.$service->slug, '/book'] as $url) {
            $this->get($url)->assertOk()->assertSee('From $45.00');
        }
    }
}
