{{-- Phones only (d-md-none): a bar fixed at the bottom with Call, WhatsApp and "Book Now".
     The spacer has the same height as the bar, so the end of the footer can still be scrolled into view.
     $phone, $phoneLink and $whatsappUrl come from App\View\Components\Site\MobileBookBar. --}}
<div class="mobile-book-bar-spacer d-md-none" aria-hidden="true"></div>

<nav class="mobile-book-bar d-md-none" aria-label="Quick contact and booking">
    @if ($phoneLink)
        <a href="tel:{{ $phoneLink }}" class="mobile-bar-icon" aria-label="Call us on {{ $phone }}">
            <i class="bi bi-telephone-fill" aria-hidden="true"></i>
        </a>
    @endif
    @if ($whatsappUrl)
        <a href="{{ $whatsappUrl }}" class="mobile-bar-icon" target="_blank" rel="noopener noreferrer"
           aria-label="Chat with us on WhatsApp (opens in a new tab)">
            <i class="bi bi-whatsapp" aria-hidden="true"></i>
        </a>
    @endif
    <a href="{{ route('booking.create') }}" class="btn btn-primary mobile-bar-book">
        <i class="bi bi-calendar-heart" aria-hidden="true"></i>
        Book Now
    </a>
</nav>
