<?php

namespace App\Http\Controllers;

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
        $hair = ['aroha', 'priya'];
        $colour = ['priya'];
        $beauty = ['sophie'];

        // name, slug, category slug, duration, price, featured, staff slugs, summary
        $rows = [
            ["Women's Cut & Blow Dry", 'womens-cut-blow-dry', 'hair-styling-cutting', '1 hr', 85, true, $hair, 'Consultation, wash, precision cut and a smooth blow-dry finish.'],
            ["Men's Cut", 'mens-cut', 'hair-styling-cutting', '30 min', 40, false, $hair, 'Classic or modern cut, finished with styling.'],
            ["Kids' Cut", 'kids-cut', 'hair-styling-cutting', '30 min', 30, false, $hair, 'A gentle, patient cut for children under 12.'],
            ['Full Head Colour', 'full-head-colour', 'hair-colouring', '2 hr', 160, true, $colour, 'Rich, even colour from roots to ends with a gloss finish.'],
            ['Root Touch-Up', 'root-touch-up', 'hair-colouring', '1 hr 15 min', 95, false, $colour, 'Cover regrowth and blend it with your current colour.'],
            ['Balayage', 'balayage', 'hair-colouring', '3 hr', 220, false, $colour, 'Hand-painted, natural-looking highlights.'],
            ['Signature Facial', 'signature-facial', 'beauty-treatments-facials', '1 hr 15 min', 120, true, $beauty, 'Deep cleanse, exfoliation, mask and relaxing massage.'],
            ['Express Facial', 'express-facial', 'beauty-treatments-facials', '30 min', 70, false, $beauty, 'A quick refresh when you are short on time.'],
            ['Event Makeup', 'event-makeup', 'makeup', '45 min', 90, false, $beauty, 'A polished look for parties, balls and photos.'],
            ['Bridal Makeup', 'bridal-makeup', 'makeup', '1 hr 30 min', 180, false, $beauty, 'Long-lasting wedding day makeup.'],
            ['Gel Manicure', 'gel-manicure', 'nail-care', '45 min', 55, true, $beauty, 'Nail shaping, cuticle care and long-lasting gel colour.'],
            ['Gel Pedicure', 'gel-pedicure', 'nail-care', '1 hr', 70, false, $beauty, 'Soak, shaping, heel care and gel colour for your feet.'],
        ];

        $services = [];

        foreach ($rows as [$name, $slug, $category, $duration, $price, $featured, $staff, $summary]) {
            $services[] = (object) [
                'name' => $name,
                'slug' => $slug,
                'category_slug' => $category,
                'formatted_duration' => $duration,
                'price' => $price,
                'is_featured' => $featured,
                'staff_slugs' => $staff,
                'summary' => $summary,
                'description' => $summary.' Your stylist starts with a short chat about what you would like, and finishes with simple tips for looking after the result at home.',
            ];
        }

        return $services;
    }

    // Sample stylists.
    private function staff(): array
    {
        return [
            (object) [
                'name' => 'Aroha',
                'slug' => 'aroha',
                'role' => 'Senior Stylist',
                'specialties' => 'Precision cuts, styling',
                'bio' => 'Aroha loves a sharp cut that is easy to style at home.',
                'photo_url' => null,
            ],
            (object) [
                'name' => 'Priya',
                'slug' => 'priya',
                'role' => 'Colour Specialist',
                'specialties' => 'Balayage, blonding, cuts',
                'bio' => 'Priya creates soft, natural colour that grows out nicely.',
                'photo_url' => null,
            ],
            (object) [
                'name' => 'Sophie',
                'slug' => 'sophie',
                'role' => 'Beauty Therapist',
                'specialties' => 'Facials, makeup, nails',
                'bio' => 'Sophie makes every treatment calm and relaxing.',
                'photo_url' => null,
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

    // Sample packages. original_price and savings come from model accessors in C3.
    private function packages(): array
    {
        return [
            (object) [
                'name' => 'Bridal Glow',
                'slug' => 'bridal-glow',
                'description' => 'Everything you need to glow on your big day.',
                'service_names' => ['Bridal Makeup', 'Signature Facial', 'Gel Manicure'],
                'staff_slugs' => ['sophie'],
                'original_price' => 355,
                'price' => 310,
                'savings' => 45,
            ],
            (object) [
                'name' => 'Colour Refresh',
                'slug' => 'colour-refresh',
                'description' => 'New colour and a fresh cut in one visit.',
                'service_names' => ['Full Head Colour', "Women's Cut & Blow Dry"],
                'staff_slugs' => ['priya'],
                'original_price' => 245,
                'price' => 220,
                'savings' => 25,
            ],
            (object) [
                'name' => 'Pamper Day',
                'slug' => 'pamper-day',
                'description' => 'Relax from face to feet.',
                'service_names' => ['Signature Facial', 'Gel Manicure', 'Gel Pedicure'],
                'staff_slugs' => ['sophie'],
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

    // Sample opening hours (same as the footer).
    private function openingHours(): array
    {
        return [
            (object) ['day' => 'Monday – Friday', 'hours' => '9:00 am – 5:30 pm'],
            (object) ['day' => 'Saturday', 'hours' => '9:00 am – 4:00 pm'],
            (object) ['day' => 'Sunday', 'hours' => 'Closed'],
        ];
    }
}
