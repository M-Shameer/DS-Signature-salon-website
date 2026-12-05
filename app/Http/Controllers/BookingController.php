<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Booking pages. DESIGN ONLY (Phase C2): nothing is saved yet.
 * Saving, slots and prices come in C4; lookup and cancel in C5.
 */
class BookingController extends Controller
{
    use DummyData;

    // Show the multi-step booking form, preselecting ?service=, ?package= or ?staff=.
    public function create(Request $request): View
    {
        $services = collect($this->services());
        $packages = collect($this->packages());
        $staff = collect($this->staff());

        // Only slugs that really exist are used; anything else in the URL is ignored.
        $service = $services->firstWhere('slug', $request->query('service'));
        $package = $packages->firstWhere('slug', $request->query('package'));
        $stylist = $staff->firstWhere('slug', $request->query('staff'));

        $selectedItem = '';

        if ($service) {
            $selectedItem = 'service:'.$service->slug;
        } elseif ($package) {
            $selectedItem = 'package:'.$package->slug;
        }

        // "staff_list" tells booking.js who can do each service or package.
        foreach ($services->concat($packages) as $item) {
            $item->staff_list = implode(' ', $item->staff_slugs);
        }

        return view('booking.create', [
            'services' => $services,
            'packages' => $packages,
            'staff' => $staff,
            'dates' => $this->bookingDates(),
            'times' => $this->sampleTimes(),
            'selectedItem' => $selectedItem,
            'selectedStaff' => $stylist?->slug ?? '',
        ]);
    }

    // Show the confirmation page (sample booking until C4, which reads it from the session).
    public function confirmed(): View
    {
        return view('booking.confirmed', [
            'booking' => (object) [
                'reference' => 'DIS-7K4Q2M',
                'item_name' => "Women's Cut & Blow Dry",
                'staff_name' => 'Aroha',
                'date' => '10/12/2026',
                'time' => '10:30 am',
                'price' => 85,
                'status' => 'Pending',
            ],
        ]);
    }

    // Show the "manage my booking" lookup form (submit comes in C5).
    public function manage(): View
    {
        return view('booking.manage');
    }

    // The next 21 days in New Zealand time; closed days come from config/salon.php.
    private function bookingDates(): array
    {
        $dates = [];
        $today = Carbon::today('Pacific/Auckland');
        // Names of the days with no opening time, e.g. ['Sunday'].
        $closedDays = collect(config('salon.opening_hours'))->whereNull('opens')->pluck('days')->flatten()->all();

        for ($i = 1; $i <= 21; $i++) {
            $date = $today->copy()->addDays($i);

            $dates[] = (object) [
                'value' => $date->format('Y-m-d'),
                'day' => $date->format('D'),
                'label' => $date->format('d/m/Y'),
                'closed' => in_array($date->format('l'), $closedDays),
            ];
        }

        return $dates;
    }

    // Sample time slots (C4 loads real ones with fetch()).
    private function sampleTimes(): array
    {
        return [
            '09:00' => '9:00 am',
            '09:45' => '9:45 am',
            '10:30' => '10:30 am',
            '11:30' => '11:30 am',
            '13:00' => '1:00 pm',
            '14:15' => '2:15 pm',
            '15:30' => '3:30 pm',
        ];
    }
}
