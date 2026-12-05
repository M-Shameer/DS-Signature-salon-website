<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    use DummyData;

    // Show the "Our Team" page.
    public function team(): View
    {
        return view('pages.team', ['team' => $this->staff()]);
    }

    // Show the gallery page.
    public function gallery(): View
    {
        return view('pages.gallery', [
            'categories' => $this->categories(),
            'images' => $this->galleryImages(),
        ]);
    }

    // Show the about page.
    public function about(): View
    {
        return view('pages.about', ['testimonials' => $this->testimonials()]);
    }

    // Show the frequently asked questions page.
    public function faq(): View
    {
        return view('pages.faq', ['faqs' => $this->faqs()]);
    }

    // Show the contact page.
    public function contact(): View
    {
        $mapUrl = config('salon.map_url');

        // Only a Google Maps link may be shown in the iframe.
        if (! str_starts_with($mapUrl, 'https://www.google.com/maps/')) {
            $mapUrl = '';
        }

        $whatsappUrl = config('salon.whatsapp_url');

        // Only a real WhatsApp chat link may be used for the button.
        if (! str_starts_with($whatsappUrl, 'https://wa.me/')) {
            $whatsappUrl = '';
        }

        return view('pages.contact', ['mapUrl' => $mapUrl, 'whatsappUrl' => $whatsappUrl]);
    }

    // Show the booking and privacy policies page.
    public function policies(): View
    {
        return view('pages.policies');
    }
}
