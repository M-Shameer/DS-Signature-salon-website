<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Staff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::all();
        $services = Service::all();
        $staffMembers = Staff::all();

        if (
            $customers->isEmpty() ||
            $services->isEmpty() ||
            $staffMembers->isEmpty()
        ) {
            return;
        }

        foreach ($customers as $index => $customer) {
            $service = $services[$index % $services->count()];
            $staff = $staffMembers[$index % $staffMembers->count()];

            Booking::updateOrCreate(
                ['reference' => 'DEMO-' . ($index + 1)],
                [
                    'customer_id' => $customer->id,
                    'service_id' => $service->id,
                    'package_id' => null,
                    'staff_id' => $staff->id,
                    'offer_id' => null,
                    'booking_date' => now()->next('Monday')
                    ->addDays($index)
                    ->toDateString(),
                    'start_time' => '10:00:00',
                    'end_time' => Carbon::createFromFormat('H:i', '10:00')
                    ->addMinutes($service->duration_minutes)
                    ->format('H:i:s'),
                    'original_price' => $service->price,
                    'discount_amount' => 0,
                    'final_price' => $service->price,
                    'status' => 'confirmed',
                    'source' => 'online',
                    'customer_notes' => null,
                    'admin_notes' => 'Demo booking',
                    'cancel_reason' => null,
                ]
            );
        }
    }
}
