<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use Illuminate\Database\Seeder;

class ContactMessageSeeder extends Seeder
{
    public function run(): void
    {
        $messages = [
            [
                'name' => 'Ava Johnson',
                'email' => 'ava@example.com',
                'subject' => 'Appointment enquiry',
                'message' => 'I would like to know about your available appointments.',
            ],
            [
                'name' => 'Mia Wilson',
                'email' => 'mia@example.com',
                'subject' => 'Service information',
                'message' => 'Could you please provide more information about your services?',
            ],
        ];

        foreach ($messages as $message) {
            ContactMessage::updateOrCreate(
                [
                    'email' => $message['email'],
                    'subject' => $message['subject'],
                ],
                [
                    'name' => $message['name'],
                    'phone' => null,
                    'message' => $message['message'],
                    'is_read' => false,
                ]
            );
        }
    }
}
