<?php

namespace App\Http\Requests;

use App\Support\Site\NzPhone;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Rules for the customer review form (POST /review).
 * The booking reference + phone prove the visitor really had the appointment.
 */
class StoreReviewRequest extends FormRequest
{
    // Shown for every refusal (unknown booking, not completed, already reviewed, honeypot),
    // so nobody can find out which references exist or what state they are in.
    public const GENERIC_ERROR = "We couldn't accept a review for those details. Please check them or phone the salon.";

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['reference' => strtoupper(trim((string) $this->input('reference')))]);
    }

    public function rules(): array
    {
        return [
            'reference' => ['required', 'string', 'regex:/^DS-[A-Z0-9]{12}$/'],
            'phone' => ['required', 'string', 'max:20', 'regex:'.NzPhone::REGEX],
            'rating' => ['required', 'integer', 'between:1,5'],
            'message' => ['required', 'string', 'max:500'],
            // Honeypot: hidden from people, so it must be empty.
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'reference.regex' => 'A booking reference looks like DS-7K4Q2M8P3XWZ.',
            'phone.regex' => 'Please enter a New Zealand phone number, for example 021 123 4567.',
            'rating.*' => 'Please choose a rating from 1 to 5 stars.',
            'message.max' => 'Please keep your review under 500 characters.',
            'website.prohibited' => self::GENERIC_ERROR,
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('review.create');
    }
}
