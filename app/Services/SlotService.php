<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BusinessHour;
use App\Models\ClosedDate;
use App\Models\Package;
use App\Models\Service;
use App\Models\Staff;
use App\Models\StaffLeave;
use App\Models\StaffSchedule;
use Carbon\Carbon;

class SlotService
{
    public function __construct(
        private SettingService $settings
    ) {}

    public function getAvailableSlots(
        Carbon $date,
        ?int $serviceId = null,
        ?int $packageId = null,
        ?int $staffId = null,
        ?int $ignoreBooking = null
    ): array {
        // Exactly one service or package is required.
        if (($serviceId === null) === ($packageId === null)) {
            return [];
        }

        $date = $date->copy()->startOfDay();
        $today = Carbon::now('Pacific/Auckland')->startOfDay();

        $maxDays = (int) $this->settings->get('max_days_ahead', 60);
        $minimumNotice = (int) $this->settings->get(
            'minimum_notice_hours',
            2
        );

        if ($date->lt($today) || $date->gt($today->copy()->addDays($maxDays))) {
            return [];
        }

        $closures = ClosedDate::whereDate('date', $date)->get();

        if ($closures->contains(fn ($closure) => $closure->isFullDay())) {
            return [];
        }

        $businessHour = BusinessHour::where(
            'day_of_week',
            $date->dayOfWeek
        )->first();

        if (! $businessHour || ! $businessHour->is_open) {
            return [];
        }

        // Calculate appointment duration.
        if ($serviceId !== null) {
            $service = Service::active()->find($serviceId);

            if (! $service) {
                return [];
            }

            $serviceIds = [$service->id];
            $duration = (int) $service->duration_minutes;
        } else {
            $package = Package::active()->with('services')->find($packageId);

            if (! $package || $package->services->isEmpty() || $package->services->contains(fn ($service) => ! $service->is_active)) {
                return [];
            }

            $serviceIds = $package->services->pluck('id')->all();
            // packages.duration_minutes when set (> 0), else the sum of its services (see Package model).
            $duration = $package->duration_minutes;
        }

        // Find staff qualified for all selected services.
        $staffMembers = Staff::active()
            ->with('services:id')
            ->get()
            ->filter(function ($staff) use ($serviceIds) {
                return collect($serviceIds)->every(
                    fn ($id) => $staff->services->contains('id', $id)
                );
            });

        if ($staffId !== null) {
            $staffMembers = $staffMembers->where('id', $staffId);
        }

        if ($duration <= 0 || $staffMembers->isEmpty()) {
            return [];
        }

        $interval = max(
            5,
            (int) $this->settings->get('slot_interval', 30)
        );

        $opening = Carbon::parse(
            $date->toDateString().' '.$businessHour->open_time,
            'Pacific/Auckland'
        );

        $closing = Carbon::parse(
            $date->toDateString().' '.$businessHour->close_time,
            'Pacific/Auckland'
        );

        $earliestStart = Carbon::now('Pacific/Auckland')
            ->addHours($minimumNotice);

        $slots = [];

        for (
            $start = $opening->copy();
            $start->copy()->addMinutes($duration)->lte($closing);
            $start->addMinutes($interval)
        ) {
            $end = $start->copy()->addMinutes($duration);

            if ($start->lt($earliestStart)) {
                continue;
            }

            // Do not allow appointments during the business break.
            if (
                $businessHour->break_start &&
                $businessHour->break_end
            ) {
                $breakStart = Carbon::parse(
                    $date->toDateString().' '.$businessHour->break_start,
                    'Pacific/Auckland'
                );

                $breakEnd = Carbon::parse(
                    $date->toDateString().' '.$businessHour->break_end,
                    'Pacific/Auckland'
                );

                if ($start->lt($breakEnd) && $end->gt($breakStart)) {
                    continue;
                }
            }

            // Skip slots that overlap a part-day closure.
            $isClosed = $closures->contains(function ($closure) use ($date, $start, $end) {
                $closedFrom = Carbon::parse($date->toDateString().' '.$closure->start_time, 'Pacific/Auckland');
                $closedTo = Carbon::parse($date->toDateString().' '.$closure->end_time, 'Pacific/Auckland');

                return $start->lt($closedTo) && $end->gt($closedFrom);
            });

            if ($isClosed) {
                continue;
            }

            $availableStaff = $staffMembers->filter(
                fn ($staff) => $this->staffIsAvailable(
                    $staff,
                    $date,
                    $start,
                    $end,
                    $ignoreBooking
                )
            );

            if ($availableStaff->isNotEmpty()) {
                $slots[] = [
                    'start_time' => $start->format('H:i:s'),
                    'end_time' => $end->format('H:i:s'),
                    'available_staff' => $availableStaff->pluck('id')->values()->all(),
                ];
            }
        }

        return $slots;
    }

