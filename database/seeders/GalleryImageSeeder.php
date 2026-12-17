<?php

namespace Database\Seeders;

use App\Models\GalleryImage;
use Illuminate\Database\Seeder;

class GalleryImageSeeder extends Seeder
{
    public function run(): void
    {
        $images = [
            ['title' => 'Hair Styling', 'category' => 'Hair'],
            ['title' => 'Professional Makeup', 'category' => 'Makeup'],
            ['title' => 'Facial Treatment', 'category' => 'Skin Care'],
            ['title' => 'Nail Art', 'category' => 'Nails'],
            ['title' => 'Relaxing Spa', 'category' => 'Spa'],
        ];

        foreach ($images as $index => $item) {
            GalleryImage::updateOrCreate(
                ['title' => $item['title']],
                [
                    'category' => $item['category'],
                    'image' => 'gallery/sample-image.jpg',
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
