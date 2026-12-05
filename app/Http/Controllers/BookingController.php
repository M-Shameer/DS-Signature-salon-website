<?php

namespace App\Http\Controllers;

use App\Http\Requests\LookupBookingRequest;
use App\Http\Requests\StoreBookingRequest;
use App\Support\Site\DemoBookingStore;
use App\Support\Site\DemoPricingService;
use App\Support\Site\DemoSlotService;
use App\Support\Site\NzPhone;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Online booking: the form, free times (JSON), price (JSON), saving, the confirmation page,
 * and "manage my booking" (lookup + cancel with reference and phone).
 *
 * DEMO until C3: DemoSlotService / DemoPricingService have the same methods as my partner's
 * SlotService / PricingService, and bookings are kept in the session (DemoBookingStore).
 * In C3 only the class names below change, plus saveBooking().
 */
class BookingController extends Controller
{
    use DummyData;

    // The same message for a wrong reference AND a wrong phone, so nobody can find out which references exist.
    private const NOT_FOUND = "We couldn't find a booking with those details.";

    public function __construct(
        private DemoSlotService $slots,
        private DemoPricingService $pricing,
        private DemoBookingStore $bookings,
    ) {}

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
            $selectedItem = 'service:'.$service->id;
        } elseif ($package) {
            $selectedItem = 'package:'.$package->id;
        }

        // "staff_list" tells booking.js who can do each service or package, e.g. "1 2".
        foreach ($services->concat($packages) as $item) {
            $item->staff_list = implode(' ', $item->staff_ids);
        }

        // After a server error, old() brings back what the visitor had chosen.
        return view('booking.create', [
            'services' => $services,
            'packages' => $packages,
            'staff' => $staff,
            'dates' => $this->bookingDates(),
            'selectedItem' => (string) $request->old('item', $selectedItem),
            'selectedStaff' => (string) $request->old('staff_id', $stylist?->id ?? ''),
            'selectedDate' => (string) $request->old('booking_date', ''),
            'selectedTime' => (string) $request->old('start_time', ''),
        ]);
    }

    // JSON for booking.js: the free start times for one date, e.g. {"slots": ["09:00", "09:30"]}.
    public function slots(Request $request): JsonResponse
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'service_id' => ['nullable', 'integer', 'required_without:package_id', 'prohibits:package_id'],
            'package_id' => ['nullable', 'integer'],
            'staff_id' => ['nullable', 'integer'],
        ]);

        $slots = $this->slots->getAvailableSlots(
            Carbon::parse($data['date'], 'Pacific/Auckland'),
            $this->toId($data['service_id'] ?? null),
            $this->toId($data['package_id'] ?? null),
            $this->toId($data['staff_id'] ?? null),
        );

        // Only the times, nothing else (no bookings, no other customers' data).
        return response()->json(['slots' => $slots]);
    }

    // JSON for booking.js: the price with an optional promo code, worked out on the server.
    public function price(Request $request): JsonResponse
    {
        $data = $request->validate([
            'service_id' => ['nullable', 'integer', 'required_without:package_id', 'prohibits:package_id'],
            'package_id' => ['nullable', 'integer'],
            'code' => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9-]+$/'],
        ]);

        $code = $data['code'] ?? null;
        $price = $this->pricing->calculate(
            $this->toId($data['service_id'] ?? null),
            $this->toId($data['package_id'] ?? null),
            $code,
        );

        $message = null;

        if ($code) {
            $message = $price['offer_id'] ? 'Promo code applied.' : $this->badCodeMessage();
        }

        // offer_id is left out on purpose: the page only needs the amounts and a message.
        return response()->json([
            'original' => $price['original'],
            'discount' => $price['discount'],
            'final' => $price['final'],
            'code_applied' => $price['offer_id'] !== null,
            'message' => $message,
        ]);
    }

    // Save a booking: check the time again, work out the price, then show the confirmation page.
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $serviceId = $this->toId($data['service_id'] ?? null);
        $packageId = $this->toId($data['package_id'] ?? null);
        $promoCode = $data['promo_code'] ?? null;

        // The price comes ONLY from the server; anything the browser sent about money is ignored.
        $price = $this->pricing->calculate($serviceId, $packageId, $promoCode);

        if ($promoCode && $price['offer_id'] === null) {
            return redirect()->route('booking.create')->withErrors(['promo_code' => $this->badCodeMessage()])->withInput();
        }

        $reference = $this->saveBooking($data, $serviceId, $packageId, $price);

        if ($reference === null) {
            return redirect()->route('booking.create')
                ->withErrors(['start_time' => 'Sorry, that time has just been booked. Please choose another time.'])
                ->withInput();
        }

        return redirect()->route('booking.confirmed', $reference)
            ->with('success', 'Thank you, your booking has been received.');
    }

    // Show the confirmation page, only for a booking made in this browser session (else 404).
    public function confirmed(string $reference): View
    {
        // C3: compare with the reference saved in the session right after booking.
        $booking = $this->bookings->find($reference);

        abort_if($booking === null, 404);

        return view('booking.confirmed', ['booking' => $this->forDisplay($booking)]);
    }

    // Show the "manage my booking" lookup form.
    public function manage(): View
    {
        return view('booking.manage');
    }

    // Find a booking by reference + phone and show it. Every miss gets the same message.
    public function lookup(LookupBookingRequest $request): View|RedirectResponse
    {
        $data = $request->validated();
        $booking = $this->findOwnBooking($data['reference'], $data['phone']);

        if ($booking === null) {
            return redirect()->route('booking.manage')
                ->withErrors(['reference' => self::NOT_FOUND])
                ->onlyInput('reference');
        }

        // A POST answer (not a redirect), so the reference and phone never go into the URL.
        return view('booking.manage', [
            'booking' => $this->forDisplay($booking),
            'canCancel' => $this->canCancel($booking),
            'cancelNote' => $this->cancelNote($booking),
            'lookup' => $data, // for the hidden fields of the cancel form
        ]);
    }

    // Cancel a booking: reference + phone must match again, and the time rule is checked again.
    public function cancel(LookupBookingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $booking = $this->findOwnBooking($data['reference'], $data['phone']);

        if ($booking === null) {
            return redirect()->route('booking.manage')->withErrors(['reference' => self::NOT_FOUND]);
        }

        if (! $this->canCancel($booking)) {
            return redirect()->route('booking.manage')->withErrors(['reference' => $this->cancelNote($booking)]);
        }

        // C3: $booking->update(['status' => 'cancelled']);
        $booking['status'] = 'cancelled';
        $this->bookings->save($booking);

        return redirect()->route('booking.manage')
            ->with('success', 'Your booking '.$booking['reference'].' has been cancelled. The time is free for someone else now.');
    }

    // The booking only if BOTH the reference and the phone match, otherwise null.
    // C3: Booking::where('reference', $reference)->whereHas('customer', phone matches)->first().
    private function findOwnBooking(string $reference, string $phone): ?array
    {
        $booking = $this->bookings->find($reference);

        if ($booking === null || $booking['phone'] !== NzPhone::normalize($phone)) {
            return null;
        }

        return $booking;
    }

    // Online cancel: only pending/confirmed bookings, and only more than 24 hours before the start (NZ time).
    private function canCancel(array $booking): bool
    {
        $start = Carbon::parse($booking['booking_date'].' '.$booking['start_time'], 'Pacific/Auckland');
        $latest = Carbon::now('Pacific/Auckland')->addHours(config('salon.cancel_notice_hours'));

        return in_array($booking['status'], ['pending', 'confirmed']) && $start->gt($latest);
    }

    // Why the cancel button is not shown (null when it is shown).
    private function cancelNote(array $booking): ?string
    {
        if ($this->canCancel($booking)) {
            return null;
        }

        if (! in_array($booking['status'], ['pending', 'confirmed'])) {
            return 'This booking is '.$booking['status'].', so it cannot be cancelled.';
        }

        return 'Your appointment is less than '.config('salon.cancel_notice_hours')
            .' hours away, so it can no longer be cancelled online. Please phone us.';
    }

    // The ONE place where a booking is saved. Returns the reference, or null if the time is taken.
    // C3: everything below goes inside DB::transaction(): SlotService::isSlotAvailable() with
    // lockForUpdate(), find or create the customer by phone (refuse if is_blocked),
    // Booking::create([...]), and $offer->increment('used_count').
    private function saveBooking(array $data, ?int $serviceId, ?int $packageId, array $price): ?string
    {
        $staffId = $this->toId($data['staff_id'] ?? null);
        $date = Carbon::parse($data['booking_date'], 'Pacific/Auckland');

        // Check again on the server: someone may have taken this time since the page loaded.
        if (! $this->slots->isSlotAvailable($date, $data['start_time'], $serviceId, $packageId, $staffId)) {
            return null;
        }

        $item = $serviceId
            ? collect($this->services())->firstWhere('id', $serviceId)
            : collect($this->packages())->firstWhere('id', $packageId);
        $stylist = collect($this->staff())->firstWhere('id', $staffId);
        $start = $date->copy()->setTimeFromTimeString($data['start_time']);
        $reference = $this->newReference();

        $this->bookings->save([
            'reference' => $reference,
            'service_id' => $serviceId,
            'package_id' => $packageId,
            'item_name' => $item->name,
            'staff_id' => $staffId,
            'staff_name' => $stylist->name ?? 'Any stylist',
            'offer_id' => $price['offer_id'],
            'booking_date' => $date->format('Y-m-d'),
            'start_time' => $start->format('H:i'),
            'end_time' => $start->copy()->addMinutes($item->duration_minutes)->format('H:i'),
            'original_price' => $price['original'],
            'discount_amount' => $price['discount'],
            'final_price' => $price['final'],
            'status' => config('salon.auto_confirm_bookings') ? 'confirmed' : 'pending',
            'source' => 'online',
            'name' => $data['name'],
            'phone' => NzPhone::normalize($data['phone']),
            'email' => $data['email'],
            'customer_notes' => $data['customer_notes'] ?? null,
        ]);

        return $reference;
    }

    // A new reference like "DS-7K4Q2M". No 0/O, 1/I/L, so it is easy to read out on the phone.
    private function newReference(): string
    {
        $letters = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

        do {
            $reference = 'DS-';

            for ($i = 0; $i < 6; $i++) {
                $reference .= $letters[random_int(0, strlen($letters) - 1)];
            }
        } while ($this->bookings->find($reference) !== null); // C3: Booking::where('reference', …)->exists()

        return $reference;
    }

    // Ready-to-print values for the confirmation and manage pages (no formatting in views).
    private function forDisplay(array $booking): object
    {
        $start = Carbon::parse($booking['booking_date'].' '.$booking['start_time'], 'Pacific/Auckland');

        return (object) [
            'reference' => $booking['reference'],
            'item_name' => $booking['item_name'],
            'staff_name' => $booking['staff_name'],
            'date' => $start->format('D d/m/Y'),
            'time' => $start->format('g:i a'),
            'original_price' => $booking['original_price'],
            'discount_amount' => $booking['discount_amount'],
            'final_price' => $booking['final_price'],
            'status' => ucfirst($booking['status']),
        ];
    }

    // The same text for every promo code problem (unknown, expired or not for this choice).
    private function badCodeMessage(): string
    {
        return 'This promo code is not valid for your choice, or it has expired.';
    }

    // "3" → 3, and "" or null → null.
    private function toId(mixed $value): ?int
    {
        return $value === null || $value === '' ? null : (int) $value;
    }

    // Booking dates in New Zealand time: today plus the next days; closed days come from config/salon.php.
    private function bookingDates(): array
    {
        $dates = [];
        $today = Carbon::today('Pacific/Auckland');
        // Names of the days with no opening time, e.g. ['Sunday'].
        $closedDays = collect(config('salon.opening_hours'))->whereNull('opens')->pluck('days')->flatten()->all();

        for ($i = 0; $i < config('salon.booking_days_ahead'); $i++) {
            $date = $today->copy()->addDays($i);

            $dates[] = (object) [
                'value' => $date->format('Y-m-d'),
                'day' => $i === 0 ? 'Today' : $date->format('D'),
                'label' => $date->format('d/m/Y'),
                'closed' => in_array($date->format('l'), $closedDays),
            ];
        }

        return $dates;
    }
}
