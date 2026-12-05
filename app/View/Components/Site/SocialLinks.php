<?php

namespace App\View\Components\Site;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * <x-site.social-links />: the salon's social icons (footer and contact page).
 * The list comes from config/salon.php (C3: admin settings); the filtering is done here, not in the view.
 */
class SocialLinks extends Component
{
    public array $links;

    // Keep only the links that can be shown.
    public function __construct()
    {
        $this->links = self::visibleLinks();
    }

    // Links with an empty url are skipped. Only https:// links are allowed, so a link like
    // "javascript:..." can never end up in an href (Blade's {{ }} does not stop that).
    public static function visibleLinks(): array
    {
        $links = array_filter(
            config('salon.social_links', []),
            fn ($link) => str_starts_with($link['url'], 'https://')
        );

        return array_values($links);
    }

    // Hide the whole list when there are no links.
    public function shouldRender(): bool
    {
        return count($this->links) > 0;
    }

    // The view that prints the list of icons.
    public function render(): View
    {
        return view('components.site.social-links');
    }
}
