<?php

namespace App\Support\Site;

use App\Http\Controllers\DummyData;

/**
 * DEMO version of my partner's PricingService: works out the price on the SERVER.
 * Same method name and parameters, so in C3 only the class name in BookingController changes.
 * The browser never sends a price; it only sends which service/package and which promo code.
 */
class DemoPricingService
{
    use DummyData;

    // Returns ['original' => 85.0, 'discount' => 17.0, 'final' => 68.0, 'offer_id' => 1].
    // offer_id is null when no code was given, or the code is unknown, expired or not for this item.
    public function calculate(?int $serviceId, ?int $packageId, ?string $offerCode): array
    {
        $original = (float) $this->itemPrice($serviceId, $packageId);
        $offer = $this->findOffer($serviceId, $packageId, $offerCode);
        $discount = 0.0;

        if ($offer !== null && $offer->type === 'percent') {
            $discount = $original * min($offer->value, 100) / 100;  // never more than 100%
        } elseif ($offer !== null && $offer->type === 'fixed') {
            $discount = min($offer->value, $original);               // never below $0
        }

        $discount = round($discount, 2);

        return [
            'original' => round($original, 2),
            'discount' => $discount,
            'final' => round($original - $discount, 2),
            'offer_id' => $offer?->id,
        ];
    }

    // The price of the service or package. C3: from the database, never from the form.
    private function itemPrice(?int $serviceId, ?int $packageId): float|int
    {
        if ($serviceId !== null) {
            return collect($this->services())->firstWhere('id', $serviceId)->price ?? 0;
        }

        return collect($this->packages())->firstWhere('id', $packageId)->price ?? 0;
    }

    // The offer for this promo code, only if it is valid today and can be used for this item.
    private function findOffer(?int $serviceId, ?int $packageId, ?string $offerCode): ?object
    {
        $code = strtoupper(trim((string) $offerCode));

        if ($code === '') {
            return null;
        }

        // currentOffers() already leaves out expired offers.
        foreach ($this->currentOffers() as $offer) {
            $fitsItem = in_array($serviceId, $offer->service_ids, true)
                || in_array($packageId, $offer->package_ids, true);

            if ($offer->promo_code === $code && $fitsItem) {
                return $offer;
            }
        }

        return null;
    }
}
