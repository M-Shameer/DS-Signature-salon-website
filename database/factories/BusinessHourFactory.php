<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BusinessHourFactory extends Factory
{
    public function definition(): array
    {
        return [
            'day_of_week' => fake()->unique()->numberBetween(0, 6),
            'is_open' => true,
            'open_time' => '09:00:00',
            'close_time' => '18:00:00',
            'break_start' => '13:00:00',
            'break_end' => '14:00:00',
        ];
    }
}
