<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Beauty Essentials',
                'price' => 120,
                'services' => ['Haircut', 'Manicure'],
            ],
            [
                'name' => 'Complete Beauty',
                'price' => 220,
                'services' => ['Hair Styling', 'Party Makeup', 'Facial Treatment'],
            ],
        ];

        foreach ($packages as $index => $item) {
            $package = Package::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name' => $item['name'],
                    'description' => $item['name'] . ' salon package.',
                    'price' => $item['price'],
                    'image' => null,
                    'valid_from' => null,
                    'valid_until' => null,
                    'is_featured' => true,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );

            $serviceIds = Service::whereIn('name', $item['services'])
                ->pluck('id')
                ->all();

            $package->services()->sync($serviceIds);
        }
    }
}
