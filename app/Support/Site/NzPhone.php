<?php

namespace App\Support\Site;

/**
 * New Zealand phone numbers, written once for every form (contact, booking, manage booking).
 * Accepted: "021 123 4567", "021-123-4567", "+64 21 123 4567", "09 999 0000".
 */
class NzPhone
{
    // +64 or 0, then an area/mobile digit 2–9, then 6 to 9 more digits (spaces or hyphens allowed).
    public const REGEX = '/^(\+64|0)[ -]?[2-9]([ -]?[0-9]){6,9}$/';

    // The same number always gives the same text, so "+64 21 123 4567" matches "0211234567".
    public static function normalize(string $phone): string
    {
        $digits = str_replace([' ', '-'], '', $phone);

        if (str_starts_with($digits, '+64')) {
            $digits = '0'.substr($digits, 3);
        }

        return $digits;
    }
}
