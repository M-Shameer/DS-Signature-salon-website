<?php

namespace App\View\Components\Site;

use App\Support\Site\SalonLinks;
use App\Support\Site\SitePhotos;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * <x-site.footer />: the site footer. The class checks the directions link and picks the logo,
 * so the view needs no PHP logic.
 */
class Footer extends Component
{
    public string $directionsUrl;

    public string $logoUrl;

    // '' when the link is not a real Google Maps link (then the footer hides it).
    // Logo: uploaded in Admin → Settings, otherwise the official logo file.
    public function __construct()
    {
        $this->directionsUrl = SalonLinks::directionsUrl();
        $this->logoUrl = SitePhotos::logoUrl();
    }

    // The view that prints the footer.
    public function render(): View
    {
        return view('components.site.footer');
    }
}
