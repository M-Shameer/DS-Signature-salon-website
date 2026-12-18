<?php

namespace App\Services;

use App\Mail\BookingCancelled;
use App\Mail\BookingReceived;
use App\Mail\NewBookingAdmin;
use App\Models\Booking;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Booking emails. Call these only AFTER the booking transaction has finished.
 * A mail error is written to the log and never breaks the booking itself.
 */
class BookingMailer
{
    // Tell the salon about a new booking: salon email from settings, else ADMIN_EMAIL from .env.
    public function newBooking(Booking $booking): void
    {
        $to = setting('salon_email') ?: config('mail.admin_address');

        if (! $to) {
            return; // no address set up yet
        }

        try {
            $booking->load(['customer', 'service', 'package', 'staff']);
            Mail::to($to)->send(new NewBookingAdmin($booking));
        } catch (Throwable $e) {
            Log::error('New booking email failed for '.$booking->reference.': '.$e->getMessage());
        }
    }

    // Tell the customer we received their booking (only if they gave an email).
    public function received(Booking $booking): void
    {
        $booking->load(['customer', 'service', 'package', 'staff']);
        $to = $booking->customer?->email;

        if (! $to) {
            return;
        }

        try {
            Mail::to($to)->send(new BookingReceived($booking));
        } catch (Throwable $e) {
            Log::error('Booking received email failed for '.$booking->reference.': '.$e->getMessage());
        }
    }

    // Tell the customer the salon cancelled their booking (only if they gave an email).
    public function cancelled(Booking $booking): void
    {
        $booking->load(['customer', 'service', 'package']);
        $to = $booking->customer?->email;

        if (! $to) {
            return;
        }

        try {
            Mail::to($to)->send(new BookingCancelled($booking));
        } catch (Throwable $e) {
            Log::error('Cancel email failed for '.$booking->reference.': '.$e->getMessage());
        }
    }
}
