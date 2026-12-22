<?php

namespace App\Http\Requests;

use App\Support\Site\NzPhone;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Rules for "Manage my booking": find (POST /my-booking) and cancel (POST /my-booking/cancel).
 * Both need the booking reference AND the phone number used for the booking.
 */
class LookupBookingRequest extends FormRequest
{
    // Anyone may look up a booking; the reference + phone pair is the "password".
    public function authorize(): bool
    {
        return true;
    }

    // "ds-7k4q2m8p3xwz " → "DS-7K4Q2M8P3XWZ", so small letters and spaces still match.
    protected function prepareForValidation(): void
    {
        $this->merge(['reference' => strtoupper(trim((string) $this->input('reference')))]);
    }

    public function rules(): array
    {
        return [
            // "DS-" + 12 capital letters/digits (BookingService makes them like this).
            'reference' => ['required', 'string', 'regex:/^DS-[A-Z0-9]{12}$/'],
            'phone' => ['required', 'string', 'max:20', 'regex:'.NzPhone::REGEX],
        ];
    }

    // Friendly messages. They only talk about the format, never about whether a booking exists.
    public function messages(): array
    {
        return [
            'reference.regex' => 'A booking reference looks like DS-7K4Q2M8P3XWZ.',
            'phone.regex' => 'Please enter a New Zealand phone number, for example 021 123 4567.',
        ];
    }

    // After an error, go back to the lookup form.
    protected function getRedirectUrl(): string
    {
        return route('booking.manage');
    }
}
