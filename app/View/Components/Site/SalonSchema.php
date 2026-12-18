<?php

namespace App\View\Components\Site;

use App\Support\Site\SalonLinks;
use App\Support\Site\SitePhotos;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * <x-site.salon-schema />: tells search engines about the salon (schema.org "HairSalon").
 * The array is built here, so the view has no PHP logic.
 */
class SalonSchema extends Component
{
    public array $schema;

    // Build the salon data from config/salon.php; empty values are left out.
    public function __construct()
    {
        $openingHours = [];

        foreach (config('salon.opening_hours') as $row) {
            // Closed days are simply not listed.
            if ($row['opens']) {
                $openingHours[] = [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => $row['days'],
                    'opens' => $row['opens'],
                    'closes' => $row['closes'],
                ];
            }
        }

        $this->schema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'HairSalon',
            'name' => config('salon.name'),
            'slogan' => config('salon.tagline'),
            'url' => route('home'),
            // logo = the official logo; image = the 1200×630 share picture.
            'logo' => SitePhotos::logoUrl(),
            'image' => asset('images/site/og-image.jpg'),
            'telephone' => config('salon.phone_link'),
            'email' => config('salon.email'),
            'address' => array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => config('salon.street_address'),
                'addressLocality' => config('salon.suburb'),
                'addressRegion' => config('salon.city'),
                'postalCode' => config('salon.postcode'),
                'addressCountry' => config('salon.country'),
            ]),
            // Map position, only when both numbers are set.
            'geo' => config('salon.latitude') && config('salon.longitude') ? [
                '@type' => 'GeoCoordinates',
                'latitude' => config('salon.latitude'),
                'longitude' => config('salon.longitude'),
            ] : null,
            'hasMap' => SalonLinks::directionsUrl(),
            'currenciesAccepted' => 'NZD',
            'openingHoursSpecification' => $openingHours,
            // Same list as the social icons (empty and non-https links already removed).
            'sameAs' => array_column(SocialLinks::visibleLinks(), 'url'),
        ]);
    }

    // The view that prints the <script type="application/ld+json"> block.
    public function render(): View
    {
        return view('components.site.salon-schema');
    }
}
