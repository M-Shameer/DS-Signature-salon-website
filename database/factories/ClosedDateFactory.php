<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ClosedDateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'date' => fake()->unique()->dateTimeBetween(
                'next month',
                '+1 year'
            )->format('Y-m-d'),
            'reason' => fake()->randomElement([
                'Public Holiday',
                'Christmas Holiday',
                'Staff Training',
                'Special Closure',
            ]),
        ];
    }
}
