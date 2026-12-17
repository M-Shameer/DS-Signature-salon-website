<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TestimonialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_name' => fake()->name(),
            'rating' => fake()->numberBetween(1, 5),
            'message' => fake()->paragraph(),
            'is_approved' => fake()->boolean(70),
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }
}
