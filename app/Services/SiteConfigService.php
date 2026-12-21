<?php

namespace App\Services;

use App\Models\BusinessHour;
use Carbon\Carbon;

/**
 * Bridge for the customer website. Its views read config('salon.name'), config('salon.phone') …
 * from config/salon.php. After integration this class copies the admin settings and business
 * hours over those values once per request, so every customer page shows what the admin saved,
 * without changing the ~70 config('salon.*') calls in the views.
 *
 * Standalone admin (no config/salon.php) or a database without tables: nothing happens.
 */
class SiteConfigService
{
    public function __construct(private SettingService $settings) {}

    public function apply(): void
    {
        if (! is_array(config('salon'))) {
            return; // admin running on its own
        }

        try {
            $hours = BusinessHour::orderBy('day_of_week')->get();
            $saved = $this->settings->saved(); // only values the admin really saved
        } catch (\Throwable) {
            return; // tables not migrated yet (fresh install, tests before migrate)
        }

        // Nothing saved yet (e.g. empty test database): keep config/salon.php as it is.
        if ($saved === [] && $hours->isEmpty()) {
            return;
        }
        $get = fn (string $key, $default = '') => $saved[$key] ?? $default;

        // Plain text values: the saved setting wins; an empty setting keeps the config default.
        $text = [
            'name' => 'salon_name', 'tagline' => 'tagline', 'phone' => 'salon_phone', 'email' => 'salon_email',
            'address' => 'salon_address', 'street_address' => 'street_address', 'suburb' => 'suburb',
            'city' => 'city', 'postcode' => 'postcode', 'map_url' => 'map_url', 'directions_url' => 'directions_url',
            'whatsapp_url' => 'whatsapp_url',
            'slogan' => 'slogan', 'walk_ins_note' => 'walk_ins_note',
        ];
        foreach ($text as $configKey => $settingKey) {
            $value = trim((string) $get($settingKey));
            if ($value !== '') {
                config(['salon.'.$configKey => $value]);
            }
        }

        // tel: link = the phone without spaces, e.g. +64210647348.
        config(['salon.phone_link' => preg_replace('/[^0-9+]/', '', (string) config('salon.phone'))]);

        foreach (['latitude', 'longitude'] as $key) {
            if (is_numeric($get($key))) {
                config(['salon.'.$key => (float) $get($key)]);
            }
        }

        // Social links as the list the footer expects; an empty URL hides that icon.
        if (array_intersect_key($saved, array_flip(['facebook_url', 'instagram_url', 'tiktok_url', 'whatsapp_url']))) {
            config(['salon.social_links' => [
                ['name' => 'Facebook', 'icon' => 'facebook', 'url' => (string) $get('facebook_url')],
                ['name' => 'Instagram', 'icon' => 'instagram', 'url' => (string) $get('instagram_url')],
                ['name' => 'TikTok', 'icon' => 'tiktok', 'url' => (string) $get('tiktok_url')],
                ['name' => 'WhatsApp', 'icon' => 'whatsapp', 'url' => (string) $get('whatsapp_url')],
            ]]);
        }

        // Booking rules under the names the customer side already uses.
        $rules = [
            'booking_days_ahead' => 'max_days_ahead', 'slot_minutes' => 'slot_interval',
            'cancel_notice_hours' => 'cancellation_notice_hours',
        ];
        foreach ($rules as $configKey => $settingKey) {
            if (isset($saved[$settingKey])) {
                config(['salon.'.$configKey => (int) $saved[$settingKey]]);
            }
        }
        if (isset($saved['auto_confirm'])) {
            config(['salon.auto_confirm_bookings' => $saved['auto_confirm'] === '1']);
        }

        if ($hours->isNotEmpty()) {
            config(['salon.opening_hours' => $this->openingHours($hours)]);
        }
    }

    // Monday → Sunday, with days that have the same hours joined: "Monday – Friday  9:00 am – 5:30 pm".
    private function openingHours($hours): array
    {
        $ordered = $hours->sortBy(fn ($hour) => $hour->day_of_week === 0 ? 7 : $hour->day_of_week)->values();

        $groups = [];
        foreach ($ordered as $hour) {
            $last = count($groups) - 1;
            if ($last >= 0 && $groups[$last]['hours'] === $hour->display_hours) {
                $groups[$last]['days'][] = $hour->day_name;

                continue;
            }
            $groups[] = [
                'hours' => $hour->display_hours,
                'days' => [$hour->day_name],
                'opens' => $hour->display_hours === 'Closed' ? null : Carbon::parse($hour->open_time)->format('H:i'),
                'closes' => $hour->display_hours === 'Closed' ? null : Carbon::parse($hour->close_time)->format('H:i'),
            ];
        }

        return array_map(function (array $group) {
            $first = $group['days'][0];
            $last = end($group['days']);
            $single = count($group['days']) === 1;

            return [
                'label' => $single ? $first : $first.' – '.$last,
                'short_label' => $single ? $first : substr($first, 0, 3).' – '.substr($last, 0, 3),
                'hours' => $group['hours'],
                'days' => $group['days'],
                'opens' => $group['opens'],
                'closes' => $group['closes'],
            ];
        }, $groups);
    }
}
