@extends('layouts.app')

@section('title', 'Manage My Booking')
@section('meta_description', 'View or cancel your '.config('salon.name').' booking with your reference and phone number.')
@section('noindex', 'yes')

@section('content')
    <x-site.page-header title="Manage My Booking" text="View or cancel your booking." />

    <div class="container section narrow">
        @if (session('success'))
            <x-site.alert type="success" role="status">{{ session('success') }}</x-site.alert>
        @endif

        @isset($booking)
            {{-- Found: $booking, $canCancel and $cancelNote are prepared in BookingController@lookup --}}
            <div class="card">
                <div class="card-body p-4">
                    <p class="mb-1 text-secondary">Reference</p>
                    <p class="booking-reference">{{ $booking->reference }}</p>
                    <dl class="row">
                        <dt class="col-sm-4">Service</dt><dd class="col-sm-8">{{ $booking->item_name }}</dd>
                        <dt class="col-sm-4">Stylist</dt><dd class="col-sm-8">{{ $booking->staff_name }}</dd>
                        <dt class="col-sm-4">Date</dt><dd class="col-sm-8">{{ $booking->date }}</dd>
                        <dt class="col-sm-4">Time</dt><dd class="col-sm-8">{{ $booking->time }}</dd>
                        <dt class="col-sm-4">Total (GST incl.)</dt><dd class="col-sm-8">${{ number_format($booking->final_price, 2) }}</dd>
                        <dt class="col-sm-4">Status</dt><dd class="col-sm-8 fw-semibold">{{ $booking->status }}</dd>
                    </dl>

                    @if ($canCancel)
                        {{-- POST + CSRF: a link (GET) must never change data. The server checks phone and time again. --}}
                        <form action="{{ route('booking.cancel') }}" method="post" class="js-confirm"
                              data-confirm="Cancel booking {{ $booking->reference }}? This cannot be undone.">
                            @csrf
                            <input type="hidden" name="reference" value="{{ $lookup['reference'] }}">
                            <input type="hidden" name="phone" value="{{ $lookup['phone'] }}">
                            <button type="submit" class="btn btn-outline-danger">Cancel this booking</button>
                        </form>
                    @else
                        <x-site.alert type="info" class="mb-0">{{ $cancelNote }}</x-site.alert>
                    @endif
                </div>
            </div>

            <p class="mt-4 text-center">
                <a href="{{ route('booking.manage') }}" class="btn btn-outline-primary">Look up another booking</a>
            </p>
        @else
            <div class="card">
                <div class="card-body p-4">
                    {{-- One message for every miss, so nobody can find out which references exist --}}
                    @error('reference')
                        <x-site.alert type="danger" role="alert">{{ $message }}</x-site.alert>
                    @enderror

                    {{-- method="post" keeps the phone number out of the URL --}}
                    <form action="{{ route('booking.lookup') }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label for="reference" class="form-label">Booking reference</label>
                            <input type="text" class="form-control @error('reference') is-invalid @enderror" id="reference" name="reference"
                                   value="{{ old('reference') }}" maxlength="20" autocomplete="off" required aria-describedby="reference-help">
                            <div id="reference-help" class="form-text">You received it when you booked, for example DS-7K4Q2M8P3XWZ.</div>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone number used for the booking</label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone"
                                   autocomplete="tel" maxlength="20" required
                                   @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
                            <x-site.field-error name="phone" />
                        </div>
                        <button type="submit" class="btn btn-primary">Find my booking</button>
                    </form>
                </div>
            </div>
        @endisset
    </div>
@endsection
