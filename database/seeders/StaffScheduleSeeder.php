<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;

class StaffScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $staffMembers = Staff::all();

        foreach ($staffMembers as $staff) {
            foreach (range(1, 6) as $day) {
                $staff->schedules()->updateOrCreate(
                    ['day_of_week' => $day],
                    [
                        'is_working' => true,
                        'start_time' => '09:00:00',
                        'end_time' => '17:00:00',
                    ]
                );
            }

            $staff->schedules()->updateOrCreate(
                ['day_of_week' => 0],
                [
                    'is_working' => false,
                    'start_time' => null,
                    'end_time' => null,
                ]
            );
        }
    }
}
