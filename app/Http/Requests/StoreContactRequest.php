<?php

namespace App\Http\Requests;

use App\Support\Site\NzPhone;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Rules for the contact form (POST /contact).
 * If a rule fails, Laravel sends the visitor back to the form with the errors and their input.
 */
class StoreContactRequest extends FormRequest
{
    // Anyone may send a message (no login on the customer side).
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email:rfc', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:'.NzPhone::REGEX],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            // Honeypot: hidden from people, so it must be empty. Bots fill every field.
            'website' => ['prohibited'],
        ];
    }

    // Friendly messages for the rules people can get wrong.
    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a New Zealand phone number, for example 021 123 4567.',
            'message.min' => 'Please write a little more (at least 10 characters).',
            'website.prohibited' => 'Your message could not be sent. Please try again or phone us.',
        ];
    }

    // After an error, go back to the form itself (not the top of the page).
    protected function getRedirectUrl(): string
    {
        return route('contact').'#contact-form';
    }
}
