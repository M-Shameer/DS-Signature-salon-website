<?php

namespace Database\Factories;

use App\Enums\DiscountType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OfferFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'title' => ucwords($title),
            'slug' => Str::slug($title),
            'description' => fake()->sentence(12),
            'banner_image' => null,
            'discount_type' => fake()->randomElement([
                DiscountType::PERCENT,
                DiscountType::FIXED,
            ]),
            'discount_value' => 10.00,
            'applies_to' => 'all',
            'code' => null,
            'min_amount' => null,
            'usage_limit' => 100,
            'used_count' => 0,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addMonth(),
            'is_active' => true,
        ];
    }
}
