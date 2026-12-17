<?php

namespace Database\Seeders;

use App\Models\Offer;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OfferSeeder extends Seeder
{
    public function run(): void
    {
        $offers = [
            [
                'title' => 'Welcome Discount',
                'discount_type' => 'percent',
                'discount_value' => 10,
                'applies_to' => 'all',
                'code' => null,
            ],
            [
                'title' => 'Beauty Special',
                'discount_type' => 'fixed',
                'discount_value' => 20,
                'applies_to' => 'services',
                'code' => 'BEAUTY20',
            ],
        ];

        foreach ($offers as $index => $item) {
            $offer = Offer::updateOrCreate(
                ['slug' => Str::slug($item['title'])],
                [
                    'title' => $item['title'],
                    'description' => $item['title'].' promotional offer.',
                    'banner_image' => null,
                    'discount_type' => $item['discount_type'],
                    'discount_value' => $item['discount_value'],
                    'applies_to' => $item['applies_to'],
                    'code' => $item['code'],
                    'min_amount' => null,
                    'usage_limit' => 100,
                    'used_count' => 0,
                    'starts_at' => now()->subDay(),
                    'ends_at' => now()->addMonths(3),
                    'is_active' => true,
                ]
            );

            if ($item['applies_to'] === 'services') {
                $offer->services()->sync(Service::pluck('id')->all());

            }
        }
    }
}
