<?php

namespace App\Services;

use App\Models\Package;
use Illuminate\Support\Str;

class PackageService
{
    // Get packages with search, status filters and pagination.
    public function getAllPackages(array $filters = [])
    {
        $query = Package::with('services');

        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $query->where('is_active', $filters['status']);
        }

        $query->orderBy('sort_order')->orderBy('name');

        return $query->paginate(10)->withQueryString();
    }

    // Create a package with a unique slug and selected services.
    public function createPackage(array $data): Package
    {
        $serviceIds = $data['service_ids'] ?? [];

        unset($data['service_ids']);

        $data['slug'] = $this->generateUniqueSlug($data['name']);

        $package = Package::create($data);

        $package->services()->sync($serviceIds);

        return $package;
    }

    // Update package details and its selected services.
    public function updatePackage(Package $package, array $data): Package
    {
        $serviceIds = $data['service_ids'] ?? [];

        unset($data['service_ids']);

        if ($package->name !== $data['name']) {
            $data['slug'] = $this->generateUniqueSlug(
                $data['name'],
                $package->id
            );
        }

        $package->update($data);

        $package->services()->sync($serviceIds);

        return $package;
    }

    // Soft-delete a package.
    public function deletePackage(Package $package): void
    {
        $package->delete();
    }

    // Generate a unique URL-friendly package slug.
    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (
            Package::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter++;
        }

        return $slug;
    }
}
