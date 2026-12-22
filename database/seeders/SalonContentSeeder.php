<?php

namespace Database\Seeders;

use App\Models\BusinessHour;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Package;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Staff;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * The salon's real content: contact details, opening hours, categories, services and packages.
 * Demo rows are switched off, never deleted. Safe to run more than once.
 *
 * Not part of DatabaseSeeder. Run it yourself:  php artisan db:seed --class=SalonContentSeeder
 */
class SalonContentSeeder extends Seeder
{
    // Appointments can run 15-20 minutes over. SlotService has no gap setting,
    // so this is added to every service and rounded up to the 15-minute slot interval.
    private const BUFFER_MINUTES = 15;

    private const SLOT_MINUTES = 15;

    public function run(): void
    {
        $this->settings();
        $this->businessHours();
        $services = $this->services($this->categories());
        $this->packages($services);
        $this->hideDemoContent();
    }

    private function settings(): void
    {
        $settings = [
            'general' => [
                'salon_name' => 'D | S Signature Hair & Beauty Salon',
                'tagline' => 'Style • Shine • Slay',
                'salon_email' => 'dssignaturehairandbeautysalon@gmail.com',
                'salon_phone' => '09 214 9628',
                'salon_address' => '19 Station Road, Manurewa, Auckland',
            ],
            'content' => [
                'hero_text' => 'Your Beauty, Our Priority',
                'slogan' => 'Look Good • Feel Good • Be You',
                'walk_ins_note' => 'Appointments & Walk-ins Welcome',
            ],
            'booking' => ['slot_interval' => (string) self::SLOT_MINUTES],
            'social' => [
                'whatsapp_url' => 'https://wa.me/64210647348',
                'tiktok_url' => '',
            ],
        ];

        foreach ($settings as $group => $values) {
            foreach ($values as $key => $value) {
                Setting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
            }
        }
    }

    // Open every day, 9 am to 5 pm, no break (day_of_week: 0 = Sunday).
    private function businessHours(): void
    {
        foreach (range(0, 6) as $day) {
            BusinessHour::updateOrCreate(
                ['day_of_week' => $day],
                [
                    'is_open' => true,
                    'open_time' => '09:00:00',
                    'close_time' => '17:00:00',
                    'break_start' => null,
                    'break_end' => null,
                ]
            );
        }
    }

