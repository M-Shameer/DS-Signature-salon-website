<?php

namespace App\View\Components\Site;

use App\Support\Site\SalonLinks;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * <x-site.footer />: the site footer. The class only checks the directions link,
 * so the view needs no PHP logic.
 */
class Footer extends Component
{
    public string $directionsUrl;

    // '' when the link is not a real Google Maps link (then the footer hides it).
    public function __construct()
    {
        $this->directionsUrl = SalonLinks::directionsUrl();
    }

    // The view that prints the footer.
    public function render(): View
    {
        return view('components.site.footer');
    }
}
