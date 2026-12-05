@extends('layouts.app')

@section('title', 'Booking Received')
@section('meta_description', 'Your DIS Signature Hair & Beauty Salon booking summary.')

@section('head')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
    <x-site.page-header title="Booking Received" text="Thank you. Please keep your reference number." />

    <div class="container section narrow">
        {{-- SAMPLE booking until C4 --}}
        <x-site.alert type="info">This is a sample page. No real booking was made.</x-site.alert>

        <div class="card">
            <div class="card-body p-4">
                <p class="mb-1 text-secondary">Reference</p>
                <p class="booking-reference">{{ $booking->reference }}</p>
                <dl class="row mb-0">
                    <dt class="col-sm-4">Service</dt><dd class="col-sm-8">{{ $booking->item_name }}</dd>
                    <dt class="col-sm-4">Stylist</dt><dd class="col-sm-8">{{ $booking->staff_name }}</dd>
                    <dt class="col-sm-4">Date</dt><dd class="col-sm-8">{{ $booking->date }}</dd>
                    <dt class="col-sm-4">Time</dt><dd class="col-sm-8">{{ $booking->time }}</dd>
                    <dt class="col-sm-4">Price (GST incl.)</dt><dd class="col-sm-8">${{ number_format($booking->price, 2) }}</dd>
                    <dt class="col-sm-4">Status</dt><dd class="col-sm-8">{{ $booking->status }}</dd>
                </dl>
            </div>
        </div>

        <p class="mt-4 text-center">
            <a href="{{ route('booking.manage') }}" class="btn btn-outline-primary">Manage my booking</a>
            <a href="{{ route('home') }}" class="btn btn-primary">Back to home</a>
        </p>
    </div>
@endsection
