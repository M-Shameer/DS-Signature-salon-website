<?php

namespace Database\Seeders;

use App\Models\BusinessHour;
use Illuminate\Database\Seeder;

class BusinessHourSeeder extends Seeder
{
    public function run(): void
    {
        $hours = [
            ['day_of_week' => 0, 'is_open' => false],
            ['day_of_week' => 1, 'is_open' => true],
            ['day_of_week' => 2, 'is_open' => true],
            ['day_of_week' => 3, 'is_open' => true],
            ['day_of_week' => 4, 'is_open' => true],
            ['day_of_week' => 5, 'is_open' => true],
            ['day_of_week' => 6, 'is_open' => true],
        ];

        foreach ($hours as $hour) {
            BusinessHour::firstOrCreate(
                ['day_of_week' => $hour['day_of_week']],
                [
                    'is_open' => $hour['is_open'],
                    'open_time' => '09:00:00',
                    'close_time' => $hour['day_of_week'] === 6 ? '16:00:00' : '17:30:00',
                    'break_start' => null,
                    'break_end' => null,
                ]
            );
        }
    }
}
