<?php

namespace Tests\Feature\Site;

use Tests\TestCase;

/** The sticky "Book Now" bar shown on phones at the bottom of every page except the booking form. */
class MobileBookBarTest extends TestCase
{
    use SeedsSiteData;

    // The bar is on normal pages, only for phones, with labelled icon links.
    public function test_bar_is_shown_with_accessible_labels(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<nav class="mobile-book-bar d-md-none" aria-label="Quick contact and booking">', false)
            ->assertSee('href="tel:+64210647348"', false)
            ->assertSee('aria-label="Call us on +64 210 647 348"', false)
            ->assertSee('aria-label="Chat with us on WhatsApp (opens in a new tab)"', false)
            ->assertSee('rel="noopener noreferrer"', false)
            ->assertSee('class="mobile-book-bar-spacer d-md-none" aria-hidden="true"', false);
    }

    // On /book the visitor is already booking, so the bar is not shown.
    public function test_bar_is_hidden_on_the_booking_form(): void
    {
        $this->get('/book')
            ->assertOk()
            ->assertDontSee('mobile-book-bar', false);
    }

    // A WhatsApp link that is not a real wa.me link is not shown at all.
    public function test_whatsapp_icon_hidden_when_link_is_invalid(): void
    {
        config(['salon.whatsapp_url' => 'javascript:alert(1)']);

        $this->get('/services')
            ->assertOk()
            ->assertSee('mobile-book-bar', false)
            ->assertDontSee('Chat with us on WhatsApp', false)
            ->assertDontSee('javascript:alert', false);
    }
}
