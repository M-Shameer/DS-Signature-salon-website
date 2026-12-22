<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClosedDate extends Model
{
    protected $fillable = [
        'date',
        'start_time',
        'end_time',
        'reason',
    ];

    // True when no hours are set, so the whole day is closed.
    public function isFullDay(): bool
    {
        return ! $this->start_time || ! $this->end_time;
    }

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }
}
