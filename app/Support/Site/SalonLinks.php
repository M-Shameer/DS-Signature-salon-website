<?php

namespace App\Support\Site;

use Illuminate\Support\Str;

/**
 * Checks the salon's outside links before a page uses them.
 * Blade's {{ }} stops HTML tags, but not a bad link like "javascript:...", so every
 * link must start with a known, safe address. A link that fails the check becomes '' (hidden).
 */
class SalonLinks
{
    // The Google Maps link shown inside the contact page iframe.
    public static function mapUrl(): string
    {
        return self::onlyIfStartsWith(config('salon.map_url'), [
            'https://www.google.com/maps/',
            'https://www.google.com/maps?',
        ]);
    }

    // The "Get directions" link (contact page and footer).
    public static function directionsUrl(): string
    {
        return self::onlyIfStartsWith(config('salon.directions_url'), [
            'https://maps.app.goo.gl/',
            'https://www.google.com/maps/',
            'https://www.google.com/maps?',
        ]);
    }

    // The "Chat on WhatsApp" button.
    public static function whatsappUrl(): string
    {
        return self::onlyIfStartsWith(config('salon.whatsapp_url'), ['https://wa.me/']);
    }

    // Give back the link if it starts with one of the allowed beginnings, otherwise ''.
    private static function onlyIfStartsWith(?string $url, array $allowed): string
    {
        if ($url && Str::startsWith($url, $allowed)) {
            return $url;
        }

        return '';
    }
}
