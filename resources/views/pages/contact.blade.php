@extends('layouts.app')

@section('title', 'Contact Us')
@section('meta_description', 'Contact '.config('salon.name').': address, phone, email and opening hours.')

@section('content')
    <x-site.page-header title="Contact Us" text="We would love to hear from you." />

    <div class="container section">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-5">
                {{-- Details come from config/salon.php (C3: admin settings). An empty value is not shown. --}}
                <h2 class="h3">Visit or call</h2>
                <ul class="list-unstyled check-list">
                    @if (config('salon.address'))
                        <li><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ config('salon.address') }}</li>
                    @endif
                    @if (config('salon.phone'))
                        <li><i class="bi bi-telephone" aria-hidden="true"></i> <a href="tel:{{ config('salon.phone_link') }}">{{ config('salon.phone') }}</a></li>
                    @endif
                    @if (config('salon.email'))
                        <li><i class="bi bi-envelope" aria-hidden="true"></i> <a href="mailto:{{ config('salon.email') }}">{{ config('salon.email') }}</a></li>
                    @endif
                </ul>

                <div class="d-flex flex-wrap gap-2">
                    {{-- The controller sends the URL only if it is a wa.me link --}}
                    @if ($whatsappUrl)
                        <a href="{{ $whatsappUrl }}" class="btn btn-primary" target="_blank" rel="noopener noreferrer"
                           aria-label="Chat with us on WhatsApp (opens in a new tab)">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i> Chat on WhatsApp
                        </a>
                    @endif
                    {{-- The controller sends the URL only if it is a Google Maps link --}}
                    @if ($directionsUrl)
                        <a href="{{ $directionsUrl }}" class="btn btn-outline-primary" target="_blank" rel="noopener noreferrer"
                           aria-label="Get directions in Google Maps (opens in a new tab)">
                            <i class="bi bi-signpost-split" aria-hidden="true"></i> Get directions
                        </a>
                    @endif
                </div>

                <x-site.social-links class="mt-3" />

                <h2 class="h4 mt-4">Opening hours</h2>
                <table class="table">
                    <caption class="visually-hidden">Opening hours</caption>
                    <tbody>
                        @foreach (config('salon.opening_hours') as $row)
                            <tr>
                                <th scope="row">{{ $row['label'] }}</th>
                                <td>{{ $row['hours'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- The controller sends the URL only if it is a Google Maps link --}}
                @if ($mapUrl)
                    <iframe src="{{ $mapUrl }}" class="map-frame" title="Map showing where to find us"
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                @endif
            </div>

            <div class="col-lg-7">
                <div class="card">
                    <div class="card-body p-4">
                        <h2 class="h3">Send us a message</h2>
                        <x-site.alert type="info">Online messages are coming soon. For now, please phone or email us.</x-site.alert>

                        {{-- DESIGN ONLY. The route and validation are added in C6.
                             method="post" so personal details can never end up in the URL. --}}
                        <form action="#" method="post" class="js-coming-soon">
                            @csrf
                            {{-- Honeypot: real people never see or fill this field (checked on the server in C6) --}}
                            <div class="hp-field" aria-hidden="true">
                                <label for="website">Leave this field empty</label>
                                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" autocomplete="name" maxlength="100" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" autocomplete="email" maxlength="150" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone (optional)</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" autocomplete="tel" maxlength="20">
                                </div>
                                <div class="col-md-6">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input type="text" class="form-control" id="subject" name="subject" maxlength="150" required>
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control" id="message" name="message" rows="5" maxlength="2000" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">Send message</button>
                                </div>
                            </div>
                            <x-site.alert type="warning" class="mt-3 mb-0 js-coming-soon-message" role="status" hidden>
                                Your message was not sent: online messages are not switched on yet. Please phone or email us.
                            </x-site.alert>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
