@extends('layouts.app')

@section('title', 'Leave a Review')
@section('meta_description', 'Tell us about your visit to '.config('salon.name').'. Reviews are for completed bookings.')
@section('noindex', 'yes')

@section('content')
    <x-site.page-header title="Leave a Review" text="Tell us how your appointment went." />

    <div class="container section narrow">
        @if (session('success'))
            <x-site.alert type="success" role="status">{{ session('success') }}</x-site.alert>
        @endif

        <div class="card">
            <div class="card-body p-4">
                {{-- One message for every refusal, so nobody can find out which references exist --}}
                @error('reference')
                    <x-site.alert type="danger" role="alert">{{ $message }}</x-site.alert>
                @enderror
                @error('website')
                    <x-site.alert type="danger" role="alert">{{ $message }}</x-site.alert>
                @enderror

                <p class="text-secondary">Reviews are for completed appointments. Use the booking reference and phone number from your booking.</p>

                <form action="{{ route('review.store') }}" method="post" class="js-submit-once">
                    @csrf
                    {{-- Honeypot: real people never see or fill this field (checked in StoreReviewRequest) --}}
                    <div class="hp-field" aria-hidden="true">
                        <label for="website">Leave this field empty</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="mb-3">
                        <label for="reference" class="form-label">Booking reference</label>
                        <input type="text" class="form-control @error('reference') is-invalid @enderror" id="reference" name="reference"
                               value="{{ old('reference') }}" maxlength="20" autocomplete="off" required aria-describedby="reference-help">
                        <div id="reference-help" class="form-text">For example DS-7K4Q2M8P3XWZ.</div>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone number used for the booking</label>
                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone"
                               autocomplete="tel" maxlength="20" required
                               @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
                        <x-site.field-error name="phone" />
                    </div>
                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating</label>
                        <select class="form-select @error('rating') is-invalid @enderror" id="rating" name="rating" required
                                @error('rating') aria-invalid="true" aria-describedby="rating-error" @enderror>
                            <option value="">Choose…</option>
                            @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" @selected((string) old('rating') === (string) $i)>{{ $i }} {{ $i === 1 ? 'star' : 'stars' }}</option>
                            @endfor
                        </select>
                        <x-site.field-error name="rating" />
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Your review</label>
                        <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message"
                                  rows="5" maxlength="500" required
                                  @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                        <x-site.field-error name="message" />
                    </div>
                    <button type="submit" class="btn btn-primary">Send review</button>
                </form>
            </div>
        </div>
    </div>
@endsection
