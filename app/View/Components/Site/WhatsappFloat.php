<?php

namespace App\View\Components\Site;

use App\Support\Site\SalonLinks;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * <x-site.whatsapp-float />: on md+ screens a round WhatsApp button fixed at the bottom right.
 * Phones already have WhatsApp in the mobile book bar, so it is hidden there (d-none d-md-flex).
 * Nothing is rendered when the whatsapp_url setting is empty or not a real wa.me link.
 */
class WhatsappFloat extends Component
{
    public string $whatsappUrl;

    public function __construct()
    {
        $this->whatsappUrl = SalonLinks::whatsappUrl(); // '' unless it is a real wa.me link
    }

    public function shouldRender(): bool
    {
        return $this->whatsappUrl !== '';
    }

    public function render(): View
    {
        return view('components.site.whatsapp-float');
    }
}
