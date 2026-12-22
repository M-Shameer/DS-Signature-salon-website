<?php

namespace Database\Factories;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'reference' => 'BK-' . Str::upper(Str::random(8)),
            'customer_id' => Customer::factory(),
            'service_id' => Service::factory(),
            'package_id' => null,
            'staff_id' => null,
            'offer_id' => null,
            'booking_date' => fake()->dateTimeBetween('tomorrow', '+1 year')->format('Y-m-d'),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'original_price' => 100.00,
            'discount_amount' => 0.00,
            'final_price' => 100.00,
            'status' => BookingStatus::PENDING,
            'source' => BookingSource::ONLINE,
            'customer_notes' => null,
            'admin_notes' => null,
            'cancel_reason' => null,
        ];
    }
}
