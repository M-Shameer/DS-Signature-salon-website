<?php

/*
 * Salon information used all over the customer site: footer, contact page, SEO data.
 * C3 mein ye values admin panel ki settings (setting()) se aayengi.
 *
 * Phone, WhatsApp, address, map and social links are the salon's real details. Email is still
 * SAMPLE data. Leave a value empty ('') and the site hides that item.
 */

// The WhatsApp link is used twice (contact button + social icons), so it is written once here.
$whatsappUrl = 'https://wa.me/64210647348';

return [
    'name' => 'DS Signature Hair & Beauty Salon',
    'tagline' => 'Look Good, Feel Beautiful',
    // Shown in the footer. Empty = hidden.
    'slogan' => '',
    'walk_ins_note' => '',

    // "phone" is what people read; "phone_link" is what the phone dials (no spaces).
    'phone' => '+64 210 647 348',
    'phone_link' => '+64210647348',
    'email' => 'hello@example.com',

    // "address" is the one line people read. The parts below are for search engines (schema.org).
    'address' => '19 Station Road, Manurewa, Auckland 2102',
    'street_address' => '19 Station Road',
    'suburb' => 'Manurewa',
    'city' => 'Auckland',
    'postcode' => '2102',
    'country' => 'NZ',
    'latitude' => -37.0214916,
    'longitude' => 174.8952777,

    // Google Maps link for the map on the contact page
    // (must start with https://www.google.com/maps/ or https://www.google.com/maps?).
    'map_url' => 'https://www.google.com/maps?q=-37.0214916,174.8952777&output=embed',

    // "Get directions" link, opens Google Maps in a new tab
    // (must start with https://maps.app.goo.gl/ or https://www.google.com/maps).
    'directions_url' => 'https://maps.app.goo.gl/E7WDpZmc6gGiRwxz6',

    // "Chat on WhatsApp" button on the contact page (must start with https://wa.me/).
    'whatsapp_url' => $whatsappUrl,

    // Social links, shown in this order in the footer, on the contact page and in the SEO data.
    // "icon" is a Bootstrap Icons name (bi-<icon>). A row with an empty url is skipped, so the
    // admin can add, remove or empty any row. Only https:// links are shown.
    'social_links' => [
        ['name' => 'Facebook', 'icon' => 'facebook', 'url' => ''],
        ['name' => 'Instagram', 'icon' => 'instagram', 'url' => 'https://www.instagram.com/dssignaturehair'],
        ['name' => 'TikTok', 'icon' => 'tiktok', 'url' => 'https://www.tiktok.com/@d.s.signature.salo'],
        ['name' => 'WhatsApp', 'icon' => 'whatsapp', 'url' => $whatsappUrl],
    ],

    // "days", "opens" and "closes" are for the booking dates and search engines.
    // A closed day has opens and closes set to null.
    'opening_hours' => [
        [
            'label' => 'Monday – Friday',
            'short_label' => 'Mon – Fri',
            'hours' => '9:00 am – 5:30 pm',
            'days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
            'opens' => '09:00',
            'closes' => '17:30',
        ],
        [
            'label' => 'Saturday',
            'short_label' => 'Saturday',
            'hours' => '9:00 am – 4:00 pm',
            'days' => ['Saturday'],
            'opens' => '09:00',
            'closes' => '16:00',
        ],
        [
            'label' => 'Sunday',
            'short_label' => 'Sunday',
            'hours' => 'Closed',
            'days' => ['Sunday'],
            'opens' => null,
            'closes' => null,
        ],
    ],

    // Real photos (inside public/): hero.jpg, about.jpg, aroha.jpg (stylist slug), gallery-1.jpg … gallery-12.jpg.
    // A missing file shows the gradient placeholder. "php artisan site:optimize-photos" makes WebP copies.
    'photos_folder' => 'images/site/photos',

    // Online booking rules (C3: admin settings).
    'booking_days_ahead' => 21,      // how many days ahead people can book (today counts as day 1)
    'slot_minutes' => 30,            // a new start time every 30 minutes
    'cancel_notice_hours' => 24,     // online cancel only until this many hours before the appointment
    'auto_confirm_bookings' => false, // false = new bookings are "pending" until the salon confirms
];
