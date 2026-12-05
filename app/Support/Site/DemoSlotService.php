<?php

namespace App\Support\Site;

use App\Http\Controllers\DummyData;
use Illuminate\Support\Carbon;

/**
 * DEMO version of my partner's SlotService: which start times are still free on a day.
 * Same method names and parameters, so in C3 only the class name in BookingController changes.
 *
 * Demo rules: opening hours from config/salon.php, a start every 30 minutes, the service must
 * end before closing, no times that have already passed today, and no overlap with a booking
 * in DemoBookingStore (the salon has one stylist, so any booking blocks that time).
 */
class DemoSlotService
{
    use DummyData;

    public function __construct(private DemoBookingStore $bookings) {}

    // Free start times for a date, e.g. ["09:00", "09:30"]. Empty if the day or item is not bookable.
    public function getAvailableSlots(Carbon $date, ?int $serviceId, ?int $packageId, ?int $staffId): array
    {
        $now = Carbon::now('Pacific/Auckland');
        $day = Carbon::parse($date->format('Y-m-d'), 'Pacific/Auckland');
        $lastDay = $now->copy()->startOfDay()->addDays(config('salon.booking_days_ahead') - 1);

        // 1. Only from today up to the last day people may book.
        if ($day->lt($now->copy()->startOfDay()) || $day->gt($lastDay)) {
            return [];
        }

        // 2. The salon must be open that day.
        $hours = $this->openingHoursFor($day);

        if ($hours === null) {
            return [];
        }

        // 3. The service or package must exist, and the chosen stylist must do it.
        $item = $this->findItem($serviceId, $packageId);

        if ($item === null || ($staffId !== null && ! in_array($staffId, $item->staff_ids))) {
            return [];
        }

        // 4. Walk through the day in 30-minute steps.
        $slots = [];
        $start = $day->copy()->setTimeFromTimeString($hours['opens']);
        $closes = $day->copy()->setTimeFromTimeString($hours['closes']);

        while ($start->copy()->addMinutes($item->duration_minutes)->lte($closes)) {
            $end = $start->copy()->addMinutes($item->duration_minutes);

            if ($start->gt($now) && ! $this->overlapsABooking($day, $start, $end)) {
                $slots[] = $start->format('H:i');
            }

            $start->addMinutes(config('salon.slot_minutes'));
        }

        return $slots;
    }

    // Is this one start time still free? Asked again when the booking is saved.
    public function isSlotAvailable(Carbon $date, string $startTime, ?int $serviceId, ?int $packageId, ?int $staffId): bool
    {
        return in_array($startTime, $this->getAvailableSlots($date, $serviceId, $packageId, $staffId));
    }

    // The opening row for that weekday from config/salon.php, or null when closed.
    private function openingHoursFor(Carbon $day): ?array
    {
        foreach (config('salon.opening_hours') as $row) {
            if (in_array($day->format('l'), $row['days']) && $row['opens']) {
                return $row;
            }
        }

        return null;
    }

    // The service or the package (exactly one id is given).
    private function findItem(?int $serviceId, ?int $packageId): ?object
    {
        if ($serviceId !== null) {
            return collect($this->services())->firstWhere('id', $serviceId);
        }

        if ($packageId !== null) {
            return collect($this->packages())->firstWhere('id', $packageId);
        }

        return null;
    }

    // Two times overlap when each one starts before the other one ends.
    private function overlapsABooking(Carbon $day, Carbon $start, Carbon $end): bool
    {
        foreach ($this->bookings->all() as $booking) {
            $isActive = in_array($booking['status'], ['pending', 'confirmed']);

            if (! $isActive || $booking['booking_date'] !== $day->format('Y-m-d')) {
                continue;
            }

            $bookedStart = $day->copy()->setTimeFromTimeString($booking['start_time']);
            $bookedEnd = $day->copy()->setTimeFromTimeString($booking['end_time']);

            if ($start->lt($bookedEnd) && $bookedStart->lt($end)) {
                return true;
            }
        }

        return false;
    }
}
