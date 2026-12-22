<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use Illuminate\Database\Seeder;

class ActivityLogSeeder extends Seeder
{
    public function run(): void
    {
        if (ActivityLog::exists()) {
            return;
        }

        ActivityLog::create([
            'user_id' => null,
            'action' => 'system_initialized',
            'subject_type' => null,
            'subject_id' => null,
            'description' => 'Salon admin panel demo data initialized.',
            'ip_address' => null,
            'created_at' => now(),
        ]);
    }
}
