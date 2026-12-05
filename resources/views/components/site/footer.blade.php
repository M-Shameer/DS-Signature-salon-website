{{-- NOTE: phone, email, address, hours and social links below are SAMPLE data.
     In phase C3 they will come from setting() and the business_hours table. --}}
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-12 col-md-6 col-xl-3">
                <img src="{{ asset('images/site/logo-full-dark.webp') }}"
                     alt="DIS Signature Hair &amp; Beauty Salon – Look Good, Feel Beautiful"
                     class="footer-logo" width="220" height="180" loading="lazy">
                <ul class="list-inline social-links mb-0">
                    <li class="list-inline-item">
                        <a href="https://www.facebook.com" target="_blank" rel="noopener noreferrer" aria-label="DIS Signature on Facebook">
                            <i class="bi bi-facebook" aria-hidden="true"></i>
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer" aria-label="DIS Signature on Instagram">
                            <i class="bi bi-instagram" aria-hidden="true"></i>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <h2 class="footer-title">Contact</h2>
                <ul class="list-unstyled footer-list">
                    <li>
                        <i class="bi bi-geo-alt" aria-hidden="true"></i>
                        Auckland, New Zealand
                    </li>
                    <li>
                        <i class="bi bi-telephone" aria-hidden="true"></i>
                        <a href="tel:+64211234567">021 123 4567</a>
                    </li>
                    <li>
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <a href="mailto:hello@example.com">hello@example.com</a>
                    </li>
                </ul>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <h2 class="footer-title">Opening Hours</h2>
                <ul class="list-unstyled footer-list">
                    <li><span class="hours-day">Mon – Fri</span> 9:00 am – 5:30 pm</li>
                    <li><span class="hours-day">Saturday</span> 9:00 am – 4:00 pm</li>
                    <li><span class="hours-day">Sunday</span> Closed</li>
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

        <p class="footer-bottom">&copy; {{ date('Y') }} DIS Signature Hair &amp; Beauty Salon. All prices in NZD, GST incl.</p>
    </div>
</footer>
