<?php

namespace App\Services;

use App\Models\Staff;
use Illuminate\Support\Str;

class StaffService
{
    public function getAllStaff(array $filters = [])
    {
        $query = Staff::with('services');

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $query->where('is_active', $filters['status']);
        }

        return $query
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();
    }

    public function createStaff(array $data): Staff
    {
        $serviceIds = $data['service_ids'] ?? [];

        unset($data['service_ids']);

        $data['slug'] = $this->generateUniqueSlug($data['name']);

        $staff = Staff::create($data);

        $staff->services()->sync($serviceIds);

        return $staff;
    }

    public function updateStaff(Staff $staff, array $data): Staff
    {
        $serviceIds = $data['service_ids'] ?? [];

        unset($data['service_ids']);

        if ($staff->name !== $data['name']) {
            $data['slug'] = $this->generateUniqueSlug(
                $data['name'],
                $staff->id
            );
        }

        $staff->update($data);

        $staff->services()->sync($serviceIds);

        return $staff;
    }

    public function deleteStaff(Staff $staff): void
    {
        $staff->delete();
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $uniqueSlug = $slug;
        $counter = 1;

        while (
            Staff::withTrashed()
                ->where('slug', $uniqueSlug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $uniqueSlug = $slug . '-' . $counter;
            $counter++;
        }

        return $uniqueSlug;
    }
}
