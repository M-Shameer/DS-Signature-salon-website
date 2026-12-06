<?php

namespace App\Http\Controllers;

use App\Support\Site\SitePhotos;
use Illuminate\Support\Carbon;

/**
 * SAMPLE DATA for Phase C2 (design). Used by the customer controllers.
 *
 * Everything is returned as objects, so views write $service->name exactly like
 * with Eloquent models. In Phase C3 this file is deleted and the controllers
 * use the models and setting() instead.
 */
trait DummyData
{
    // Sample service categories.
    private function categories(): array
    {
        return [
            (object) ['name' => 'Hair Styling & Cutting', 'slug' => 'hair-styling-cutting', 'icon' => 'scissors'],
            (object) ['name' => 'Hair Colouring', 'slug' => 'hair-colouring', 'icon' => 'palette'],
            (object) ['name' => 'Beauty Treatments & Facials', 'slug' => 'beauty-treatments-facials', 'icon' => 'flower1'],
            (object) ['name' => 'Makeup', 'slug' => 'makeup', 'icon' => 'brush'],
            (object) ['name' => 'Nail Care', 'slug' => 'nail-care', 'icon' => 'gem'],
        ];
    }

    // Sample services.
    private function services(): array
    {
        // name, slug, category slug, duration text, duration in minutes, price, featured, summary
        $rows = [
            ["Women's Cut & Blow Dry", 'womens-cut-blow-dry', 'hair-styling-cutting', '1 hr', 60, 85, true, 'Consultation, wash, precision cut and a smooth blow-dry finish.'],
            ["Men's Cut", 'mens-cut', 'hair-styling-cutting', '30 min', 30, 40, false, 'Classic or modern cut, finished with styling.'],
            ["Kids' Cut", 'kids-cut', 'hair-styling-cutting', '30 min', 30, 30, false, 'A gentle, patient cut for children under 12.'],
            ['Full Head Colour', 'full-head-colour', 'hair-colouring', '2 hr', 120, 160, true, 'Rich, even colour from roots to ends with a gloss finish.'],
            ['Root Touch-Up', 'root-touch-up', 'hair-colouring', '1 hr 15 min', 75, 95, false, 'Cover regrowth and blend it with your current colour.'],
            ['Balayage', 'balayage', 'hair-colouring', '3 hr', 180, 220, false, 'Hand-painted, natural-looking highlights.'],
            ['Signature Facial', 'signature-facial', 'beauty-treatments-facials', '1 hr 15 min', 75, 120, true, 'Deep cleanse, exfoliation, mask and relaxing massage.'],
            ['Express Facial', 'express-facial', 'beauty-treatments-facials', '30 min', 30, 70, false, 'A quick refresh when you are short on time.'],
            ['Event Makeup', 'event-makeup', 'makeup', '45 min', 45, 90, false, 'A polished look for parties, balls and photos.'],
            ['Bridal Makeup', 'bridal-makeup', 'makeup', '1 hr 30 min', 90, 180, false, 'Long-lasting wedding day makeup.'],
            ['Gel Manicure', 'gel-manicure', 'nail-care', '45 min', 45, 55, true, 'Nail shaping, cuticle care and long-lasting gel colour.'],
            ['Gel Pedicure', 'gel-pedicure', 'nail-care', '1 hr', 60, 70, false, 'Soak, shaping, heel care and gel colour for your feet.'],
        ];

        $services = [];

        foreach ($rows as $index => [$name, $slug, $category, $duration, $minutes, $price, $featured, $summary]) {
            $services[] = (object) [
                'id' => $index + 1, // 1, 2, 3 … like a database id
                'name' => $name,
                'slug' => $slug,
                'category_slug' => $category,
                'formatted_duration' => $duration,
                'duration_minutes' => $minutes,
                'price' => $price,
                'is_featured' => $featured,
                'staff_ids' => [1], // Aroha (id 1) does every service
                'summary' => $summary,
                'description' => $summary.' Your stylist starts with a short chat about what you would like, and finishes with simple tips for looking after the result at home.',
            ];
        }

        return $services;
    }

    // Sample stylist (the salon has one for now).
    private function staff(): array
    {
        return [
            (object) [
                'id' => 1,
                'name' => 'Aroha',
                'slug' => 'aroha',
                'role' => 'Senior Stylist',
                'specialties' => 'Cuts, colour, facials, makeup, nails',
                'bio' => 'Aroha looks after every service, from a sharp cut to a relaxing facial.',
                // C3: Staff accessor photo_url. Here: public/images/site/photos/aroha.jpg if it exists.
                'photo_url' => SitePhotos::find('aroha')?->url,
            ],
        ];
    }

