<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    use DummyData;

    // Return sitemap.xml: every public page and every service page, for search engines.
    public function index(): Response
    {
        // Private pages (my booking, booking confirmed) are left out on purpose.
        $urls = [
            route('home'),
            route('about'),
            route('services.index'),
            route('packages.index'),
            route('offers.index'),
            route('team.index'),
            route('gallery.index'),
            route('contact'),
            route('faq'),
            route('policies'),
            route('booking.create'),
        ];

        foreach ($this->services() as $service) {
            $urls[] = route('services.show', $service->slug);
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".view('pages.sitemap', ['urls' => $urls])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
