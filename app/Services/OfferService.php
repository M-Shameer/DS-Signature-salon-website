<?php

namespace App\Services;

use App\Models\Offer;
use Illuminate\Support\Str;

class OfferService
{
    // Get offers with search, status filters and pagination.
    public function getAllOffers(array $filters = [])
    {
        $query = Offer::with(['services', 'packages']);

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $query->where('is_active', $filters['status']);
        }

        return $query->latest()->paginate(10)->withQueryString();
    }

    // Create a new offer and attach selected services and packages.
    public function createOffer(array $data): Offer
    {
        $serviceIds = $data['service_ids'] ?? [];
        $packageIds = $data['package_ids'] ?? [];

        unset($data['service_ids'], $data['package_ids']);

        $data['slug'] = $this->generateUniqueSlug($data['title']);

        $offer = Offer::create($data);

        $offer->services()->sync($serviceIds);
        $offer->packages()->sync($packageIds);

        return $offer;
    }

    // Update offer details and selected services and packages.
    public function updateOffer(Offer $offer, array $data): Offer
    {
        $serviceIds = $data['service_ids'] ?? [];
        $packageIds = $data['package_ids'] ?? [];

        unset($data['service_ids'], $data['package_ids']);

        if ($offer->title !== $data['title']) {
            $data['slug'] = $this->generateUniqueSlug(
                $data['title'],
                $offer->id
            );
        }

        $offer->update($data);

        $offer->services()->sync($serviceIds);
        $offer->packages()->sync($packageIds);

        return $offer;
    }

    // Delete an offer and its relationships.
    public function deleteOffer(Offer $offer): void
    {
        $offer->delete();
    }

    // Generate a unique URL-friendly slug.
    private function generateUniqueSlug(
        string $title,
        ?int $ignoreId = null
    ): string {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (
            Offer::where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) => $query->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter++;
        }

        return $slug;
    }
}
