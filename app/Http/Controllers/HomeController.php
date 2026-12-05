<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Home page.
 *
 * DUMMY DATA (Phase C2): every private method below returns sample data.
 * The data is made of objects ((object) [...]) so views use $service->name,
 * exactly like Eloquent models. In Phase C3 these methods are replaced by
 * models and setting(), and the views do not need to change.
 */
class HomeController extends Controller
{
    // Show the home page with all its sections.
    public function index(): View
    {
        return view('pages.home', [
            'heroImage' => null, // C3: setting('hero_image'). null = gradient placeholder.
            'categories' => $this->categories(),
            'featuredServices' => $this->featuredServices(),
            'offers' => $this->offers(),
            'team' => $this->team(),
            'testimonials' => $this->testimonials(),
        ]);
    }

    // Sample service categories for the services strip.
    private function categories(): array
    {
        return [
            (object) ['name' => 'Hair Styling & Cutting', 'icon' => 'scissors'],
            (object) ['name' => 'Hair Colouring', 'icon' => 'palette'],
            (object) ['name' => 'Beauty Treatments & Facials', 'icon' => 'flower1'],
            (object) ['name' => 'Makeup', 'icon' => 'brush'],
            (object) ['name' => 'Nail Care', 'icon' => 'gem'],
        ];
    }

    // Sample featured services.
    private function featuredServices(): array
    {
        return [
            (object) [
                'name' => "Women's Cut & Blow Dry",
                'slug' => 'womens-cut-blow-dry',
                'summary' => 'Consultation, wash, precision cut and a smooth blow-dry finish.',
                'formatted_duration' => '1 hr',
                'price' => 85,
            ],
            (object) [
                'name' => 'Full Head Colour',
                'slug' => 'full-head-colour',
                'summary' => 'Rich, even colour from roots to ends with a gloss finish.',
                'formatted_duration' => '2 hr',
                'price' => 160,
            ],
            (object) [
                'name' => 'Signature Facial',
                'slug' => 'signature-facial',
                'summary' => 'Deep cleanse, exfoliation, mask and relaxing massage.',
                'formatted_duration' => '1 hr 15 min',
                'price' => 120,
            ],
            (object) [
                'name' => 'Gel Manicure',
                'slug' => 'gel-manicure',
                'summary' => 'Nail shaping, cuticle care and long-lasting gel colour.',
                'formatted_duration' => '45 min',
                'price' => 55,
            ],
        ];
    }

    // Sample current offers.
    private function offers(): array
    {
        return [
            (object) [
                'title' => 'New Client Welcome',
                'description' => 'Your first visit? Enjoy 20% off any hair service.',
                'discount_label' => '20% OFF',
                'promo_code' => 'WELCOME20',
                'valid_until' => Carbon::create(2027, 1, 31),
            ],
            (object) [
                'title' => 'Summer Glow Facial',
                'description' => 'Save $20 on our Signature Facial this summer.',
                'discount_label' => '$20 OFF',
                'promo_code' => 'GLOW20',
                'valid_until' => Carbon::create(2027, 2, 28),
            ],
        ];
    }

    // Sample stylists for the team preview.
    private function team(): array
    {
        return [
            (object) [
                'name' => 'Aroha',
                'slug' => 'aroha',
                'role' => 'Senior Stylist',
                'specialties' => 'Precision cuts, balayage',
                'photo_url' => null,
            ],
            (object) [
                'name' => 'Priya',
                'slug' => 'priya',
                'role' => 'Colour Specialist',
                'specialties' => 'Vivid colours, blonding',
                'photo_url' => null,
            ],
            (object) [
                'name' => 'Sophie',
                'slug' => 'sophie',
                'role' => 'Beauty Therapist',
                'specialties' => 'Facials, makeup, nails',
                'photo_url' => null,
            ],
        ];
    }

    // Sample approved testimonials.
    private function testimonials(): array
    {
        return [
            (object) [
                'customer_name' => 'Emma W.',
                'text' => 'Best haircut I have had in years. Friendly team and a beautiful salon.',
                'rating' => 5,
            ],
            (object) [
                'customer_name' => 'Hana T.',
                'text' => 'Priya nailed the colour I wanted. Booking online was quick and easy.',
                'rating' => 5,
            ],
            (object) [
                'customer_name' => 'Olivia M.',
                'text' => 'Lovely relaxing facial. I will definitely be back next month.',
                'rating' => 4,
            ],
        ];
    }
}