    // Returns the categories by name. Other categories are switched off so they don't show as empty headings.
    private function categories(): array
    {
        $rows = [
            'Hair Services' => 'scissors',
            'Beauty Services' => 'flower1',
            'Facials' => 'droplet',
            'Mehndi / Henna' => 'hand-index',
            'Makeup' => 'brush',
        ];

        $categories = [];
        foreach ($rows as $name => $icon) {
            $categories[$name] = Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'icon' => $icon, 'sort_order' => count($categories) + 1, 'is_active' => true]
            );
        }

        Category::whereNotIn('id', collect($categories)->pluck('id'))->update(['is_active' => false]);

        return $categories;
    }

    // Returns the services by name.
    private function services(array $categories): array
    {
        // Name => [price in NZD (GST incl.), minutes before the buffer].
        $menu = [
            'Hair Services' => [
                'Hair Trim' => [35, 30],
                'Hair Style Cut' => [45, 45],
                'Blow Dry, Wash & Straightening' => [55, 45],
                "Ladies' Cut" => [25, 30],
                'Root Touch-Up' => [55, 60],
                'Full Hair Colour' => [95, 120],
                'Full Head Highlights + Toner' => [199, 180],
                'Half Head Highlights + Toner' => [129, 120],
                'Balayage + Toner' => [200, 180],
                'Protein Treatment' => [55, 60],
                'Keratin Treatment' => [99, 150],
                'Botox Treatment' => [119, 120],
                'Nanoplasty Treatment' => [169, 180],
                'Permanent Straightening' => [250, 240],
            ],
            'Beauty Services' => [
                'Eyebrow Threading' => [8, 15],
                'Eyebrow Tinting' => [6, 15],
                'Upper Lip' => [6, 15],
                'Chin Waxing' => [6, 15],
                'Face Waxing' => [12, 20],
                'Nose Waxing' => [10, 15],
                'Sides' => [24, 15],
                'Eyebrow & Eyelash Tinting' => [24, 30],
                'Eyebrow Henna' => [30, 30],
                'Underarm Waxing' => [15, 15],
                'Arm Waxing' => [30, 30],
                'Leg Waxing' => [40, 45],
                'Full Body Waxing' => [99, 120],
            ],
            'Facials' => [
                'Mini Facial' => [25, 30],
                'Full Facial' => [50, 50],
                'Bleach Facial' => [35, 15],
                'Rice Facial' => [50, 50],
                'Herbal Facial' => [50, 50],
            ],
            'Mehndi / Henna' => [
                'Simple Henna - One Hand' => [20, 20],
                'Simple Henna - Two Hands' => [40, 40],
                'Henna Design - One Hand' => [30, 45],
                'Henna Design - Two Hands' => [30, 60],
            ],
            'Makeup' => [
                'Makeup' => [70, 60],
            ],
        ];

        // Shown in the "featured services" section of the home page.
        $featured = ['Hair Style Cut', 'Full Hair Colour', 'Full Facial', 'Makeup'];

        // The listed price is only the starting price ("From $45.00").
        $startingPrice = ['Hair Style Cut', 'Full Hair Colour', 'Full Head Highlights + Toner', 'Half Head Highlights + Toner', 'Makeup'];

        $staff = Staff::active()->get();
        $services = [];

        foreach ($menu as $categoryName => $items) {
            foreach ($items as $name => [$price, $minutes]) {
                $service = Service::withTrashed()->updateOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'category_id' => $categories[$categoryName]->id,
                        'name' => $name,
                        'price' => $price,
                        'price_is_from' => in_array($name, $startingPrice, true),
                        'duration_minutes' => (int) ceil(($minutes + self::BUFFER_MINUTES) / self::SLOT_MINUTES) * self::SLOT_MINUTES,
                        'is_featured' => in_array($name, $featured, true),
                        'is_active' => true,
                        'sort_order' => count($services) + 1,
                    ]
                );

                if ($service->trashed()) {
                    $service->restore();
                }

                // Without a stylist there are no time slots. Existing links are kept.
                $service->staff()->syncWithoutDetaching($staff->modelKeys());

                $services[$name] = $service;
            }
        }

        Service::whereNotIn('id', collect($services)->pluck('id'))->update(['is_active' => false]);

        return $services;
    }

    private function packages(array $services): void
    {
        $rows = [
            [
                'name' => 'Ladies Beauty Package',
                'description' => null,
                'price' => 49,
                'services' => ['Eyebrow Threading', 'Upper Lip', 'Face Waxing', 'Eyebrow Tinting'],
            ],
            [
                'name' => 'Hair Refresh Package',
                'description' => 'Hair cut, wash & blow dry, deep conditioning and style.',
                'price' => 79,
                'services' => ["Ladies' Cut", 'Blow Dry, Wash & Straightening'],
            ],
        ];

        $keep = [];
        foreach ($rows as $index => $row) {
            $package = Package::withTrashed()->updateOrCreate(
                ['slug' => Str::slug($row['name'])],
                [
                    'name' => $row['name'],
                    'description' => $row['description'],
                    'price' => $row['price'],
                    'valid_from' => null,
                    'valid_until' => null,
                    'is_featured' => true,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );

            if ($package->trashed()) {
                $package->restore();
            }

            $package->services()->sync(collect($row['services'])->map(fn ($name) => $services[$name]->id)->all());
            $keep[] = $package->id;
        }

        Package::whereNotIn('id', $keep)->update(['is_active' => false]);
    }

    // Only the known demo and test rows, so real offers and reviews survive a second run.
    private function hideDemoContent(): void
    {
        Offer::whereIn('code', ['WELCOME20', 'GLOW20', 'BEAUTY20', 'SHAMEER20', 'SHAMEER825'])
            ->orWhere('slug', 'welcome-discount')
            ->update(['is_active' => false]);

        Testimonial::whereIn('customer_name', [
            'Emma W.', 'Hana T.', 'Olivia M.', 'Mohammad S.', // website demo and our test review
            'Olivia', 'Emma', 'Sophia', // TestimonialSeeder
        ])->update(['is_approved' => false]);
    }
}
