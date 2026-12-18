<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Carbon;

// Email to the salon: a new booking was made (online, phone or walk-in).
class NewBookingAdmin extends Mailable
{
    public function __construct(public Booking $booking) {}

    // Subject line with the booking reference.
    public function envelope(): Envelope
    {
        return new Envelope(subject: 'New booking '.$this->booking->reference);
    }

    // The view only prints ready-made text; all formatting happens here.
    public function content(): Content
    {
        $booking = $this->booking;

        return new Content(
            view: 'emails.new-booking',
            with: [
                'reference' => $booking->reference,
                'customerName' => $booking->customer?->name,
                'customerPhone' => $booking->customer?->phone,
                'customerEmail' => $booking->customer?->email,
                'item' => $booking->service?->name ?? $booking->package?->name,
                'stylist' => $booking->staff?->name ?? 'Any stylist',
                'date' => $booking->booking_date->format('d/m/Y'),
                'time' => Carbon::parse($booking->start_time)->format('g:i a'),
                'price' => '$'.number_format((float) $booking->final_price, 2),
                'status' => $booking->status->value,
                'source' => $booking->source->value,
                'notes' => $booking->customer_notes,
            ],
        );
    }
}
