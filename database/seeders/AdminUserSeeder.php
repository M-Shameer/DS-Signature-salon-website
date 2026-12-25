<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = env('ADMIN_NAME', 'Salon Administrator');
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        // Same password rule as the admin account page.
        $validator = Validator::make(
            ['email' => $email, 'password' => $password],
            [
                'email' => ['required', 'email'],
                'password' => ['required', 'string', Password::min(8)->mixedCase()->numbers()->symbols()],
            ]
        );

        if ($validator->fails()) {
            throw new \RuntimeException(
                'ADMIN_EMAIL and ADMIN_PASSWORD must be set privately in .env (password at least 8 characters, '
                .'with upper and lower case letters, a number and a symbol).'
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
