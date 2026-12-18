<?php

namespace Tests\Feature\Site;

use App\Models\User;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use SeedsSiteData;

    // A correct message the tests can change one field at a time.
    private function validMessage(array $changes = []): array
    {
        return array_merge([
            'name' => 'Emma Wilson',
            'email' => 'emma@example.co.nz',
            'phone' => '021 123 4567',
            'subject' => 'Bridal booking',
            'message' => 'Hi, do you have time for a bridal trial in March?',
            'website' => '',
        ], $changes);
    }

    // A good message redirects back to the form (Post/Redirect/Get) with a thank-you note.
    public function test_valid_message_is_accepted(): void
    {
        $this->post('/contact', $this->validMessage())
            ->assertRedirect(route('contact').'#contact-form')
            ->assertSessionHas('success')
            ->assertSessionHasNoErrors();

        // The form is empty again: no old input is kept after success.
        $this->get('/contact')
            ->assertSee('your message has been sent')
            ->assertDontSee('value="Emma Wilson"', false);
    }

    // A good message is saved in the database (without the honeypot) and shows in the admin list.
    public function test_valid_message_is_saved_and_shown_to_admin(): void
    {
        $this->post('/contact', $this->validMessage())->assertSessionHasNoErrors();

        $this->assertDatabaseCount('contact_messages', 1);
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Emma Wilson',
            'email' => 'emma@example.co.nz',
            'phone' => '021 123 4567',
            'subject' => 'Bridal booking',
            'message' => 'Hi, do you have time for a bridal trial in March?',
            'is_read' => false,
        ]);

        $admin = User::create([
            'name' => 'Test Admin',
            'email' => 'test-admin@example.test',
            'password' => 'local-test-only-password',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin)->get('/admin/contact-messages')
            ->assertOk()
            ->assertSee('Emma Wilson')
            ->assertSee('Bridal booking');
    }

    // A refused message (honeypot filled) is not saved.
    public function test_rejected_message_is_not_saved(): void
    {
        $this->post('/contact', $this->validMessage(['website' => 'http://spam.example']));

        $this->assertDatabaseCount('contact_messages', 0);
    }

    // Wrong fields come back with error messages and the visitor's input.
    public function test_invalid_message_shows_errors_and_keeps_input(): void
    {
        $wrong = $this->validMessage([
            'name' => '',
            'email' => 'not-an-email',
            'phone' => '12345',
            'subject' => str_repeat('a', 151),
            'message' => 'short',
        ]);

        $this->post('/contact', $wrong)
            ->assertRedirect(route('contact').'#contact-form')
            ->assertSessionHasErrors(['name', 'email', 'phone', 'subject', 'message'])
            ->assertSessionHasInput('email', 'not-an-email');

        // Follow the redirect to see the errors under the fields.
        $this->followingRedirects()
            ->post('/contact', $wrong)
            ->assertSee('is-invalid', false)
            ->assertSee('aria-describedby="email-error"', false)
            ->assertSee('value="not-an-email"', false)
            ->assertSee('Please enter a New Zealand phone number');
    }

    // The phone number is optional, and +64 numbers are accepted.
    public function test_phone_is_optional_and_accepts_nz_formats(): void
    {
        $this->post('/contact', $this->validMessage(['phone' => '']))->assertSessionHasNoErrors();
        $this->post('/contact', $this->validMessage(['phone' => '+64 21 123 4567']))->assertSessionHasNoErrors();
    }

    // A filled honeypot field means a spam bot: the message is refused.
    public function test_honeypot_rejects_bots(): void
    {
        $this->post('/contact', $this->validMessage(['website' => 'http://spam.example']))
            ->assertSessionHasErrors('website')
            ->assertSessionMissing('success');
    }

    // The 4th message within a minute from the same IP gets our 429 page.
    public function test_contact_form_is_rate_limited(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->post('/contact', $this->validMessage())->assertRedirect();
        }

        $this->post('/contact', $this->validMessage())
            ->assertStatus(429)
            ->assertSee('Too many');
    }

    // The form posts to the real route with a CSRF token; the "coming soon" notes are gone.
    public function test_form_is_switched_on(): void
    {
        $this->get('/contact')
            ->assertSee('action="'.route('contact.store').'"', false)
            ->assertSee('name="_token"', false)
            ->assertDontSee('coming soon')
            ->assertDontSee('js-coming-soon', false);
    }
}
