<?php

namespace App\Http\Controllers;

use App\Support\Site\SitePhotos;
use Illuminate\View\View;

class HomeController extends Controller
{
    use DummyData;

    // Show the home page with all its sections.
    public function index(): View
    {
        return view('pages.home', [
            // Real photos if the files exist, otherwise null = gradient placeholder.
            // C3: setting('hero_image') / setting('about_image').
            'heroImage' => SitePhotos::find('hero'),
            'aboutImage' => SitePhotos::find('about'),
            'categories' => $this->categories(),
            'featuredServices' => collect($this->services())->where('is_featured', true)->values(),
            'offers' => $this->currentOffers(),
            'team' => $this->staff(),
            'testimonials' => $this->testimonials(),
        ]);
    }
}
