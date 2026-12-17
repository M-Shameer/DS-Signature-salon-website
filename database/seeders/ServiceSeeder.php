<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['category' => 'Hair', 'name' => 'Haircut', 'price' => 45, 'duration' => 45],
            ['category' => 'Hair', 'name' => 'Hair Styling', 'price' => 60, 'duration' => 60],
            ['category' => 'Makeup', 'name' => 'Party Makeup', 'price' => 90, 'duration' => 60],
            ['category' => 'Skin Care', 'name' => 'Facial Treatment', 'price' => 75, 'duration' => 60],
            ['category' => 'Nails', 'name' => 'Manicure', 'price' => 40, 'duration' => 45],
            ['category' => 'Spa', 'name' => 'Relaxing Massage', 'price' => 110, 'duration' => 90],
        ];

        foreach ($services as $index => $item) {
            $category = Category::where('slug', Str::slug($item['category']))->firstOrFail();

            Service::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'description' => $item['name'] . ' service at our salon.',
                    'price' => $item['price'],
                    'duration_minutes' => $item['duration'],
                    'image' => null,
                    'is_featured' => $index < 2,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
