<?php

namespace App\Http\Controllers;

use App\Support\Site\SalonLinks;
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
        // SalonLinks gives back '' for any link that is not a real Google Maps / WhatsApp link.
        return view('pages.contact', [
            'mapUrl' => SalonLinks::mapUrl(),
            'directionsUrl' => SalonLinks::directionsUrl(),
            'whatsappUrl' => SalonLinks::whatsappUrl(),
        ]);
    }

    // Show the booking and privacy policies page.
    public function policies(): View
    {
        return view('pages.policies');
    }
}
