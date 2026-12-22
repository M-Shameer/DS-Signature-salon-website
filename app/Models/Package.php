<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Package extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'duration_minutes',
        'image',
        'valid_from',
        'valid_until',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'valid_from' => 'date',
            'valid_until' => 'date',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class);
    }

    public function scopeActive($query)
    {
        return $query
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('valid_from')
                    ->orWhereDate('valid_from', '<=', today());
            })
            ->where(function ($query) {
                $query->whereNull('valid_until')
                    ->orWhereDate('valid_until', '>=', today());
            });
    }

    // Price of the included services if booked one by one ("was" price).
    public function getOriginalPriceAttribute(): float
    {
        return round((float) $this->services->sum('price'), 2);
    }

    // "You save $X" (never negative).
    public function getSavingsAttribute(): float
    {
        return round(max(0, $this->original_price - (float) $this->price), 2);
    }

    // Booking length: the package's own duration_minutes when set (> 0),
    // otherwise the total time of all included services.
    public function getDurationMinutesAttribute(mixed $value): int
    {
        if ((int) $value > 0) {
            return (int) $value;
        }

        return (int) $this->services->sum('duration_minutes');
    }

    public function getFormattedDurationAttribute(): string
    {
        return Service::formatMinutes($this->duration_minutes);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }
}
