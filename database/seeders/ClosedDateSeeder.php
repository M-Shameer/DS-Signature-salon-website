<?php

namespace Database\Seeders;

use App\Models\ClosedDate;
use Illuminate\Database\Seeder;

class ClosedDateSeeder extends Seeder
{
    public function run(): void
    {
        ClosedDate::updateOrCreate(
            ['date' => '2027-01-01'],
            ['reason' => 'New Year Holiday']
        );

        ClosedDate::updateOrCreate(
            ['date' => '2027-12-25'],
            ['reason' => 'Christmas Holiday']
        );
    }
}
