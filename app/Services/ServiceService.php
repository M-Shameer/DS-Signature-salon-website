<?php

namespace App\Services;

use App\Models\Service;
use Illuminate\Support\Str;

class ServiceService
{
    // Get services with search, category filtering and pagination.
    public function getAllServices(array $filters = [])
    {
        return Service::with('category')
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($filters['category_id'] ?? null, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when(isset($filters['status']) && $filters['status'] !== '', function ($query) use ($filters) {
                $query->where('is_active', $filters['status'] === 'active');
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();
    }

    // Create a new service with a unique slug.
    public function createService(array $data): Service
    {
        $data['slug'] = $this->generateUniqueSlug($data['name']);

        return Service::create($data);
    }

    // Update an existing service and its slug.
    public function updateService(Service $service, array $data): Service
    {
        if (isset($data['name'])) {
            $data['slug'] = $this->generateUniqueSlug(
                $data['name'],
                $service->id
            );
        }

        $service->update($data);

        return $service->refresh();
    }

    // Soft delete a service without permanently removing its record.
    public function deleteService(Service $service): bool
    {
        return (bool) $service->delete();
    }

    // Generate a unique URL-friendly slug for a service.
    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Service::withTrashed()->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
