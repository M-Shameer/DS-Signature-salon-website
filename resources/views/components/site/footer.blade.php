{{-- Salon details come from config/salon.php (C3: admin settings). An empty value is not shown. --}}
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-12 col-md-6 col-xl-3">
                <img src="{{ asset('images/site/logo-full-dark.webp') }}"
                     alt="{{ config('salon.name') }} – {{ config('salon.tagline') }}"
                     class="footer-logo" width="220" height="180" loading="lazy">
                @if (config('salon.facebook_url') || config('salon.instagram_url'))
                    <ul class="list-inline social-links mb-0">
                        @if (config('salon.facebook_url'))
                            <li class="list-inline-item">
                                <a href="{{ config('salon.facebook_url') }}" target="_blank" rel="noopener noreferrer"
                                   aria-label="{{ config('salon.name') }} on Facebook (opens in a new tab)">
                                    <i class="bi bi-facebook" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endif
                        @if (config('salon.instagram_url'))
                            <li class="list-inline-item">
                                <a href="{{ config('salon.instagram_url') }}" target="_blank" rel="noopener noreferrer"
                                   aria-label="{{ config('salon.name') }} on Instagram (opens in a new tab)">
                                    <i class="bi bi-instagram" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endif
                    </ul>
                @endif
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
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <h2 class="footer-title">Quick Links</h2>
                <ul class="list-unstyled footer-list">
                    <li><a href="{{ route('booking.create') }}">Book an Appointment</a></li>
                    <li><a href="{{ route('booking.manage') }}">Manage My Booking</a></li>
                    <li><a href="{{ route('faq') }}">FAQ</a></li>
                    <li><a href="{{ route('policies') }}">Booking &amp; Privacy Policies</a></li>
                </ul>
            </div>
        </div>

        <p class="footer-bottom">&copy; {{ date('Y') }} {{ config('salon.name') }}. All prices in NZD, GST incl.</p>
    </div>
</footer>
