<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SettingSeeder::class,
            BusinessHourSeeder::class,
            ClosedDateSeeder::class,

            CategorySeeder::class,
            StaffSeeder::class,
            ServiceSeeder::class,
            ServiceStaffSeeder::class,
            PackageSeeder::class,
            OfferSeeder::class,

            StaffScheduleSeeder::class,
            CustomerSeeder::class,
            BookingSeeder::class,

            TestimonialSeeder::class,
            FaqSeeder::class,
            ContactMessageSeeder::class,
            ActivityLogSeeder::class,
        ]);
    }
}
