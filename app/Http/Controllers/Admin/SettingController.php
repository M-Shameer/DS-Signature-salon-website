<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use App\Services\SettingService;
use App\Support\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    // Load current settings with safe default values.
    public function index(SettingService $service)
    {
        $settings = [];
        foreach (SettingService::DEFAULTS as $key => $default) {
            $settings[$key] = $service->get($key, $default);
        }

        return view('admin.settings.index', compact('settings'));
    }

    // Validate business settings and safely replace images.
    public function update(Request $request, SettingService $service)
    {
        $rules = [
            'salon_name' => 'required|string|max:255', 'tagline' => 'nullable|string|max:255', 'salon_email' => 'nullable|email|max:255', 'salon_phone' => 'required|string|max:32', 'salon_address' => 'required|string|max:500',
            'currency' => 'required|in:NZD', 'gst_rate' => 'required|numeric|between:0,100', 'timezone' => 'required|in:Pacific/Auckland',
            'slot_interval' => 'required|integer|between:5,120', 'max_days_ahead' => 'required|integer|between:1,365', 'minimum_notice_hours' => 'required|integer|between:0,168', 'cancellation_notice_hours' => 'required|integer|between:0,168', 'auto_confirm' => 'required|boolean',
            'latitude' => 'nullable|numeric|between:-90,90',
            'street_address' => 'nullable|string|max:255', 'suburb' => 'nullable|string|max:100', 'city' => 'nullable|string|max:100', 'postcode' => 'nullable|digits:4',
            // Only a Google Maps embed link may go into the contact page iframe.
            'map_url' => ['nullable', 'url:https', 'max:2000', 'regex:#^https://www\\.google\\.com/maps(/embed)?[/?]#'], 'longitude' => 'nullable|numeric|between:-180,180',
            'hero_title' => 'nullable|string|max:255', 'hero_text' => 'nullable|string|max:3000',
            'slogan' => 'nullable|string|max:255', 'walk_ins_note' => 'nullable|string|max:255',
        ];
        foreach (['whatsapp_url', 'instagram_url', 'tiktok_url', 'facebook_url', 'directions_url'] as $key) {
            $rules[$key] = 'nullable|url:https|max:2000';
        }
        foreach (['booking_policy', 'cancellation_policy', 'privacy_policy', 'about_text'] as $key) {
            $rules[$key] = 'nullable|string|max:20000';
        }
        foreach (['logo', 'logo_badge', 'hero_image', 'about_image'] as $key) {
            $rules[$key] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120|dimensions:max_width=6000,max_height=6000';
        }
        $data = $request->validate($rules);
        foreach ($data as $key => $value) {
            if (in_array($key, ['logo', 'logo_badge', 'hero_image', 'about_image'])) {
                if (! $request->hasFile($key)) {
                    continue;
                }
                $old = $service->get($key);
                $path = app(ImageOptimizer::class)->store($request->file($key), 'settings');
                try {
                    $service->set($key, $path);
                } catch (\Throwable $e) {
                    Storage::disk('public')->delete($path);
                    throw $e;
                }
                if ($old && str_starts_with($old, 'settings/')) {
                    Storage::disk('public')->delete($old);
                }
            } else {
                $service->set($key, (string) ($value ?? ''));
            }
        }
        app(ActivityLogger::class)->log('settings_updated');

        return back()->with('success', 'Settings saved.');
    }
}
