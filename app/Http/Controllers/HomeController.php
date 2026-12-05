<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    use DummyData;

    // Show the home page with all its sections.
    public function index(): View
    {
        return view('pages.home', [
            'heroImage' => null, // C3: setting('hero_image'). null = gradient placeholder.
            'categories' => $this->categories(),
            'featuredServices' => collect($this->services())->where('is_featured', true)->values(),
            'offers' => $this->currentOffers(),
            'team' => $this->staff(),
            'testimonials' => $this->testimonials(),
        ]);
    }
}
