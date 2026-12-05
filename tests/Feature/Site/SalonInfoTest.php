<?php

namespace Tests\Feature\Site;

use Tests\TestCase;

class SalonInfoTest extends TestCase
{
    // Contact details on the page come from config/salon.php.
    public function test_contact_details_come_from_config(): void
    {
        config([
            'salon.phone' => '09 999 0000',
            'salon.phone_link' => '+6499990000',
            'salon.email' => 'new@example.com',
        ]);

        $this->get('/contact')
            ->assertSee('09 999 0000')
            ->assertSee('tel:+6499990000')
            ->assertSee('new@example.com')
            ->assertDontSee('021 064 7348</a>', false);
    }

    // An empty value hides its link and icon.
    public function test_empty_values_are_not_shown(): void
    {
        config([
            'salon.phone' => '',
            'salon.email' => '',
            'salon.whatsapp_url' => '',
            'salon.social_links' => [
                ['name' => 'Facebook', 'icon' => 'facebook', 'url' => ''],
                ['name' => 'Instagram', 'icon' => 'instagram', 'url' => ''],
                ['name' => 'TikTok', 'icon' => 'tiktok', 'url' => ''],
                ['name' => 'WhatsApp', 'icon' => 'whatsapp', 'url' => ''],
            ],
        ]);

        $this->get('/contact')
            ->assertDontSee('href="tel:', false)
            ->assertDontSee('href="mailto:', false)
            ->assertDontSee('bi-facebook', false)
            ->assertDontSee('bi-instagram', false)
            ->assertDontSee('bi-tiktok', false)
            ->assertDontSee('bi-whatsapp', false)
            ->assertDontSee('Chat on WhatsApp')
            ->assertDontSee('social-links', false)
            ->assertDontSee('<iframe', false);
    }

    // Every social link with a url appears in the footer, as a safe new-tab link.
    public function test_social_links_are_shown_when_set(): void
    {
        config(['salon.social_links' => [
            ['name' => 'Facebook', 'icon' => 'facebook', 'url' => ''],
            ['name' => 'TikTok', 'icon' => 'tiktok', 'url' => 'https://www.tiktok.com/@example'],
            ['name' => 'WhatsApp', 'icon' => 'whatsapp', 'url' => 'https://wa.me/6421000000'],
        ]]);

        $this->get('/')
            ->assertSee('href="https://www.tiktok.com/@example" target="_blank" rel="noopener noreferrer"', false)
            ->assertSee('on TikTok (opens in a new tab)')
            ->assertSee('bi-tiktok', false)
            ->assertSee('href="https://wa.me/6421000000"', false)
            ->assertSee('on WhatsApp (opens in a new tab)')
            ->assertSee('bi-whatsapp', false)
            ->assertDontSee('bi-facebook', false);
    }

    // A link that is not https:// (e.g. "javascript:") is never shown.
    public function test_unsafe_social_link_is_skipped(): void
    {
        config(['salon.social_links' => [
            ['name' => 'Bad', 'icon' => 'tiktok', 'url' => 'javascript:alert(1)'],
        ]]);

        $this->get('/')
            ->assertDontSee('javascript:alert(1)', false)
            ->assertDontSee('bi-tiktok', false);
    }

    // The contact page has a WhatsApp button, but only for a wa.me link.
    public function test_whatsapp_button_on_contact_page(): void
    {
        config(['salon.whatsapp_url' => 'https://wa.me/6421000000']);
        $this->get('/contact')
            ->assertSee('Chat on WhatsApp')
            ->assertSee('href="https://wa.me/6421000000" class="btn btn-primary" target="_blank" rel="noopener noreferrer"', false);

        config(['salon.whatsapp_url' => 'https://evil.example.com/chat']);
        $this->get('/contact')
            ->assertDontSee('Chat on WhatsApp')
            ->assertDontSee('evil.example.com', false);
    }

    // The map is only shown for a Google Maps link.
    public function test_map_iframe_only_accepts_google_maps(): void
    {
        config(['salon.map_url' => 'https://evil.example.com/map']);
        $this->get('/contact')->assertDontSee('<iframe', false);

        config(['salon.map_url' => 'https://www.google.com/maps/embed?pb=1']);
        $this->get('/contact')->assertSee('<iframe', false);
    }

    // The sample team has one stylist who does the services.
    public function test_team_has_one_stylist(): void
    {
        $this->get('/team')
            ->assertSee('Aroha')
            ->assertDontSee('Priya')
            ->assertDontSee('Sophie');

        $this->get('/services/gel-manicure')->assertSee('Book with Aroha');
    }
}
