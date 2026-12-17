<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Ava Johnson',
                'email' => 'ava@example.com',
                'phone' => '+64210000001',
            ],
            [
                'name' => 'Mia Wilson',
                'email' => 'mia@example.com',
                'phone' => '+64210000002',
            ],
            [
                'name' => 'Isabella Brown',
                'email' => 'isabella@example.com',
                'phone' => '+64210000003',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(
                ['phone' => $customer['phone']],
                [
                    'name' => $customer['name'],
                    'email' => $customer['email'],
                    'notes' => null,
                    'is_blocked' => false,
                ]
            );
        }
    }
}
