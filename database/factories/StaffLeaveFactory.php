<?php

namespace Database\Factories;

use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

class StaffLeaveFactory extends Factory
{
    public function definition(): array
    {
        return [
            'staff_id' => Staff::factory(),
            'date' => fake()->dateTimeBetween('tomorrow', '+1 year')->format('Y-m-d'),
            'reason' => fake()->sentence(),
        ];
    }
}
