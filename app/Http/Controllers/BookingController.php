<?php

namespace App\Http\Controllers;

use App\Http\Requests\LookupBookingRequest;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Package;
use App\Models\Service;
use App\Models\Staff;
use App\Services\BookingMailer;
use App\Services\BookingService;
use App\Services\PricingService;
use App\Services\SlotService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use InvalidArgumentException;

/**
 * Online booking: the form, free times (JSON), price (JSON), saving, the confirmation page,
 * and "manage my booking" (lookup + cancel with reference and phone).
 *
 * The rules live in my partner's shared services: SlotService (free times), PricingService (price)
 * and BookingService (saving, lookup, cancel). This controller only validates, calls them and shows views.
 */
class BookingController extends Controller
{
    // The same message for a wrong reference AND a wrong phone, so nobody can find out which references exist.
    private const NOT_FOUND = "We couldn't find a booking with those details.";

    public function __construct(
        private SlotService $slots,
        private PricingService $pricing,
        private BookingService $bookings,
        private BookingMailer $mailer,
    ) {}

    // Show the multi-step booking form, preselecting ?service=, ?package= or ?staff=.
    public function create(Request $request): View
    {
        $services = Service::active()->orderBy('sort_order')->get();
        $packages = Package::active()->with('services')->orderBy('sort_order')->get();
        $staff = Staff::active()->with('services:id')->orderBy('sort_order')->get();

        // Only slugs that really exist (and are active) are used; anything else in the URL is ignored.
        $service = $services->firstWhere('slug', $request->query('service'));
        $package = $packages->firstWhere('slug', $request->query('package'));
        $stylist = $staff->firstWhere('slug', $request->query('staff'));

        $selectedItem = '';

        if ($service) {
            $selectedItem = 'service:'.$service->id;
        } elseif ($package) {
            $selectedItem = 'package:'.$package->id;
        }

        // "staff_list" tells booking.js who can do each choice, e.g. "1 2".
        // A package needs a stylist who can do every service in it.
        foreach ($services as $item) {
            $item->staff_list = $this->staffWhoCanDo($staff, [$item->id]);
        }

        foreach ($packages as $item) {
            $item->staff_list = $this->staffWhoCanDo($staff, $item->services->pluck('id')->all());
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

        // SlotService gives "09:00:00" plus staff ids; the page only gets "09:00" (no staff, no bookings).
        $times = array_map(fn ($slot) => substr($slot['start_time'], 0, 5), $slots);

        return response()->json(['slots' => $times]);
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

        try {
            $price = $this->pricing->calculate(
                $this->toId($data['service_id'] ?? null),
                $this->toId($data['package_id'] ?? null),
                $code,
            );
        } catch (ModelNotFoundException|InvalidArgumentException) {
            // Unknown or switched-off service/package.
            return response()->json(['message' => 'Please choose a service or package from the list.'], 422);
        }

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

    // Save a booking through BookingService, then show the confirmation page (Post/Redirect/Get).
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        try {
            // BookingService re-checks the time, works out the price, refuses blocked customers
            // and counts the promo use, all inside one database transaction.
            $booking = $this->bookings->create([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'service_id' => $this->toId($data['service_id'] ?? null),
                'package_id' => $this->toId($data['package_id'] ?? null),
                'staff_id' => $this->toId($data['staff_id'] ?? null), // null = any stylist
                'booking_date' => $data['booking_date'],
                'start_time' => $data['start_time'],
                'offer_code' => $data['promo_code'] ?? null,
                'customer_notes' => $data['customer_notes'] ?? null,
            ], 'online');
        } catch (ValidationException $e) {
            return redirect()->route('booking.create')
                ->withErrors($this->formErrors($e))
                ->withInput();
        }

        // The transaction is finished now, so a mail problem can't undo the booking.
        $this->mailer->newBooking($booking);
        $this->mailer->received($booking);

        // Only this browser session may open the confirmation page for this booking.
        $request->session()->put('booking_id', $booking->id);

        return redirect()->route('booking.confirmed', $booking->reference)
            ->with('success', 'Thank you, your booking has been received.');
    }

    // Show the confirmation page, only for the booking saved in this browser session (else 404).
    public function confirmed(Request $request, string $reference): View
    {
        $booking = Booking::with(['service', 'package', 'staff'])
            ->whereKey($request->session()->get('booking_id'))
            ->where('reference', $reference)
            ->first();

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
        $booking = $this->bookings->findForCustomer($data['reference'], $data['phone']);

        if ($booking === null) {
            return redirect()->route('booking.manage')
                ->withErrors(['reference' => self::NOT_FOUND])
                ->onlyInput('reference');
        }

        // A POST answer (not a redirect), so the reference and phone never go into the URL.
        return view('booking.manage', [
            'booking' => $this->forDisplay($booking),
            'canCancel' => $this->bookings->canCustomerCancel($booking),
            'cancelNote' => $this->cancelNote($booking),
            'lookup' => $data, // for the hidden fields of the cancel form
        ]);
    }

    // Cancel a booking: reference + phone must match again, and BookingService checks the time rule again.
    public function cancel(LookupBookingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $booking = $this->bookings->findForCustomer($data['reference'], $data['phone']);

        if ($booking === null) {
            return redirect()->route('booking.manage')->withErrors(['reference' => self::NOT_FOUND]);
        }

        if (! $this->bookings->canCustomerCancel($booking)) {
            return redirect()->route('booking.manage')->withErrors(['reference' => $this->cancelNote($booking)]);
        }

        $this->bookings->cancelByCustomer($booking);

        return redirect()->route('booking.manage')
            ->with('success', 'Your booking '.$booking->reference.' has been cancelled. The time is free for someone else now.');
    }

    // Why the cancel button is not shown (null when it is shown).
    private function cancelNote(Booking $booking): ?string
    {
        if ($this->bookings->canCustomerCancel($booking)) {
            return null;
        }

        if (! in_array($booking->status->value, ['pending', 'confirmed'], true)) {
            return 'This booking is '.$this->statusLabel($booking).', so it cannot be cancelled.';
        }

        return 'Your appointment is less than '.$this->cancelNoticeHours()
            .' hours away, so it can no longer be cancelled online. Please phone us.';
    }

    // BookingService names the promo field "offer_code"; on our form it is "promo_code".
    private function formErrors(ValidationException $e): array
    {
        $errors = $e->errors();

        if (isset($errors['offer_code'])) {
            $errors['promo_code'] = [$this->badCodeMessage()];
            unset($errors['offer_code']);
        }

        return $errors;
    }

    // Ready-to-print values for the confirmation and manage pages (no formatting in views).
    private function forDisplay(Booking $booking): object
    {
        $start = Carbon::parse($booking->booking_date->format('Y-m-d').' '.$booking->start_time, 'Pacific/Auckland');

        return (object) [
            'reference' => $booking->reference,
            'item_name' => $booking->service?->name ?? $booking->package?->name,
            'staff_name' => $booking->staff?->name ?? 'Any stylist',
            'date' => $start->format('D d/m/Y'),
            'time' => $start->format('g:i a'),
            'original_price' => $booking->original_price,
            'discount_amount' => $booking->discount_amount,
            'final_price' => $booking->final_price,
            'status' => ucfirst($this->statusLabel($booking)),
        ];
    }

    // "no_show" → "no show".
    private function statusLabel(Booking $booking): string
    {
        return str_replace('_', ' ', $booking->status->value);
    }

    // The same notice BookingService::canCustomerCancel() uses (admin setting, default 24 hours).
    private function cancelNoticeHours(): int
    {
        return (int) setting('cancellation_notice_hours', 24);
    }

    // The same text for every promo code problem (unknown, expired or not for this choice).
    private function badCodeMessage(): string
    {
        return 'This promo code is not valid for your choice, or it has expired.';
    }

    // Ids of the stylists who can do ALL the given services, as "1 2" for booking.js.
    private function staffWhoCanDo($staff, array $serviceIds): string
    {
        return $staff
            ->filter(fn ($person) => collect($serviceIds)->every(fn ($id) => $person->services->contains('id', $id)))
            ->pluck('id')
            ->implode(' ');
    }

    // "3" → 3, and "" or null → null.
    private function toId(mixed $value): ?int
    {
        return $value === null || $value === '' ? null : (int) $value;
    }

    // Booking dates from today to the last bookable day (admin setting); closed days come from SlotService.
    private function bookingDates(): array
    {
        $bookable = $this->slots->getBookableDates();

        if ($bookable === []) {
            return [];
        }

        $dates = [];
        $today = Carbon::today('Pacific/Auckland');
        $last = Carbon::parse(end($bookable), 'Pacific/Auckland');

        for ($date = $today->copy(); $date->lte($last); $date->addDay()) {
            $dates[] = (object) [
                'value' => $date->format('Y-m-d'),
                'day' => $date->isSameDay($today) ? 'Today' : $date->format('D'),
                'label' => $date->format('d/m/Y'),
                'closed' => ! in_array($date->format('Y-m-d'), $bookable, true),
            ];
        }

        return $dates;
    }
}
