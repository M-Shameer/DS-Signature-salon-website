<?php

namespace App\Models;


use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class BusinessHour extends Model
{
    protected $fillable = [
        'day_of_week',
        'is_open',
        'open_time',
        'close_time',
        'break_start',
        'break_end',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'is_open' => 'boolean',
        ];
    }

    // "Monday" … "Sunday" (day_of_week: 0 = Sunday).
    public function getDayNameAttribute(): string
    {
        return ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'][$this->day_of_week] ?? '';
    }

    // "9:00 am – 5:30 pm" or "Closed" for the footer and contact page.
    public function getDisplayHoursAttribute(): string
    {
        if (! $this->is_open || ! $this->open_time || ! $this->close_time) {
            return 'Closed';
        }

        return Carbon::parse($this->open_time)->format('g:i a').' – '.Carbon::parse($this->close_time)->format('g:i a');
    }
}