    private function staffIsAvailable(
        Staff $staff,
        Carbon $date,
        Carbon $start,
        Carbon $end,
        ?int $ignoreBooking = null
    ): bool {
        // Check staff working schedule.
        $schedule = StaffSchedule::where('staff_id', $staff->id)
            ->where('day_of_week', $date->dayOfWeek)
            ->first();

        if (! $schedule || ! $schedule->is_working) {
            return false;
        }

        $workStart = Carbon::parse(
            $date->toDateString().' '.$schedule->start_time,
            'Pacific/Auckland'
        );

        $workEnd = Carbon::parse(
            $date->toDateString().' '.$schedule->end_time,
            'Pacific/Auckland'
        );

        if ($start->lt($workStart) || $end->gt($workEnd)) {
            return false;
        }

        // Check staff leave.
        if (
            StaffLeave::where('staff_id', $staff->id)
                ->whereDate('date', $date)
                ->exists()
        ) {
            return false;
        }

        // Check existing pending or confirmed appointments.
        $hasConflict = Booking::where('staff_id', $staff->id)
            ->whereDate('booking_date', $date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->when($ignoreBooking, fn ($query) => $query->where('id', '!=', $ignoreBooking))
            ->where('start_time', '<', $end->format('H:i:s'))
            ->where('end_time', '>', $start->format('H:i:s'))
            ->exists();

        return ! $hasConflict;
    }

    public function isSlotAvailable(
        Carbon $date,
        string $startTime,
        ?int $serviceId = null,
        ?int $packageId = null,
        ?int $staffId = null
    ): bool {
        $slots = $this->getAvailableSlots(
            $date,
            $serviceId,
            $packageId,
            $staffId
        );

        // Accept "09:00" as well as "09:00:00".
        $startTime = substr($startTime, 0, 5).':00';

        return collect($slots)->contains(
            fn ($slot) => $slot['start_time'] === $startTime
        );
    }

    // Dates the booking calendar may offer: from today up to max_days_ahead,
    // skipping closed weekdays, closed dates and days nobody works (no active staff scheduled or all on leave).
    // Returns "Y-m-d" strings.
    public function getBookableDates(): array
    {
        $today = Carbon::now('Pacific/Auckland')->startOfDay();
        $maxDays = (int) $this->settings->get('max_days_ahead', 60);

        $openDays = BusinessHour::where('is_open', true)->pluck('day_of_week')->all();
        // Only whole-day closures remove a date; part-day closures just hide some slots.
        $closedDates = ClosedDate::whereBetween('date', [$today->toDateString(), $today->copy()->addDays($maxDays)->toDateString()])
            ->where(fn ($query) => $query->whereNull('start_time')->orWhereNull('end_time'))
            ->pluck('date')
            ->map(fn ($date) => Carbon::parse($date)->toDateString())
            ->all();

        // A day also needs at least one active staff member who works that weekday and is not on leave.
        $activeStaffIds = Staff::active()->pluck('id')->all();

        $workingStaffByDay = StaffSchedule::where('is_working', true)
            ->whereIn('staff_id', $activeStaffIds)
            ->get(['staff_id', 'day_of_week'])
            ->groupBy('day_of_week')
            ->map(fn ($rows) => $rows->pluck('staff_id')->unique()->all());

        $leaveStaffByDate = StaffLeave::whereBetween('date', [$today->toDateString(), $today->copy()->addDays($maxDays)->toDateString()])
            ->get(['staff_id', 'date'])
            ->groupBy(fn ($leave) => $leave->date->toDateString())
            ->map(fn ($rows) => $rows->pluck('staff_id')->unique()->all());

        $dates = [];
        for ($day = 0; $day <= $maxDays; $day++) {
            $date = $today->copy()->addDays($day);
            $dateString = $date->toDateString();

            if (! in_array($date->dayOfWeek, $openDays) || in_array($dateString, $closedDates, true)) {
                continue;
            }

            $available = array_diff(
                $workingStaffByDay->get($date->dayOfWeek, []),
                $leaveStaffByDate->get($dateString, [])
            );

            if ($available !== []) {
                $dates[] = $dateString;
            }
        }

        return $dates;
    }
}
