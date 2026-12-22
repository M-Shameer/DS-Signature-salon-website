<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = env('ADMIN_NAME', 'Salon Administrator');
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (!$email || !$password || strlen($password) < 12) {
            throw new \RuntimeException(
                'ADMIN_EMAIL and ADMIN_PASSWORD must be set privately in .env (password at least 12 characters).'
            );
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => UserRole::ADMIN,
                'staff_id' => null,
                'is_active' => true,
            ]
        );
    }
}
