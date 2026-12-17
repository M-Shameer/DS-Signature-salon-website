<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'How can I book an appointment?',
                'answer' => 'You can book an appointment through our website or contact the salon.',
            ],
            [
                'question' => 'Can I cancel my appointment?',
                'answer' => 'Please contact the salon to request an appointment cancellation.',
            ],
            [
                'question' => 'Do I need to pay online?',
                'answer' => 'No. Payment is made directly at the salon.',
            ],
            [
                'question' => 'What currency are prices displayed in?',
                'answer' => 'All prices are displayed in New Zealand Dollars (NZD).',
            ],
            [
                'question' => 'Are your prices GST inclusive?',
                'answer' => 'Yes. Displayed prices include New Zealand GST.',
            ],
        ];

        foreach ($faqs as $index => $item) {
            Faq::updateOrCreate(
                ['question' => $item['question']],
                [
                    'answer' => $item['answer'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
