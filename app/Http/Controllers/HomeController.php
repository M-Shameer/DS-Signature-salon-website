<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Offer;
use App\Models\Service;
use App\Models\Staff;
use App\Models\Testimonial;
use App\Support\Site\SitePhotos;
use App\Support\Site\SiteText;
use Illuminate\View\View;

class HomeController extends Controller
{
    // Show the home page with all its sections (data comes from the admin panel).
    public function index(): View
    {
        return view('pages.home', [
            // Uploaded in Admin → Settings, otherwise the website's own photo (null = gradient placeholder).
            'heroImage' => SitePhotos::fromSetting('hero_image', 'hero'),
            'aboutImage' => SitePhotos::fromSetting('about_image', 'about'),
            'badgeUrl' => SitePhotos::badgeUrl(),
            // Hero text from Admin → Settings; null = the view shows its built-in text.
            'heroTitle' => SiteText::custom('hero_title'),
            'heroText' => SiteText::custom('hero_text'),
            'categories' => Category::active()->whereHas('services', fn ($query) => $query->active())->orderBy('sort_order')->get(),
            'featuredServices' => Service::active()->featured()->orderBy('sort_order')->get(),
            'offers' => Offer::currentlyValid()->orderBy('ends_at')->get(),
            'team' => Staff::active()->orderBy('sort_order')->get(),
            'testimonials' => Testimonial::approved()->orderBy('sort_order')->get(),
        ]);
    }
}
