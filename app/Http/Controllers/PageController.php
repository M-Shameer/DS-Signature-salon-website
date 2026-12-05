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
        return view('pages.contact', ['openingHours' => $this->openingHours()]);
    }

    // Show the booking page (placeholder until phase C4).
    public function book(): View
    {
        return view('booking.create');
    }

    // Show the "manage my booking" page (placeholder until phase C5).
    public function myBooking(): View
    {
        return view('booking.manage');
    }

    // Show the booking and privacy policies page.
    public function policies(): View
    {
        return view('pages.policies');
    }
}
