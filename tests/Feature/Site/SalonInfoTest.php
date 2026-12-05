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
            ->assertDontSee('021 123 4567</a>', false);
    }

    // An empty value hides its link and icon.
    public function test_empty_values_are_not_shown(): void
    {
        config([
            'salon.phone' => '',
            'salon.email' => '',
            'salon.facebook_url' => '',
            'salon.instagram_url' => '',
        ]);

        $this->get('/contact')
            ->assertDontSee('href="tel:', false)
            ->assertDontSee('href="mailto:', false)
            ->assertDontSee('bi-facebook', false)
            ->assertDontSee('bi-instagram', false)
            ->assertDontSee('<iframe', false);
    }

    // A social link appears once it has a value.
    public function test_social_link_is_shown_when_set(): void
    {
        config(['salon.instagram_url' => 'https://www.instagram.com/example']);

        $this->get('/')
            ->assertSee('https://www.instagram.com/example')
            ->assertSee('bi-instagram', false);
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
