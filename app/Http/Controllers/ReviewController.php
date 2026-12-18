<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Http\Requests\StoreReviewRequest;
use App\Models\Testimonial;
use App\Services\BookingService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Customer reviews: only someone whose booking is "completed" may leave one, once per booking.
 * New reviews wait for admin approval before they appear on the website.
 */
class ReviewController extends Controller
{
    public function __construct(private BookingService $bookings) {}

    public function create(): View
    {
        return view('reviews.create');
    }

    public function store(StoreReviewRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $booking = $this->bookings->findForCustomer($data['reference'], $data['phone']);

        if ($booking === null
            || $booking->status !== BookingStatus::COMPLETED
            || Testimonial::where('booking_id', $booking->id)->exists()) {
            return $this->refuse();
        }

        try {
            Testimonial::create([
                'booking_id' => $booking->id,
                'customer_name' => $this->publicName((string) $booking->customer?->name),
                'rating' => $data['rating'],
                'message' => $data['message'],
                'is_approved' => false,
            ]);
        } catch (UniqueConstraintViolationException) {
            return $this->refuse(); // two submits at the same moment
        }

        return redirect()->route('review.create')
            ->with('success', 'Thank you for your review! It will appear on our website once the salon has checked it.');
    }

    private function refuse(): RedirectResponse
    {
        return redirect()->route('review.create')
            ->withErrors(['reference' => StoreReviewRequest::GENERIC_ERROR])
            ->withInput(request()->only('reference', 'rating', 'message'));
    }

    // "Emma Wilson" → "Emma W." so the full name of a customer is never published.
    private function publicName(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $first = $parts[0] ?? '';
        if ($first === '') {
            return 'Customer';
        }

        return count($parts) > 1 ? $first.' '.Str::upper(Str::substr(end($parts), 0, 1)).'.' : $first;
    }
}
