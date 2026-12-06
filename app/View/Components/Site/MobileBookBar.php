<?php

namespace App\View\Components\Site;

use App\Support\Site\SalonLinks;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * <x-site.mobile-book-bar />: on phones (< 768 px) a bar fixed at the bottom of the screen with
 * "Book Now" and Call / WhatsApp icons. Not shown on the booking form itself.
 * All decisions are made here, so the view has no PHP logic.
 */
class MobileBookBar extends Component
{
    public string $phone;

    public string $phoneLink;

    public string $whatsappUrl;

    // Contact details from config/salon.php; an empty value hides its icon.
    public function __construct()
    {
        $this->phone = (string) config('salon.phone');
        $this->phoneLink = $this->phone !== '' ? (string) config('salon.phone_link') : '';
        $this->whatsappUrl = SalonLinks::whatsappUrl(); // '' unless it is a real wa.me link
    }

    // The booking form already is the place to book, so the bar would only get in the way there.
    public function shouldRender(): bool
    {
        return ! request()->routeIs('booking.create');
    }

    // The view with the bar and the spacer that keeps the footer visible above it.
    public function render(): View
    {
        return view('components.site.mobile-book-bar');
    }
}
