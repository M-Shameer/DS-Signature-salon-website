<?php

namespace App\Http\Controllers;

use App\Support\Site\SalonLinks;
use App\Support\Site\SitePhotos;
use Illuminate\View\View;

class PageController extends Controller
{
    use DummyData;

    // Show the "Our Team" page.
    public function team(): View
    {
        return view('pages.team', ['team' => $this->staff()]);
    }

    // Show the gallery page. Picture 1 uses gallery-1.jpg, picture 2 gallery-2.jpg, and so on.
    public function gallery(): View
    {
        $images = $this->galleryImages();

        foreach ($images as $index => $image) {
            // null = no file yet, the tile shows its gradient placeholder.
            $image->photo = SitePhotos::find('gallery-'.($index + 1));
        }

        return view('pages.gallery', [
            'categories' => $this->categories(),
            'images' => $images,
        ]);
    }

    // Show the about page.
    public function about(): View
    {
        return view('pages.about', [
            'testimonials' => $this->testimonials(),
            'aboutImage' => SitePhotos::find('about'), // C3: setting('about_image')
        ]);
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
