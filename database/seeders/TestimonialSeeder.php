<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'customer_name' => 'Olivia',
                'rating' => 5,
                'message' => 'Amazing service and a very friendly team.',
            ],
            [
                'customer_name' => 'Emma',
                'rating' => 5,
                'message' => 'I loved my hairstyle. Highly recommended!',
            ],
            [
                'customer_name' => 'Sophia',
                'rating' => 4,
                'message' => 'Beautiful salon and excellent experience.',
            ],
        ];

        foreach ($testimonials as $index => $item) {
            Testimonial::updateOrCreate(
                ['customer_name' => $item['customer_name']],
                [
                    'rating' => $item['rating'],
                    'message' => $item['message'],
                    'is_approved' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
