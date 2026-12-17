<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Staff;
use Illuminate\Database\Seeder;

class ServiceStaffSeeder extends Seeder
{
    public function run(): void
    {
        $services = Service::all();

        foreach (Staff::all() as $staff) {
            $staff->services()->sync($services->modelKeys());
        }
    }
}
