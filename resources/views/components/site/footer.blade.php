{{-- Salon details come from config/salon.php (C3: admin settings). An empty value is not shown.
     $directionsUrl comes from app/View/Components/Site/Footer.php (already checked). --}}
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-12 col-md-6 col-xl-3">
                {{-- Official neon logo (transparent background, real file size 800×545) --}}
                <img src="{{ $logoUrl }}"
                     alt="{{ config('salon.name') }} logo"
                     class="footer-logo" width="220" height="150" loading="lazy">
                @if (config('salon.slogan'))
                    <p>{{ config('salon.slogan') }}</p>
                @endif
                <x-site.social-links />
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <h2 class="footer-title">Contact</h2>
                <ul class="list-unstyled footer-list">
                    @if (config('salon.address'))
                        <li>
                            <i class="bi bi-geo-alt" aria-hidden="true"></i>
                            {{ config('salon.address') }}
                        </li>
                    @endif
                    @if ($directionsUrl)
                        <li>
                            <i class="bi bi-signpost-split" aria-hidden="true"></i>
                            <a href="{{ $directionsUrl }}" target="_blank" rel="noopener noreferrer">Get directions<span class="visually-hidden"> (opens in a new tab)</span></a>
                        </li>
                    @endif
                    @if (config('salon.phone'))
                        <li>
                            <i class="bi bi-telephone" aria-hidden="true"></i>
                            <a href="tel:{{ config('salon.phone_link') }}">{{ config('salon.phone') }}</a>
                        </li>
                    @endif
                    @if (config('salon.email'))
                        <li>
                            <i class="bi bi-envelope" aria-hidden="true"></i>
                            <a href="mailto:{{ config('salon.email') }}">{{ config('salon.email') }}</a>
                        </li>
                    @endif
                </ul>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <h2 class="footer-title">Opening Hours</h2>
                <ul class="list-unstyled footer-list">
                    @foreach (config('salon.opening_hours') as $row)
                        <li><span class="hours-day">{{ $row['short_label'] }}</span> {{ $row['hours'] }}</li>
                    @endforeach
                </ul>
                @if (config('salon.walk_ins_note'))
                    <p>{{ config('salon.walk_ins_note') }}</p>
                @endif
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <h2 class="footer-title">Quick Links</h2>
                <ul class="list-unstyled footer-list">
                    <li><a href="{{ route('booking.create') }}">Book an Appointment</a></li>
                    <li><a href="{{ route('booking.manage') }}">Manage My Booking</a></li>
                    <li><a href="{{ route('review.create') }}">Leave a Review</a></li>
                    <li><a href="{{ route('faq') }}">FAQ</a></li>
                    <li><a href="{{ route('policies') }}">Booking &amp; Privacy Policies</a></li>
                </ul>
            </div>
        </div>

        <p class="footer-bottom">&copy; {{ date('Y') }} {{ config('salon.name') }}. All prices in NZD, GST incl. <a href="{{ route('login.redirect') }}" class="footer-staff-link">Staff Login</a></p>
    </div>
</footer>
