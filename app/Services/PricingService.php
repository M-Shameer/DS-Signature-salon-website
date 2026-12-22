<?php

namespace App\Services;

use App\Enums\DiscountType;
use App\Models\Offer;
use App\Models\Package;
use App\Models\Service;

class PricingService
{
    public function calculate(
        ?int $serviceId,
        ?int $packageId,
        ?string $offerCode
    ): array {
        if (($serviceId === null) === ($packageId === null)) {
            throw new \InvalidArgumentException(
                'Select exactly one service or package.'
            );
        }

        
        if ($serviceId !== null) {
            $item = Service::active()->findOrFail($serviceId);
            $original = (float) $item->price;
            $type = 'services';
        } else {
            $item = Package::active()->findOrFail($packageId);
            $original = (float) $item->price;
            $type = 'packages';
        }

        $discount = 0;
        $offerId = null;

        
        $offers = Offer::currentlyValid();

        if ($offerCode !== null && trim($offerCode) !== '') {
            $offers = $offers->where('code', strtoupper(trim($offerCode)));
        } else {
            
            $offers = $offers->whereNull('code');
        }

        $offers = $offers->get();

        foreach ($offers as $offer) {
            
            if (
                $offer->min_amount !== null &&
                $original < (float) $offer->min_amount
            ) {
                continue;
            }

           
            if ($offer->applies_to === 'services' && $type !== 'services') {
                continue;
            }

            if ($offer->applies_to === 'packages' && $type !== 'packages') {
                continue;
            }

           
            if (
                $offer->applies_to === 'services' &&
                !$offer->services()->whereKey($serviceId)->exists()
            ) {
                continue;
            }

            if (
                $offer->applies_to === 'packages' &&
                !$offer->packages()->whereKey($packageId)->exists()
            ) {
                continue;
            }

            
            if ($offer->discount_type === DiscountType::PERCENT) {
                $amount = $original *
                    ((float) $offer->discount_value / 100);
            } else {
                $amount = (float) $offer->discount_value;
            }

           
            $amount = min($amount, $original);

     
            if ($amount > $discount) {
                $discount = $amount;
                $offerId = $offer->id;
            }

            
            if ($offerCode !== null && trim($offerCode) !== '') {
                break;
            }
        }

        $discount = round($discount, 2);

        return [
            'original' => round($original, 2),
            'discount' => $discount,
            'final' => round(max(0, $original - $discount), 2),
            'offer_id' => $offerId,
        ];
    }
}
