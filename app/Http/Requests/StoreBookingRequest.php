<?php

namespace App\Http\Requests;

use App\Http\Controllers\DummyData;
use App\Support\Site\NzPhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

/**
 * Rules for the booking form (POST /book).
 * The form sends one radio "item" like "service:3" or "package:2"; here it becomes
 * service_id OR package_id (exactly one). No price is accepted from the browser.
 */
class StoreBookingRequest extends FormRequest
{
    use DummyData;

    // Anyone may book (guest booking, no login).
    public function authorize(): bool
    {
        return true;
    }

    // Runs BEFORE the rules: split "service:3" into service_id = 3 (and package_id = null).
    // Both keys are always overwritten, so nobody can send service_id and package_id themselves.
    protected function prepareForValidation(): void
    {
        $parts = explode(':', (string) $this->input('item'), 2);
        $type = $parts[0];
        $id = $parts[1] ?? null;

        $this->merge([
            'service_id' => $type === 'service' ? $id : null,
            'package_id' => $type === 'package' ? $id : null,
        ]);
    }

    public function rules(): array
    {
        $today = Carbon::today('Pacific/Auckland');
        $lastDay = $today->copy()->addDays(config('salon.booking_days_ahead') - 1);

        return [
            'item' => ['required', 'string', 'regex:/^(service|package):[0-9]+$/'],
            // Exactly one of the two. C3: exists:services,id / exists:packages,id (active only).
            'service_id' => ['nullable', 'integer', 'required_without:package_id', 'prohibits:package_id',
                Rule::in(array_column($this->services(), 'id'))],
            'package_id' => ['nullable', 'integer', 'required_without:service_id',
                Rule::in(array_column($this->packages(), 'id'))],
            // Empty = "Any stylist". C3: exists:staff,id (active only).
            'staff_id' => ['nullable', 'integer', Rule::in(array_column($this->staff(), 'id'))],
            'booking_date' => ['required', 'date_format:Y-m-d',
                'after_or_equal:'.$today->format('Y-m-d'), 'before_or_equal:'.$lastDay->format('Y-m-d')],
            'start_time' => ['required', 'date_format:H:i'],
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20', 'regex:'.NzPhone::REGEX],
            'email' => ['required', 'string', 'email:rfc', 'max:150'],
            'customer_notes' => ['nullable', 'string', 'max:500'],
            'promo_code' => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9-]+$/'],
            'agree' => ['accepted'],
            // Honeypot: hidden from people, so it must be empty.
            'website' => ['prohibited'],
        ];
    }

    // Friendly messages for the rules people can get wrong.
    public function messages(): array
    {
        return [
            'item.required' => 'Please choose a service or package.',
            'item.regex' => 'Please choose a service or package from the list.',
            'service_id.in' => 'Please choose a service from the list.',
            'package_id.in' => 'Please choose a package from the list.',
            'staff_id.in' => 'Please choose a stylist from the list.',
            'booking_date.after_or_equal' => 'Please choose a date from today onwards.',
            'booking_date.before_or_equal' => 'Please choose a date within the next '.config('salon.booking_days_ahead').' days.',
            'start_time.required' => 'Please choose a time.',
            'phone.regex' => 'Please enter a New Zealand phone number, for example 021 123 4567.',
            'promo_code.regex' => 'A promo code has only letters, numbers and hyphens.',
            'agree.accepted' => 'Please tick the box to agree to the booking and privacy policies.',
            'website.prohibited' => 'Your booking could not be sent. Please try again or phone us.',
        ];
    }

    // After an error, always go back to the booking form (old() refills it).
    protected function getRedirectUrl(): string
    {
        return route('booking.create');
    }
}
