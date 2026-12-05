<?php

namespace App\View\Components\Site;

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
            'image' => asset('images/site/logo-full-dark.webp'),
            'telephone' => config('salon.phone_link'),
            'email' => config('salon.email'),
            'address' => config('salon.address'),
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
