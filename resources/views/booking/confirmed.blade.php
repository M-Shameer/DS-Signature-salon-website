@extends('layouts.app')

@section('title', 'Booking Received')
@section('meta_description', 'Your '.config('salon.name').' booking summary.')

@section('noindex', 'yes')

@section('content')
    <x-site.page-header title="Booking Received" text="Thank you. Please keep your reference number." />

    <div class="container section narrow">
        @if (session('success'))
            <x-site.alert type="success" role="status">{{ session('success') }}</x-site.alert>
        @endif

        {{-- $booking is prepared in BookingController::forDisplay() --}}
        <div class="card">
            <div class="card-body p-4">
                <p class="mb-1 text-secondary">Reference</p>
                <p class="booking-reference">{{ $booking->reference }}</p>
                <dl class="row mb-0">
                    <dt class="col-sm-4">Service</dt><dd class="col-sm-8">{{ $booking->item_name }}</dd>
                    <dt class="col-sm-4">Stylist</dt><dd class="col-sm-8">{{ $booking->staff_name }}</dd>
                    <dt class="col-sm-4">Date</dt><dd class="col-sm-8">{{ $booking->date }}</dd>
                    <dt class="col-sm-4">Time</dt><dd class="col-sm-8">{{ $booking->time }}</dd>
                    @if ($booking->discount_amount > 0)
                        <dt class="col-sm-4">Price</dt><dd class="col-sm-8">${{ number_format($booking->original_price, 2) }}</dd>
                        <dt class="col-sm-4">Discount</dt><dd class="col-sm-8">−${{ number_format($booking->discount_amount, 2) }}</dd>
                    @endif
                    <dt class="col-sm-4">Total (GST incl.)</dt><dd class="col-sm-8 fw-semibold">${{ number_format($booking->final_price, 2) }}</dd>
                    <dt class="col-sm-4">Status</dt><dd class="col-sm-8">{{ $booking->status }}</dd>
                </dl>
            </div>
        </div>

        <p class="mt-3 small text-secondary">You pay at the salon. To cancel, use "Manage my booking" with this reference and your phone number.</p>

        <p class="mt-4 text-center">
            <a href="{{ route('booking.manage') }}" class="btn btn-outline-primary">Manage my booking</a>
            <a href="{{ route('home') }}" class="btn btn-primary">Back to home</a>
        </p>
    </div>
@endsection
