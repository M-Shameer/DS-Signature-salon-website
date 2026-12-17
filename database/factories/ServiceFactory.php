<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ServiceFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'category_id' => Category::factory(),
            'name' => ucwords($name),
            'slug' => Str::slug($name),
            'description' => fake()->sentence(12),
            'price' => fake()->randomFloat(2, 30, 250),
            'duration_minutes' => fake()->randomElement([30, 45, 60, 90, 120]),
            'image' => null,
            'is_featured' => fake()->boolean(25),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }
}