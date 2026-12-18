<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Faq;
use App\Models\GalleryImage;
use App\Models\Staff;
use App\Models\Testimonial;
use App\Support\Site\SalonLinks;
use App\Support\Site\SitePhotos;
use App\Support\Site\SiteText;
use Illuminate\View\View;

class PageController extends Controller
{
    // Show the "Our Team" page with the active stylists.
    public function team(): View
    {
        return view('pages.team', ['team' => Staff::active()->orderBy('sort_order')->get()]);
    }

    // Show the gallery page: 12 active pictures per page, uploaded in the admin panel.
    public function gallery(): View
    {
        $images = GalleryImage::active()->orderBy('sort_order')->paginate(12);

        foreach ($images as $index => $image) {
            // {url, width, height}, or null when the file is missing (the tile shows a gradient).
            $image->photo = SitePhotos::fromStorage($image->image);
            // One of the 4 gradient colours for the placeholder tile.
            $image->tone = $index % 4 + 1;
        }

        return view('pages.gallery', [
            'categories' => Category::active()->orderBy('sort_order')->get(),
            'images' => $images,
        ]);
    }

    // Show the about page.
    public function about(): View
    {
        return view('pages.about', [
            'testimonials' => Testimonial::approved()->orderBy('sort_order')->get(),
            'aboutImage' => SitePhotos::fromSetting('about_image', 'about'),
            'logoUrl' => SitePhotos::logoUrl(),
            'aboutText' => SiteText::get('about_text'), // null = the built-in story text
        ]);
    }

    // Show the frequently asked questions page (active questions only).
    public function faq(): View
    {
        return view('pages.faq', ['faqs' => Faq::active()->orderBy('sort_order')->get()]);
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
        // Each policy from Admin → Settings; null = the built-in draft wording for that part.
        $bookingPolicy = SiteText::get('booking_policy');
        $cancellationPolicy = SiteText::get('cancellation_policy');
        $privacyPolicy = SiteText::get('privacy_policy');

        return view('pages.policies', [
            'bookingPolicy' => $bookingPolicy,
            'cancellationPolicy' => $cancellationPolicy,
            'privacyPolicy' => $privacyPolicy,
            // The "draft wording" note shows while any part still uses the built-in text.
            'showDraftNote' => ! ($bookingPolicy && $cancellationPolicy && $privacyPolicy),
        ]);
    }
}
