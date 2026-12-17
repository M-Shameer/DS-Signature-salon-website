<?php

namespace Database\Factories;

use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

class StaffScheduleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'staff_id' => Staff::factory(),
            'day_of_week' => fake()->numberBetween(0, 6),
            'is_working' => true,
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
        ];
    }
}
