<?php

namespace App\Support\Site;

/**
 * DEMO ONLY: keeps bookings in the visitor's session until the database is ready.
 * So a visitor sees only their own bookings, and they are gone when the session ends.
 * C3: this class is deleted; the Booking model (bookings table) takes its place.
 */
class DemoBookingStore
{
    // Session key that holds the list of bookings, keyed by reference.
    private const KEY = 'demo_bookings';

    // Every booking made in this session. C3: Booking::query().
    public function all(): array
    {
        return session(self::KEY, []);
    }

    // One booking by its reference, or null. C3: Booking::where('reference', $reference)->first().
    public function find(string $reference): ?array
    {
        return $this->all()[$reference] ?? null;
    }

    // Add a new booking, or replace one with the same reference (e.g. after cancelling).
    public function save(array $booking): void
    {
        session()->put(self::KEY.'.'.$booking['reference'], $booking);
    }
}
