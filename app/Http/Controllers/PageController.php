<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    // Show the home page.
    public function home(): View
    {
        return view('pages.home');
    }

    // Show the services page.
    public function services(): View
    {
        return view('pages.services');
    }

    // Show the packages page.
    public function packages(): View
    {
        return view('pages.packages');
    }

    // Show the current offers page.
    public function offers(): View
    {
        return view('pages.offers');
    }

    // Show the "Our Team" page.
    public function team(): View
    {
        return view('pages.team');
    }

    // Show the gallery page.
    public function gallery(): View
    {
        return view('pages.gallery');
    }

    // Show the about page.
    public function about(): View
    {
        return view('pages.about');
    }

    // Show the frequently asked questions page.
    public function faq(): View
    {
        return view('pages.faq');
    }

    // Show the contact page.
    public function contact(): View
    {
        return view('pages.contact');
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
