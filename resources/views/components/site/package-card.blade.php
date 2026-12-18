{{-- One package: included services, old price, package price and "You save $X".
     $package is a Package model with its services loaded; original_price and savings are model accessors. --}}
@props(['package'])

<article class="card package-card card-hover h-100">
    <div class="card-body d-flex flex-column">
        @if ($package->savings > 0)
            <p class="package-ribbon">Save ${{ number_format($package->savings, 2) }}</p>
        @endif

        <h2 class="h4 card-title">{{ $package->name }}</h2>
        <p class="card-text text-secondary">{{ $package->description }}</p>

        <p class="package-includes">Includes</p>
        <ul class="check-list list-unstyled">
            @foreach ($package->services as $includedService)
                <li>
                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                    {{ $includedService->name }}
                </li>
            @endforeach
        </ul>

        <div class="mt-auto package-price-box">
            @if ($package->savings > 0)
                <p class="mb-1 text-secondary">
                    <span class="visually-hidden">Normal price:</span>
                    <del>${{ number_format($package->original_price, 2) }}</del>
                </p>
            @endif
            <p class="service-price service-price-lg mb-2">
                ${{ number_format($package->price, 2) }}
                <span class="price-note">GST incl.</span>
            </p>
            @if ($package->savings > 0)
                <p class="offer-badge d-inline-block">You save ${{ number_format($package->savings, 2) }}</p>
            @endif
            <a href="{{ route('booking.create', ['package' => $package->slug]) }}" class="btn btn-primary btn-arrow w-100">
                Book this package<span class="visually-hidden">: {{ $package->name }}</span>
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</article>
