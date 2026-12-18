<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Carbon;

// Email to the customer: we received their online booking (it still needs the salon's confirmation).
class BookingReceived extends Mailable
{
    public function __construct(public Booking $booking) {}

    // Subject line with the booking reference.
    public function envelope(): Envelope
    {
        return new Envelope(subject: 'We received your booking '.$this->booking->reference);
    }

    // The view only prints ready-made text; all formatting happens here.
    public function content(): Content
    {
        $booking = $this->booking;

        return new Content(
            view: 'emails.booking-received',
            with: [
                'salonName' => setting('salon_name', config('salon.name')),
                'salonPhone' => setting('salon_phone', config('salon.phone')),
                'customerName' => $booking->customer?->name,
                'reference' => $booking->reference,
                'item' => $booking->service?->name ?? $booking->package?->name,
                'stylist' => $booking->staff?->name ?? 'Any stylist',
                'date' => $booking->booking_date->format('d/m/Y'),
                'time' => Carbon::parse($booking->start_time)->format('g:i a'),
                'price' => '$'.number_format((float) $booking->final_price, 2),
            ],
        );
    }
}
