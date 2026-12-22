<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    // Add every known setting with its default. Existing values are never overwritten.
    public function run(): void
    {
        $groups = [
            'booking' => ['slot_interval', 'max_days_ahead', 'minimum_notice_hours', 'cancellation_notice_hours', 'auto_confirm'],
            'social' => ['whatsapp_url', 'instagram_url', 'tiktok_url', 'facebook_url'],
            'content' => ['hero_title', 'hero_text', 'about_text', 'booking_policy', 'cancellation_policy', 'privacy_policy'],
            'images' => ['logo', 'logo_badge', 'hero_image', 'about_image'],
        ];

        foreach (SettingService::DEFAULTS as $key => $value) {
            $group = 'general';
            foreach ($groups as $name => $keys) {
                if (in_array($key, $keys, true)) {
                    $group = $name;
                }
            }

            Setting::firstOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
        }
    }
}
