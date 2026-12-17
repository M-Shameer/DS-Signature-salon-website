<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $staffMembers = [
            [
                'name' => 'Olivia Smith',
                'bio' => 'Experienced hair stylist.',
                'email' => 'olivia@example.co.nz',
            ],
            [
                'name' => 'Emma Wilson',
                'bio' => 'Professional makeup artist.',
                'email' => 'emma@example.co.nz',
            ],
            [
                'name' => 'Sophia Brown',
                'bio' => 'Specialist in skincare and beauty.',
                'email' => 'sophia@example.co.nz',
            ],
        ];

        foreach ($staffMembers as $index => $member) {
            Staff::updateOrCreate(
                ['slug' => Str::slug($member['name'])],
                [
                    'name' => $member['name'],
                    'bio' => $member['bio'],
                    'email' => $member['email'],
                    'phone' => null,
                    'photo' => null,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
