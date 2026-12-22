<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    // Save a message from the contact form, then go back to the form with a thank-you note.
    public function store(StoreContactRequest $request): RedirectResponse
    {
        // Only the checked fields; the honeypot field is not part of the message.
        ContactMessage::create($request->safe()->only(['name', 'email', 'phone', 'subject', 'message']));

        // Post/Redirect/Get: a page refresh will not send the message twice.
        return redirect()->route('contact')
            ->withFragment('contact-form')
            ->with('success', 'Thank you, your message has been sent. We will reply as soon as we can.');
    }
}
