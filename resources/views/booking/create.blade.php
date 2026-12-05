@extends('layouts.app')

@section('title', 'Book an Appointment')
@section('meta_description', 'Book your DIS Signature Hair & Beauty Salon appointment online in a few easy steps.')

@section('content')
    <x-site.page-header title="Book an Appointment" text="Six short steps. You pay at the salon." />

    <div class="container section narrow">
        <x-site.alert type="info">Online booking is not switched on yet. You can try the steps; nothing is sent.</x-site.alert>

        <div class="booking-progress" hidden>
            <p class="fw-semibold mb-2" id="step-label" aria-live="polite"></p>
            <div class="progress" role="progressbar" aria-label="Booking progress" aria-valuemin="1" aria-valuemax="6" aria-valuenow="1">
                <div class="progress-bar"></div>
            </div>
        </div>

        {{-- DESIGN ONLY. POST /book is added in C4. method="post" keeps personal details out of the URL.
             Without JavaScript all steps are shown one under the other; booking.js shows one at a time. --}}
        <form action="#" method="post" id="booking-form" class="card mt-3">
            @csrf
            {{-- Honeypot (checked on the server in C4) --}}
            <div class="hp-field" aria-hidden="true">
                <label for="website">Leave this field empty</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="card-body p-4">
                <fieldset class="booking-step" data-title="Service or package">
                    <legend tabindex="-1">1. Choose a service or package</legend>

                    <h2 class="h6 mt-3">Services</h2>
                    @foreach ($services as $service)
                        <label class="choice">
                            <input type="radio" class="form-check-input" name="item" value="service:{{ $service->slug }}" required
                                   data-name="{{ $service->name }}" data-price="${{ number_format($service->price, 2) }}"
                                   data-staff="{{ $service->staff_list }}"
                                   @if ($selectedItem === 'service:'.$service->slug) checked @endif>
                            <span class="flex-grow-1">{{ $service->name }}
                                <span class="d-block small text-secondary">{{ $service->formatted_duration }}</span></span>
                            <span class="fw-semibold">${{ number_format($service->price, 2) }}</span>
                        </label>
                    @endforeach

                    <h2 class="h6 mt-4">Packages</h2>
                    @foreach ($packages as $package)
                        <label class="choice">
                            <input type="radio" class="form-check-input" name="item" value="package:{{ $package->slug }}" required
                                   data-name="{{ $package->name }}" data-price="${{ number_format($package->price, 2) }}"
                                   data-staff="{{ $package->staff_list }}"
                                   @if ($selectedItem === 'package:'.$package->slug) checked @endif>
                            <span class="flex-grow-1">{{ $package->name }}</span>
                            <span class="fw-semibold">${{ number_format($package->price, 2) }}</span>
                        </label>
                    @endforeach
                </fieldset>

                <fieldset class="booking-step" data-title="Stylist">
                    <legend tabindex="-1">2. Choose a stylist</legend>
                    <x-site.alert type="warning" class="js-staff-note" role="status" hidden>
                        Your chosen stylist does not do this one, so "Any stylist" is selected.
                    </x-site.alert>
                    <label class="choice">
                        <input type="radio" class="form-check-input" name="staff" value="" data-name="Any stylist"
                               @if ($selectedStaff === '') checked @endif>
                        <span>Any stylist</span>
                    </label>
                    @foreach ($staff as $person)
                        <label class="choice">
                            <input type="radio" class="form-check-input" name="staff" value="{{ $person->slug }}" data-name="{{ $person->name }}"
                                   @if ($selectedStaff === $person->slug) checked @endif>
                            <span>{{ $person->name }} <span class="d-block small text-secondary">{{ $person->role }}</span></span>
                        </label>
                    @endforeach
                </fieldset>

                <fieldset class="booking-step" data-title="Date">
                    <legend tabindex="-1">3. Choose a date</legend>
                    <div class="choice-grid">
                        @foreach ($dates as $date)
                            <label class="choice">
                                <input type="radio" class="form-check-input" name="booking_date" value="{{ $date->value }}" required
                                       data-name="{{ $date->day }} {{ $date->label }}" @if ($date->closed) disabled @endif>
                                <span>{{ $date->day }} {{ $date->label }}
                                    @if ($date->closed)
                                        <span class="d-block small">Closed</span>
                                    @endif
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <fieldset class="booking-step" data-title="Time">
                    <legend tabindex="-1">4. Choose a time</legend>
                    <div class="choice-grid">
                        @foreach ($times as $value => $label)
                            <label class="choice">
                                <input type="radio" class="form-check-input" name="start_time" value="{{ $value }}" required data-name="{{ $label }}">
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <fieldset class="booking-step" data-title="Your details">
                    <legend tabindex="-1">5. Your details</legend>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" autocomplete="name" maxlength="100" required>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="tel" class="form-control" id="phone" name="phone" autocomplete="tel" maxlength="20"
                                   pattern="(\+64|0)[ \-]?[2-9]([ \-]?[0-9]){6,9}" aria-describedby="phone-help" required>
                            <div id="phone-help" class="form-text">For example 021 123 4567 or +64 21 123 4567.</div>
                        </div>
                        <div class="col-12">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" autocomplete="email" maxlength="150" required>
                        </div>
                        <div class="col-12">
                            <label for="notes" class="form-label">Notes (optional)</label>
                            <textarea class="form-control" id="notes" name="customer_notes" rows="3" maxlength="500"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="promo_code" class="form-label">Promo code (optional)</label>
                            <input type="text" class="form-control" id="promo_code" name="promo_code" maxlength="30" aria-describedby="promo-help">
                            <div id="promo-help" class="form-text">The discount is worked out by the salon's system (coming soon).</div>
                        </div>
                    </div>
                    <p class="mt-3 mb-0">Price: <strong data-summary="price">Not chosen</strong> <span class="small text-secondary">GST incl.</span></p>
                </fieldset>

                <fieldset class="booking-step" data-title="Review and confirm">
                    <legend tabindex="-1">6. Review and confirm</legend>
                    <dl class="row">
                        <dt class="col-sm-4">Service</dt><dd class="col-sm-8" data-summary="item">Not chosen</dd>
                        <dt class="col-sm-4">Stylist</dt><dd class="col-sm-8" data-summary="staff">Not chosen</dd>
                        <dt class="col-sm-4">Date</dt><dd class="col-sm-8" data-summary="date">Not chosen</dd>
                        <dt class="col-sm-4">Time</dt><dd class="col-sm-8" data-summary="time">Not chosen</dd>
                        <dt class="col-sm-4">Name</dt><dd class="col-sm-8" data-summary="name">Not entered</dd>
                        <dt class="col-sm-4">Phone</dt><dd class="col-sm-8" data-summary="phone">Not entered</dd>
                        <dt class="col-sm-4">Email</dt><dd class="col-sm-8" data-summary="email">Not entered</dd>
                        <dt class="col-sm-4">Price (GST incl.)</dt><dd class="col-sm-8" data-summary="price">Not chosen</dd>
                    </dl>
                    <p class="small">Please give at least 24 hours notice to cancel. Payment is made at the salon.
                        <a href="{{ route('policies') }}" target="_blank" rel="noopener noreferrer">Read the full policy (opens in a new tab)</a>.</p>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="agree" name="agree" value="1" required>
                        <label class="form-check-label" for="agree">I agree to the booking and privacy policies</label>
                    </div>
                </fieldset>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button type="button" class="btn btn-outline-primary js-back" hidden>Back</button>
                    <button type="button" class="btn btn-primary ms-auto js-next" hidden>Next</button>
                    <button type="submit" class="btn btn-primary ms-auto js-submit">Confirm booking</button>
                </div>

                <x-site.alert type="warning" class="mt-3 mb-0 js-coming-soon-message" role="status" hidden>
                    Your booking was not sent: online booking is not switched on yet. Please phone us to book.
                </x-site.alert>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/booking.js') }}" defer></script>
@endsection
