<?php

namespace App\Models;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reference',
        'customer_id',
        'service_id',
        'package_id',
        'staff_id',
        'offer_id',
        'booking_date',
        'start_time',
        'end_time',
        'original_price',
        'discount_amount',
        'final_price',
        'status',
        'source',
        'customer_notes',
        'admin_notes',
        'cancel_reason',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'original_price' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'final_price' => 'decimal:2',
            'status' => BookingStatus::class,
            'source' => BookingSource::class,
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class)->withTrashed();
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class)->withTrashed();
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class)->withTrashed();
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }
}