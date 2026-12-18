@extends('layouts.app')

@section('title', 'Booking & Privacy Policies')
@section('meta_description', config('salon.name').' booking, cancellation and privacy policies.')

@section('content')
    <x-site.page-header title="Booking &amp; Privacy Policies" />

    <div class="container section narrow">
        {{-- Each policy comes from Admin → Settings. An empty setting shows the built-in DRAFT wording,
             which the salon owner must confirm before the site goes live.
             Saved text: e() escapes it first, then nl2br only adds <br> tags, so it is safe. --}}
        @if ($showDraftNote)
            <x-site.alert type="info">Draft wording, to be confirmed by the salon.</x-site.alert>
        @endif

        <h2 id="booking" class="h3">Booking policy</h2>
        @if ($bookingPolicy)
            <p>{!! nl2br(e($bookingPolicy)) !!}</p>
        @else
            <ul>
                <li>You can book online. Your booking is confirmed when we tell you it is confirmed.</li>
                <li>If you are running late, please phone us. We may need to shorten or move your appointment.</li>
                <li>Payment is made at the salon. Prices are in New Zealand dollars and include GST.</li>
            </ul>
        @endif

        <h2 id="cancellation" class="h3 mt-5">Cancellation policy</h2>
        @if ($cancellationPolicy)
            <p>{!! nl2br(e($cancellationPolicy)) !!}</p>
        @else
            <ul>
                <li>To cancel or change a booking, please give at least 24 hours notice. You can cancel online with your booking reference and phone number.</li>
            </ul>
        @endif

        <h2 id="privacy" class="h3 mt-5">Privacy policy</h2>
        @if ($privacyPolicy)
            <p>{!! nl2br(e($privacyPolicy)) !!}</p>
        @else
            <p>We handle personal information in line with the New Zealand Privacy Act 2020.</p>

            <h3 class="h5">What we collect</h3>
            <p>Your name, phone number, email address, booking details and any notes or messages you send us. Our website also records basic technical information such as your IP address, and uses a cookie needed to keep the forms secure.</p>

            <h3 class="h5">Why we collect it</h3>
            <p>To make and manage your bookings, to answer your messages, and to protect the website from misuse.</p>

            <h3 class="h5">Who can see it</h3>
            <p>Salon staff who need it to look after you. We do not sell your information. We only share it when the law requires it, or with service providers who help us run the website.</p>

            <h3 class="h5">Keeping it safe</h3>
            <p>We take reasonable steps to protect your information from loss, misuse and unauthorised access, and keep it only as long as we need it.</p>

            <h3 class="h5">Your rights</h3>
            <p>You can ask to see the information we hold about you and ask us to correct it. <a href="{{ route('contact') }}">Contact us</a> to do this. If you are not happy with our answer, you can complain to the
                <a href="https://www.privacy.org.nz" target="_blank" rel="noopener noreferrer">Office of the Privacy Commissioner</a>.</p>
        @endif
    </div>
@endsection
