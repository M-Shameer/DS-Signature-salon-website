{{-- One offer: discount badge, title, description, promo code with copy button, valid-until date.
     $offer has: title, description, discount_label, promo_code (can be empty), valid_until (date). --}}
@props(['offer'])

<article class="card offer-card card-hover h-100">
    <div class="card-body d-flex flex-column">
        <p class="offer-badge">{{ $offer->discount_label }}</p>
        <h3 class="h4 card-title">{{ $offer->title }}</h3>
        <p class="card-text text-secondary">{{ $offer->description }}</p>

        <div class="mt-auto">
            @if ($offer->promo_code)
                <div class="promo-box">
                    <span class="small text-secondary">Promo code</span>
                    <code class="promo-code">{{ $offer->promo_code }}</code>
                    {{-- app.js copies data-code to the clipboard --}}
                    <button type="button" class="btn btn-sm btn-outline-primary js-copy-code" data-code="{{ $offer->promo_code }}">
                        <i class="bi bi-copy" aria-hidden="true"></i>
                        <span class="js-copy-label" aria-live="polite">Copy</span>
                        <span class="visually-hidden">code {{ $offer->promo_code }}</span>
                    </button>
                </div>
            @endif

            <p class="small text-secondary mb-0">
                <i class="bi bi-calendar-event" aria-hidden="true"></i>
                Valid until {{ $offer->valid_until->format('d/m/Y') }}
            </p>
        </div>
    </div>
</article>
