<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Service extends Model
{
    // Get all packages containing this service.
    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class);
    }

    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'summary',
        'price',
        'price_is_from',
        'duration_minutes',
        'image',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'price_is_from' => 'boolean',
            'duration_minutes' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->whereHas('category', fn ($category) => $category->where('is_active', true));
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Staff members who can do this service (service_staff pivot).
    public function staff(): BelongsToMany
    {
        return $this->belongsToMany(Staff::class);
    }

    // "$45.00", or "From $45.00" when the price is only the starting price.
    public function getPriceLabelAttribute(): string
    {
        return ($this->price_is_from ? 'From ' : '').'$'.number_format((float) $this->price, 2);
    }

    // "45 min", "1 hr", "1 hr 30 min" for cards (views must not calculate).
    public function getFormattedDurationAttribute(): string
    {
        return self::formatMinutes((int) $this->duration_minutes);
    }

    // Full URL of the uploaded image, or null so the page shows a placeholder.
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }

    // Shared minutes-to-text rule, also used by Package.
    public static function formatMinutes(int $minutes): string
    {
        $hours = intdiv($minutes, 60);
        $rest = $minutes % 60;

        if ($hours === 0) {
            return $rest.' min';
        }

        return $rest === 0 ? $hours.' hr' : $hours.' hr '.$rest.' min';
    }
}
