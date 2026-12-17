<?php

namespace App\Models;

use App\Enums\DiscountType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Offer extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'banner_image',
        'discount_type',
        'discount_value',
        'applies_to',
        'code',
        'min_amount',
        'usage_limit',
        'used_count',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_type' => DiscountType::class,
            'discount_value' => 'decimal:2',
            'min_amount' => 'decimal:2',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class);
    }

    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class);
    }

    public function scopeCurrentlyValid($query)
    {
        return $query
            ->where('is_active', true)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->where(function ($query) {
                $query->whereNull('usage_limit')
                    ->orWhereColumn('used_count', '<', 'usage_limit');
            });
    }

    // "20% OFF" or "$10 OFF" for the offer card.
    public function getDiscountLabelAttribute(): string
    {
        $value = (float) $this->discount_value;
        $number = fmod($value, 1.0) === 0.0 ? number_format($value, 0) : number_format($value, 2);

        return $this->discount_type === DiscountType::PERCENT ? $number.'% OFF' : '$'.$number.' OFF';
    }

    // Names the customer website uses: promo_code and valid_until.
    public function getPromoCodeAttribute(): ?string
    {
        return $this->code;
    }

    public function getValidUntilAttribute()
    {
        return $this->ends_at;
    }

    // Full URL of the banner, or null.
    public function getBannerUrlAttribute(): ?string
    {
        return $this->banner_image ? Storage::disk('public')->url($this->banner_image) : null;
    }
}
