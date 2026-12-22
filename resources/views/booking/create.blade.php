@extends('layouts.app')

@section('title', 'Book an Appointment')
@section('meta_description', 'Book your '.config('salon.name').' appointment online in a few easy steps.')

@section('content')
    <x-site.page-header title="Book an Appointment" text="Six short steps. You pay at the salon." />

    <div class="container section narrow">
        {{-- Errors from StoreBookingRequest (or "time just taken") after the form came back --}}
        @if ($errors->any())
            <x-site.alert type="danger" role="alert" class="js-booking-errors">
                <p class="fw-semibold mb-1">Please check your booking:</p>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-site.alert>
        @endif

        <noscript>
            <x-site.alert type="warning">The free times need JavaScript. Please turn it on, or phone us to book.</x-site.alert>
        </noscript>

        <div class="booking-progress" hidden>
            <p class="fw-semibold mb-2" id="step-label" aria-live="polite"></p>
            <div class="progress" role="progressbar" aria-label="Booking progress" aria-valuemin="1" aria-valuemax="6" aria-valuenow="1">
                <div class="progress-bar"></div>
            </div>
        </div>

        {{-- method="post" keeps personal details out of the URL.
             Without JavaScript all steps are shown one under the other; booking.js shows one at a time.
             No price is sent: the server works it out again (PricingService). --}}
        <form action="{{ route('booking.store') }}" method="post" id="booking-form" class="card mt-3">
            @csrf
            {{-- Honeypot: real people never see or fill this field (checked in StoreBookingRequest) --}}
            <div class="hp-field" aria-hidden="true">
                <label for="website">Leave this field empty</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="card-body p-4">
                <fieldset class="booking-step" data-title="Service or package">
                    <legend tabindex="-1">1. Choose a service or package</legend>
                    <x-site.field-error name="item" class="d-block mb-2" />
                    <x-site.field-error name="service_id" class="d-block mb-2" />
                    <x-site.field-error name="package_id" class="d-block mb-2" />

                    <h2 class="h6 mt-3">Services</h2>
                    @foreach ($services as $service)
                        <label class="choice">
                            <input type="radio" class="form-check-input" name="item" value="service:{{ $service->id }}" required
                                   data-name="{{ $service->name }}" data-price="{{ $service->price_label }}"
                                   data-price-from="{{ $service->price_is_from ? 'From ' : '' }}"
                                   data-staff="{{ $service->staff_list }}"
                                   @if ($selectedItem === 'service:'.$service->id) checked @endif>
                            <span class="flex-grow-1">{{ $service->name }}
                                <span class="d-block small text-secondary">{{ $service->formatted_duration }}</span></span>
                            <span class="fw-semibold">{{ $service->price_label }}</span>
                        </label>
                    @endforeach

                    <h2 class="h6 mt-4">Packages</h2>
                    @foreach ($packages as $package)
                        <label class="choice">
                            <input type="radio" class="form-check-input" name="item" value="package:{{ $package->id }}" required
                                   data-name="{{ $package->name }}" data-price="${{ number_format($package->price, 2) }}"
                                   data-staff="{{ $package->staff_list }}"
                                   @if ($selectedItem === 'package:'.$package->id) checked @endif>
                            <span class="flex-grow-1">{{ $package->name }}</span>
                            <span class="fw-semibold">${{ number_format($package->price, 2) }}</span>
                        </label>
                    @endforeach

                    <p class="small text-secondary mt-3 mb-0">Want more than one service? Choose a package, or mention it in the notes.</p>
                </fieldset>

                <fieldset class="booking-step" data-title="Stylist">
                    <legend tabindex="-1">2. Choose a stylist</legend>
                    {{-- Shown by booking.js when the page opened with ?service= or ?package= --}}
                    <p class="js-selected-item" hidden>Selected: <strong data-summary="item"></strong> —
                        <button type="button" class="btn btn-link p-0 align-baseline js-change-item">Change</button></p>
                    <x-site.field-error name="staff_id" class="d-block mb-2" />
                    <x-site.alert type="warning" class="js-staff-note" role="status" hidden>
                        Your chosen stylist does not do this one, so "Any stylist" is selected. You can choose another stylist below.
                    </x-site.alert>
                    <label class="choice">
                        <input type="radio" class="form-check-input" name="staff_id" value="" data-name="Any stylist"
                               @if ($selectedStaff === '') checked @endif>
                        <span>Any stylist</span>
                    </label>
                    @foreach ($staff as $person)
                        <label class="choice">
                            <input type="radio" class="form-check-input" name="staff_id" value="{{ $person->id }}" data-name="{{ $person->name }}"
                                   @if ($selectedStaff === (string) $person->id) checked @endif>
                            <span>{{ $person->name }} <span class="d-block small text-secondary">{{ $person->role }}</span></span>
                        </label>
                    @endforeach
                </fieldset>

                <fieldset class="booking-step" data-title="Date">
                    <legend tabindex="-1">3. Choose a date</legend>
                    {{-- Shown by booking.js when "Book with {name}" (?staff=) chose the stylist, so step 2 was skipped --}}
                    <p class="js-selected-staff" hidden>Stylist: <strong data-summary="staff"></strong> —
                        <button type="button" class="btn btn-link p-0 align-baseline js-change-staff">Change</button></p>
                    <x-site.field-error name="booking_date" class="d-block mb-2" />
                    <div class="choice-grid">
                        @foreach ($dates as $date)
                            <label class="choice">
                                <input type="radio" class="form-check-input" name="booking_date" value="{{ $date->value }}" required
                                       data-name="{{ $date->day }} {{ $date->label }}" @if ($date->closed) disabled @endif
                                       @if ($selectedDate === $date->value) checked @endif>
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
                    <x-site.field-error name="start_time" class="d-block mb-2" />
                    {{-- booking.js asks the server for the free times (GET /book/slots) and adds a radio for each --}}
                    <p class="js-slots-status" role="status" aria-live="polite">Choose a service and a date to see the free times.</p>
                    <div class="choice-grid js-slots" data-url="{{ route('booking.slots') }}" data-old-time="{{ $selectedTime }}"></div>
                </fieldset>

                <fieldset class="booking-step" data-title="Your details">
                    <legend tabindex="-1">5. Your details</legend>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                                   value="{{ old('name') }}" autocomplete="name" maxlength="100" required
                                   @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                            <x-site.field-error name="name" />
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone"
                                   value="{{ old('phone') }}" autocomplete="tel" maxlength="20"
                                   pattern="(\+64|0)[ \-]?[2-9]([ \-]?[0-9]){6,9}" aria-describedby="phone-help @error('phone') phone-error @enderror" required
                                   @error('phone') aria-invalid="true" @enderror>
                            <div id="phone-help" class="form-text">For example 021 123 4567 or +64 21 123 4567.</div>
                            <x-site.field-error name="phone" class="d-block" />
                        </div>
                        <div class="col-12">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                                   value="{{ old('email') }}" autocomplete="email" maxlength="150" required
                                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                            <x-site.field-error name="email" />
                        </div>
                        <div class="col-12">
                            <label for="notes" class="form-label">Notes (optional)</label>
                            <textarea class="form-control @error('customer_notes') is-invalid @enderror" id="notes" name="customer_notes"
                                      rows="3" maxlength="500">{{ old('customer_notes') }}</textarea>
                            <x-site.field-error name="customer_notes" />
                        </div>
                        <div class="col-md-8">
                            <label for="promo_code" class="form-label">Promo code (optional)</label>
                            <div class="input-group">
                                <input type="text" class="form-control @error('promo_code') is-invalid @enderror" id="promo_code" name="promo_code"
                                       value="{{ old('promo_code') }}" maxlength="30" autocomplete="off"
                                       aria-describedby="promo-message @error('promo_code') promo_code-error @enderror">
                                {{-- booking.js asks the server for the price (GET /book/price) --}}
                                <button type="button" class="btn btn-outline-primary js-apply-code" data-url="{{ route('booking.price') }}">Apply</button>
                            </div>
                            <div id="promo-message" class="form-text" role="status" aria-live="polite"></div>
                            <x-site.field-error name="promo_code" class="d-block" />
                        </div>
                    </div>
                    <div class="mt-3">
                        {{-- Shown by booking.js only after "Apply" accepted the code --}}
                        <p class="mb-1 js-discount-row" hidden>Discount: <strong data-summary="discount"></strong></p>
                        <p class="mb-0">Total: <strong data-summary="final">Not chosen</strong> <span class="small text-secondary">GST incl.</span></p>
                    </div>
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
                        <dt class="col-sm-4">Price</dt><dd class="col-sm-8" data-summary="original">Not chosen</dd>
                        <dt class="col-sm-4 js-discount-row" hidden>Discount</dt><dd class="col-sm-8 js-discount-row" data-summary="discount" hidden></dd>
                        <dt class="col-sm-4">Total (GST incl.)</dt><dd class="col-sm-8 fw-semibold" data-summary="final">Not chosen</dd>
                    </dl>
                    <p class="small">The salon's system checks the price again when you confirm.
                        Please give at least {{ config('salon.cancel_notice_hours') }} hours notice to cancel. Payment is made at the salon.
                        <a href="{{ route('policies') }}" target="_blank" rel="noopener noreferrer">Read the full policy (opens in a new tab)</a>.</p>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input @error('agree') is-invalid @enderror" id="agree" name="agree" value="1" required
                               @error('agree') aria-invalid="true" aria-describedby="agree-error" @enderror>
                        <label class="form-check-label" for="agree">I agree to the booking and privacy policies</label>
                        <x-site.field-error name="agree" />
                    </div>
                    <x-site.field-error name="website" class="d-block mt-2" />
                </fieldset>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button type="button" class="btn btn-outline-primary js-back" hidden>Back</button>
                    <button type="button" class="btn btn-primary ms-auto js-next" hidden>Next</button>
                    <button type="submit" class="btn btn-primary ms-auto js-submit">Confirm booking</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/booking.js') }}" defer></script>
@endsection