    // Sample offers, including one that has ended (SPRING10) so an expired promo code can be tested.
    // type "percent" = value % off; type "fixed" = value dollars off.
    // service_ids / package_ids = what the offer can be used for.
    private function offers(): array
    {
        return [
            (object) [
                'id' => 1,
                'title' => 'New Client Welcome',
                'description' => 'Your first visit? Enjoy 20% off any hair service.',
                'discount_label' => '20% OFF',
                'promo_code' => 'WELCOME20',
                'type' => 'percent',
                'value' => 20,
                'service_ids' => [1, 2, 3, 4, 5, 6], // cuts and colour
                'package_ids' => [2],                // Colour Refresh
                'valid_from' => Carbon::create(2026, 11, 1, 0, 0, 0, 'Pacific/Auckland'),
                'valid_until' => Carbon::create(2027, 1, 31, 0, 0, 0, 'Pacific/Auckland'),
            ],
            (object) [
                'id' => 2,
                'title' => 'Summer Glow Facial',
                'description' => 'Save $20 on our Signature Facial this summer.',
                'discount_label' => '$20 OFF',
                'promo_code' => 'GLOW20',
                'type' => 'fixed',
                'value' => 20,
                'service_ids' => [7], // Signature Facial
                'package_ids' => [],
                'valid_from' => Carbon::create(2026, 12, 1, 0, 0, 0, 'Pacific/Auckland'),
                'valid_until' => Carbon::create(2027, 2, 28, 0, 0, 0, 'Pacific/Auckland'),
            ],
            (object) [
                'id' => 3,
                'title' => 'Spring Special',
                'description' => '10% off any service this spring.',
                'discount_label' => '10% OFF',
                'promo_code' => 'SPRING10',
                'type' => 'percent',
                'value' => 10,
                'service_ids' => range(1, 12),
                'package_ids' => [1, 2, 3],
                'valid_from' => Carbon::create(2026, 9, 1, 0, 0, 0, 'Pacific/Auckland'),
                'valid_until' => Carbon::create(2026, 11, 30, 0, 0, 0, 'Pacific/Auckland'),
            ],
        ];
    }

    // Only the offers that are valid today (New Zealand date). C3: Offer::currentlyValid().
    private function currentOffers(): array
    {
        $today = Carbon::today('Pacific/Auckland');

        $valid = array_filter(
            $this->offers(),
            fn ($offer) => $today->betweenIncluded($offer->valid_from, $offer->valid_until)
        );

        return array_values($valid);
    }

    // Sample packages. original_price and savings come from model accessors in C3.
    // duration_minutes = the services added together.
    private function packages(): array
    {
        return [
            (object) [
                'id' => 1,
                'name' => 'Bridal Glow',
                'slug' => 'bridal-glow',
                'description' => 'Everything you need to glow on your big day.',
                'service_names' => ['Bridal Makeup', 'Signature Facial', 'Gel Manicure'],
                'staff_ids' => [1],
                'duration_minutes' => 210,
                'original_price' => 355,
                'price' => 310,
                'savings' => 45,
            ],
            (object) [
                'id' => 2,
                'name' => 'Colour Refresh',
                'slug' => 'colour-refresh',
                'description' => 'New colour and a fresh cut in one visit.',
                'service_names' => ['Full Head Colour', "Women's Cut & Blow Dry"],
                'staff_ids' => [1],
                'duration_minutes' => 180,
                'original_price' => 245,
                'price' => 220,
                'savings' => 25,
            ],
            (object) [
                'id' => 3,
                'name' => 'Pamper Day',
                'slug' => 'pamper-day',
                'description' => 'Relax from face to feet.',
                'service_names' => ['Signature Facial', 'Gel Manicure', 'Gel Pedicure'],
                'staff_ids' => [1],
                'duration_minutes' => 180,
                'original_price' => 245,
                'price' => 215,
                'savings' => 30,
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
                'text' => 'Aroha nailed the colour I wanted. Booking online was quick and easy.',
                'rating' => 5,
            ],
            (object) [
                'customer_name' => 'Olivia M.',
                'text' => 'Lovely relaxing facial. I will definitely be back next month.',
                'rating' => 4,
            ],
        ];
    }

    // Sample gallery images. "tone" picks a CSS gradient until real photos exist.
    private function galleryImages(): array
    {
        $rows = [
            ['Layered cut and blow-dry', 'hair-styling-cutting', 1],
            ['Soft waves', 'hair-styling-cutting', 2],
            ['Caramel balayage', 'hair-colouring', 3],
            ['Rich brunette colour', 'hair-colouring', 4],
            ['Facial treatment room', 'beauty-treatments-facials', 2],
            ['Glowing skin facial', 'beauty-treatments-facials', 1],
            ['Bridal makeup', 'makeup', 4],
            ['Evening makeup look', 'makeup', 3],
            ['Blush gel nails', 'nail-care', 1],
            ['Classic red manicure', 'nail-care', 2],
            ['Sleek bob', 'hair-styling-cutting', 3],
            ['Sun-kissed highlights', 'hair-colouring', 1],
        ];

        return array_map(fn (array $row) => (object) [
            'title' => $row[0],
            'category_slug' => $row[1],
            'tone' => $row[2],
        ], $rows);
    }

    // Sample FAQs.
    private function faqs(): array
    {
        $rows = [
            ['How do I book an appointment?', 'Press "Book Appointment", choose a service or package, a stylist, a date and a time, then enter your details.'],
            ['Can I choose my stylist?', 'Yes. You can pick a stylist who does your service, or choose "Any stylist".'],
            ['How do I cancel my booking?', 'Go to "Manage My Booking" and enter your booking reference and phone number. Please give at least 24 hours notice.'],
            ['What if I am running late?', 'Please phone us. We will try to fit you in, but we may need to shorten or move your appointment.'],
            ['How do I pay?', 'You pay at the salon after your appointment. No payment is taken online.'],
            ['Are your prices GST inclusive?', 'Yes. All prices are in New Zealand dollars and include GST.'],
            ['Is there parking nearby?', 'There is street parking close to the salon. Please allow a few extra minutes at busy times.'],
            ['Can I bring my children?', 'Yes. We offer a kids\' cut. For other treatments, please arrange care for young children so everyone stays safe.'],
            ['Do you do bridal and event makeup?', 'Yes. Please book early, especially during wedding season.'],
        ];

        return array_map(fn (array $row) => (object) ['question' => $row[0], 'answer' => $row[1]], $rows);
    }
}
