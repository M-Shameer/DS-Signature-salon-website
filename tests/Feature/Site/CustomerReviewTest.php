<?php

namespace Tests\Feature\Site;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Http\Requests\StoreReviewRequest;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use Tests\TestCase;

/**
 * Customer reviews: only for a completed booking, one per booking, hidden until approved.
 */
class CustomerReviewTest extends TestCase
{
    use SeedsSiteData;

    private function booking(BookingStatus $status, string $reference = 'DS-AAAABBBBCCCC'): Booking
    {
        $customer = Customer::firstOrCreate(['phone' => '+64211234567'], ['name' => 'Emma Wilson', 'email' => 'emma@example.co.nz']);

        return Booking::create([
            'reference' => $reference, 'customer_id' => $customer->id, 'service_id' => Service::value('id'),
            'booking_date' => '2026-12-01', 'start_time' => '10:00:00', 'end_time' => '11:00:00',
            'original_price' => 100, 'discount_amount' => 0, 'final_price' => 100,
            'status' => $status, 'source' => BookingSource::ONLINE,
        ]);
    }

    private function review(array $overrides = []): array
    {
        return array_merge([
            'reference' => 'ds-aaaabbbbcccc',
            'phone' => '021 123 4567',
            'rating' => 5,
            'message' => 'Lovely haircut, very friendly team.',
            'website' => '',
        ], $overrides);
    }

    public function test_completed_booking_can_leave_a_pending_review(): void
    {
        $booking = $this->booking(BookingStatus::COMPLETED);

        $this->post('/review', $this->review())
            ->assertRedirect(route('review.create'))
            ->assertSessionHasNoErrors();

        $review = Testimonial::where('booking_id', $booking->id)->sole();
        $this->assertFalse($review->is_approved);
        $this->assertSame('Emma W.', $review->customer_name);
        $this->assertSame(5, $review->rating);
    }

    public function test_incomplete_booking_is_refused(): void
    {
        foreach ([BookingStatus::PENDING, BookingStatus::CONFIRMED, BookingStatus::CANCELLED, BookingStatus::NO_SHOW] as $i => $status) {
            $reference = 'DS-AAAABBBBCCC'.$i;
            $this->booking($status, $reference);

            $this->post('/review', $this->review(['reference' => $reference, 'phone' => '021 123 4567']))
                ->assertRedirect(route('review.create'))
                ->assertSessionHasErrors(['reference' => StoreReviewRequest::GENERIC_ERROR]);
            $this->travel(61)->seconds(); // stay under the 3-per-minute limit
        }

        $this->assertSame(0, Testimonial::whereNotNull('booking_id')->count());
    }

    public function test_wrong_phone_gets_the_same_generic_error(): void
    {
        $this->booking(BookingStatus::COMPLETED);

        $this->post('/review', $this->review(['phone' => '021 999 9999']))
            ->assertSessionHasErrors(['reference' => StoreReviewRequest::GENERIC_ERROR]);
        $this->post('/review', $this->review(['website' => 'http://spam.example']))
            ->assertSessionHasErrors(['website' => StoreReviewRequest::GENERIC_ERROR]);

        $this->assertSame(0, Testimonial::whereNotNull('booking_id')->count());
    }

    public function test_second_review_for_the_same_booking_is_refused(): void
    {
        $this->booking(BookingStatus::COMPLETED);

        $this->post('/review', $this->review())->assertSessionHasNoErrors();
        $this->post('/review', $this->review(['message' => 'Again!']))
            ->assertSessionHasErrors(['reference' => StoreReviewRequest::GENERIC_ERROR]);

        $this->assertSame(1, Testimonial::whereNotNull('booking_id')->count());
    }

    public function test_rating_and_message_length_are_validated(): void
    {
        $this->booking(BookingStatus::COMPLETED);

        $this->post('/review', $this->review(['rating' => 6, 'message' => str_repeat('a', 501)]))
            ->assertSessionHasErrors(['rating', 'message']);

        $this->assertSame(0, Testimonial::whereNotNull('booking_id')->count());
    }

    public function test_unapproved_review_is_hidden_until_the_admin_approves_it(): void
    {
        $this->booking(BookingStatus::COMPLETED);
        $this->post('/review', $this->review(['message' => 'Unique review text for this test.']));

        $this->get('/')->assertOk()->assertDontSee('Unique review text for this test.');
        $this->get('/about')->assertOk()->assertDontSee('Unique review text for this test.');

        Testimonial::whereNotNull('booking_id')->update(['is_approved' => true]);
        $this->get('/')->assertSee('Unique review text for this test.');
    }

    public function test_form_is_limited_to_three_tries_per_minute(): void
    {
        foreach (range(1, 3) as $try) {
            $this->post('/review', $this->review())->assertRedirect();
        }
        $this->post('/review', $this->review())->assertTooManyRequests();
    }

    public function test_admin_sees_reviews_menu_and_pending_filter(): void
    {
        $this->booking(BookingStatus::COMPLETED);
        $this->post('/review', $this->review(['message' => 'Waiting for approval text.']));
        Testimonial::create(['customer_name' => 'Old Client', 'rating' => 4, 'message' => 'Approved old review text.', 'is_approved' => true]);

        $admin = User::create(['name' => 'Test Admin', 'email' => 'review-admin@example.test', 'password' => 'local-test-only-password', 'role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->get('/admin/testimonials?status=pending')
            ->assertOk()
            ->assertSee('<span>Reviews</span>', false)
            ->assertSee('Waiting for approval text.')
            ->assertSee('DS-AAAABBBBCCCC')
            ->assertDontSee('Approved old review text.');

        $this->actingAs($admin)->get('/admin/testimonials')
            ->assertSee('Approved old review text.');
    }
}
