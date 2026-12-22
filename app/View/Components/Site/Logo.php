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
    // Text: config('salon.name') split in two lines (see splitName()).
    public function __construct()
    {
        $this->badgeUrl = SitePhotos::badgeUrl();

        [$this->name, $this->sub] = self::splitName((string) config('salon.name'));
    }

    // Line 1 = text before the first "Hair", line 2 = the rest:
    // "D | S Signature Hair & Beauty Salon" → "D | S Signature" + "Hair & Beauty Salon".
    // Without a "Hair" word after other text, it falls back to the old rule:
    // first two words on line 1, the rest on line 2.
    public static function splitName(string $name): array
    {
        $name = trim($name);

        if (preg_match('/^(.+?)\s+(Hair\b.*)$/su', $name, $m)) {
            return [trim($m[1]), trim($m[2])];
        }

        $words = preg_split('/\s+/', $name, -1, PREG_SPLIT_NO_EMPTY);

        return [implode(' ', array_slice($words, 0, 2)), implode(' ', array_slice($words, 2))];
    }

    // The view that prints the logo.
    public function render(): View
    {
        return view('components.site.logo');
    }
}
