<?php

namespace App\Services;

use App\Models\Setting;

class SettingService
{
    // Every editable setting with its safe default. The admin form, the seeder and
    // setting() all read this one list, so the names never drift apart.
    public const DEFAULTS = [
        // Business details
        'salon_name' => 'DS Signature Hair & Beauty Salon',
        'tagline' => 'Look Good, Feel Beautiful',
        'salon_email' => '',
        'salon_phone' => '+64 210 647 348',
        'salon_address' => '19 Station Road, Manurewa, Auckland 2102, NZ',
        'street_address' => '19 Station Road',
        'suburb' => 'Manurewa',
        'city' => 'Auckland',
        'postcode' => '2102',
        'latitude' => '-37.0214916',
        'longitude' => '174.8952777',
        'map_url' => 'https://www.google.com/maps?q=-37.0214916,174.8952777&output=embed',
        'directions_url' => 'https://maps.app.goo.gl/E7WDpZmc6gGiRwxz6',
        // Social links (empty = hidden on the website)
        'whatsapp_url' => 'https://wa.me/64210647348',
        'instagram_url' => 'https://www.instagram.com/dssignaturehair',
        'tiktok_url' => 'https://www.tiktok.com/@d.s.signature.salo',
        'facebook_url' => '',
        // Booking rules
        'currency' => 'NZD',
        'gst_rate' => '15',
        'timezone' => 'Pacific/Auckland',
        'slot_interval' => '30',
        'max_days_ahead' => '60',
        'minimum_notice_hours' => '2',
        'cancellation_notice_hours' => '24',
        'auto_confirm' => '0',
        // Website content
        'hero_title' => 'Look Good, Feel Beautiful',
        'hero_text' => 'Expert care, premium products and a calm, welcoming space. Book your next appointment online in under a minute.',
        'about_text' => '',
        'slogan' => '',
        'walk_ins_note' => '',
        'booking_policy' => '',
        'cancellation_policy' => '',
        'privacy_policy' => '',
        // Uploaded images (paths on the public disk; empty = website uses its built-in image)
        'logo' => '',
        'logo_badge' => '',
        'hero_image' => '',
        'about_image' => '',
    ];

    // Values already read in this request, so a page with many setting() calls runs one query.
    private ?array $cache = null;

    // Saved value → the default passed in → the default from DEFAULTS.
    public function get(string $key, $default = null)
    {
        if ($this->cache === null) {
            $this->cache = Setting::pluck('value', 'key')->all();
        }

        return $this->cache[$key] ?? $default ?? (self::DEFAULTS[$key] ?? null);
    }

    // Only the values really saved in the database (no defaults).
    public function saved(): array
    {
        $this->get('salon_name'); // fills the cache

        return $this->cache;
    }

    public function set(string $key, $value): void
    {
        Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        $this->cache = null; // read fresh values next time
    }
}
