<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Staff;
use App\Models\Offer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function __construct(private SlotService $slots, private PricingService $pricing) {}

    // Both the public and admin controllers should call this method after validation.
    public function create(array $data, string $source = 'online'): Booking
    {
        return DB::transaction(function () use ($data, $source) {
            // Lock stable staff rows before reading availability. All booking writers use this service.
            Staff::orderBy('id')->lockForUpdate()->get();
            Offer::orderBy('id')->lockForUpdate()->get();
            $serviceId = isset($data['service_id']) ? (int) $data['service_id'] : null;
            $packageId = isset($data['package_id']) ? (int) $data['package_id'] : null;
            $staffId = isset($data['staff_id']) ? (int) $data['staff_id'] : null;
            $slot = $this->findSlot($data, $serviceId, $packageId, $staffId);
            $price = $this->pricing->calculate($serviceId, $packageId, $data['offer_code'] ?? null);
            if (!empty($data['offer_code']) && !$price['offer_id']) {
                throw ValidationException::withMessages(['offer_code' => 'This promo code is not available.']);
            }
            $phone = self::normalizePhone($data['phone']);
            $customer = Customer::firstOrCreate(['phone' => $phone], [
                'name' => $data['name'], 'email' => $data['email'] ?? null,
            ]);
            if ($customer->is_blocked) {
                throw ValidationException::withMessages(['phone' => 'Unable to make this booking. Please contact the salon.']);
            }
            $booking = Booking::create([
                'reference' => 'DS-'.Str::upper(Str::random(12)),
                'customer_id' => $customer->id, 'service_id' => $serviceId, 'package_id' => $packageId,
                'staff_id' => $slot['available_staff'][0], 'offer_id' => $price['offer_id'],
                'booking_date' => $data['booking_date'], 'start_time' => $slot['start_time'], 'end_time' => $slot['end_time'],
                'original_price' => $price['original'], 'discount_amount' => $price['discount'], 'final_price' => $price['final'],
                'status' => setting('auto_confirm', '0') === '1' ? 'confirmed' : 'pending',
                'source' => $source, 'customer_notes' => $data['customer_notes'] ?? null,
            ]);
            if ($price['offer_id']) Offer::whereKey($price['offer_id'])->increment('used_count');
            return $booking;
        }, 3);
    }

    // Reschedule without changing the original agreed price or applying a discount again.
    public function reschedule(Booking $booking, array $data): void
    {
        DB::transaction(function () use ($booking, $data) {
            Staff::orderBy('id')->lockForUpdate()->get();
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);
            if (!in_array($booking->status->value, ['pending', 'confirmed'], true)) {
                throw ValidationException::withMessages(['booking_date' => 'Only active bookings can be rescheduled.']);
            }
            $slot = $this->findSlot($data, $booking->service_id, $booking->package_id, isset($data['staff_id']) ? (int) $data['staff_id'] : null, $booking->id);
            $booking->update(['booking_date' => $data['booking_date'], 'start_time' => $slot['start_time'], 'end_time' => $slot['end_time'], 'staff_id' => $slot['available_staff'][0]]);
        }, 3);
    }

    // Check the selected time again on the server, never trust the browser.
    private function findSlot(array $data, ?int $serviceId, ?int $packageId, ?int $staffId, ?int $ignoreBooking = null): array
    {
        $date = Carbon::parse($data['booking_date'], 'Pacific/Auckland');
        $time = substr($data['start_time'], 0, 5).':00';
        foreach ($this->slots->getAvailableSlots($date, $serviceId, $packageId, $staffId, $ignoreBooking) as $slot) {
            if ($slot['start_time'] === $time) return $slot;
        }
        throw ValidationException::withMessages(['start_time' => 'This time is no longer available. Choose another time.']);
    }

    // Accept NZ local and international formats and store a single canonical phone number.
    public static function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/[\s()\-]/', '', trim($phone));
        if (str_starts_with($phone, '0064')) $phone = '+64'.substr($phone, 4);
        if (str_starts_with($phone, '0')) $phone = '+64'.substr($phone, 1);
        if (!preg_match('/^\+64[2-9][0-9]{7,9}$/', $phone)) {
            throw ValidationException::withMessages(['phone' => 'Enter a valid New Zealand phone number.']);
        }
        return $phone;
    }

    // Public "Manage my booking": the reference AND the phone must both match.
    // Returns null for any mismatch or bad phone, so the page shows one generic error.
    public function findForCustomer(string $reference, string $phone): ?Booking
    {
        try {
            $phone = self::normalizePhone($phone);
        } catch (ValidationException) {
            return null;
        }

        return Booking::with(['service', 'package', 'staff'])
            ->where('reference', strtoupper(trim($reference)))
            ->whereHas('customer', fn ($query) => $query->where('phone', $phone))
            ->first();
    }

    // True when the customer may still cancel online (active booking, enough notice).
    public function canCustomerCancel(Booking $booking): bool
    {
        if (! in_array($booking->status->value, ['pending', 'confirmed'], true)) {
            return false;
        }

        $hours = (int) setting('cancellation_notice_hours', 24);
        $start = Carbon::parse($booking->booking_date->toDateString().' '.$booking->start_time, 'Pacific/Auckland');

        return Carbon::now('Pacific/Auckland')->addHours($hours)->lte($start);
    }

    // Cancel from the public website after findForCustomer() proved ownership.
    public function cancelByCustomer(Booking $booking): void
    {
        if (! $this->canCustomerCancel($booking)) {
            throw ValidationException::withMessages(['reference' => 'This booking can no longer be cancelled online. Please phone the salon.']);
        }

        $this->changeStatus($booking, 'cancelled', 'Cancelled online by customer');
        app(ActivityLogger::class)->log('booking_cancelled_online', $booking, 'Booking '.$booking->reference.' cancelled online by the customer');
    }

    // Terminal bookings cannot be reopened accidentally.
    public function changeStatus(Booking $booking, string $status, ?string $reason = null): void
    {
        DB::transaction(function () use ($booking, $status, $reason) {
            Staff::orderBy('id')->lockForUpdate()->get();
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);
            $allowed = ['pending' => ['confirmed', 'cancelled'], 'confirmed' => ['completed', 'cancelled', 'no_show']];
            if ($status === $booking->status->value) return;
            if (!in_array($status, $allowed[$booking->status->value] ?? [], true)) {
                throw ValidationException::withMessages(['status' => 'This status change is not allowed.']);
            }
            $booking->update(['status' => $status, 'cancel_reason' => $status === 'cancelled' ? $reason : null]);
        }, 3);
    }
}
