<?php

/*
 * Salon information used all over the customer site: footer, contact page, SEO data.
 * C3 mein ye values admin panel ki settings (setting()) se aayengi.
 *
 * All values are SAMPLE data. Leave a value empty ('') and the site hides that item.
 */
return [
    'name' => 'DIS Signature Hair & Beauty Salon',
    'tagline' => 'Look Good, Feel Beautiful',

    // "phone" is what people read; "phone_link" is what the phone dials (no spaces).
    'phone' => '021 123 4567',
    'phone_link' => '+64211234567',
    'email' => 'hello@example.com',
    'address' => 'Auckland, New Zealand',

    // Google Maps embed link (must start with https://www.google.com/maps/).
    'map_url' => '',

    'instagram_url' => '',
    'facebook_url' => '',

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
];
