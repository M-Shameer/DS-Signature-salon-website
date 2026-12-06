{{-- One service: name, short summary, duration, NZD price and a "Book this" button.
     $service has: name, slug, summary, formatted_duration, price, is_featured ("Popular" badge). --}}
@props(['service'])

<article class="card service-card card-hover h-100">
    <div class="card-body d-flex flex-column">
        @if ($service->is_featured)
            <p class="badge-popular"><i class="bi bi-star-fill" aria-hidden="true"></i> Popular</p>
        @endif

        <h3 class="h5 card-title">
            <a href="{{ route('services.show', $service->slug) }}" class="card-title-link">{{ $service->name }}</a>
        </h3>
        <p class="card-text text-secondary small">{{ $service->summary }}</p>

        <div class="mt-auto">
            {{-- Duration on the left, price highlighted on the right --}}
            <div class="price-row">
                <p class="service-duration small mb-0">
                    <i class="bi bi-clock" aria-hidden="true"></i>
                    {{ $service->formatted_duration }}
                </p>
                <p class="service-price mb-0">
                    ${{ number_format($service->price, 2) }}
                    <span class="price-note">GST incl.</span>
                </p>
            </div>
            <a href="{{ route('booking.create', ['service' => $service->slug]) }}" class="btn btn-outline-primary w-100">
                Book this<span class="visually-hidden">: {{ $service->name }}</span>
            </a>
        </div>
    </div>
</article>
