@extends('layouts.app')

@section('title', 'Manage My Booking')
@section('meta_description', 'View or cancel your '.config('salon.name').' booking with your reference and phone number.')
@section('noindex', 'yes')

@section('content')
    <x-site.page-header title="Manage My Booking" text="View or cancel your booking." />

    <div class="container section narrow">
        <div class="card">
            <div class="card-body p-4">
                {{-- DESIGN ONLY. Lookup is added in C5. method="post" keeps the phone number out of the URL. --}}
                <form action="#" method="post" class="js-coming-soon">
                    @csrf
                    <div class="mb-3">
                        <label for="reference" class="form-label">Booking reference</label>
                        <input type="text" class="form-control" id="reference" name="reference" maxlength="20" autocomplete="off" required>
                        <div class="form-text">You received it when you booked, for example DIS-7K4Q2M.</div>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone number used for the booking</label>
                        <input type="tel" class="form-control" id="phone" name="phone" autocomplete="tel" maxlength="20" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Find my booking</button>
                    <x-site.alert type="warning" class="mt-3 mb-0 js-coming-soon-message" role="status" hidden>
                        Online booking lookup is not switched on yet. Please phone us.
                    </x-site.alert>
                </form>
            </div>
        </div>
    </div>
@endsection
