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

    // Big top line of the text logo, e.g. "DS Signature".
    public string $name;

    // Small line below it, e.g. "Hair & Beauty Salon" (empty for a short name).
    public string $sub;

    // Badge: uploaded in Admin → Settings, otherwise the badge file that ships with the site.
    // Text: config('salon.name') split after the first two words:
    // "DS Signature Hair & Beauty Salon" → "DS Signature" + "Hair & Beauty Salon".
    public function __construct()
    {
        $this->badgeUrl = SitePhotos::badgeUrl();

        $words = preg_split('/\s+/', trim((string) config('salon.name')), -1, PREG_SPLIT_NO_EMPTY);
        $this->name = implode(' ', array_slice($words, 0, 2));
        $this->sub = implode(' ', array_slice($words, 2));
    }

    // The view that prints the logo.
    public function render(): View
    {
        return view('components.site.logo');
    }
}
