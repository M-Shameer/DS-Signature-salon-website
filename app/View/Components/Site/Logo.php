<?php

namespace App\View\Components\Site;

use App\Support\Site\SitePhotos;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * <x-site.logo />: the navbar logo. The class picks the badge picture,
 * so the view needs no PHP logic.
 */
class Logo extends Component
{
    public string $badgeUrl;

    // Badge: uploaded in Admin → Settings, otherwise the badge file that ships with the site.
    public function __construct()
    {
        $this->badgeUrl = SitePhotos::badgeUrl();
    }

    // The view that prints the logo.
    public function render(): View
    {
        return view('components.site.logo');
    }
}
