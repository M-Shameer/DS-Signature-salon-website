@extends('layouts.app')

@section('title', 'Hair & Beauty Salon in New Zealand')
@section('meta_description', config('salon.name').' in New Zealand. '.config('salon.tagline').'. Book your appointment online.')

{{-- The hero's "Feel Beautiful" uses the script font, so start loading it at once --}}
@section('preload')
    <link rel="preload" href="{{ asset('fonts/great-vibes.woff2') }}" as="font" type="font/woff2" crossorigin>
@endsection

@section('content')

    {{-- 1. Hero --}}
    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <p class="eyebrow">Premium Hair &amp; Beauty Salon · Manurewa, Auckland</p>
                    {{-- Hero title and text from Admin → Settings, otherwise the built-in wording --}}
                    @if ($heroTitle)
                        <h1 class="hero-title">{{ $heroTitle }}</h1>
                    @else
                        <h1 class="hero-title">
                            Look Good,
                            <span class="hero-script">Feel Beautiful</span>
                        </h1>
                    @endif
                    @if ($heroText)
                        {{-- e() escapes the text first, then nl2br only adds <br> tags, so this is safe --}}
                        <p class="hero-text">{!! nl2br(e($heroText)) !!}</p>
                    @else
                        <p class="hero-text">
                            Expert care, premium products and a calm, welcoming space.
                            Book your next appointment online in under a minute.
                        </p>
                    @endif
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('booking.create') }}" class="btn btn-primary btn-lg btn-arrow">
                            Book Appointment
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('services.index') }}" class="btn btn-outline-primary btn-lg btn-arrow">
                            Our Services
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>

                    {{-- Trust line: five stars are decoration, the hidden text says it for screen readers --}}
                    <p class="trust-line">
                        <span class="stars mb-0" aria-hidden="true">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star-fill"></i>
                            @endfor
                        </span>
                        <span>Loved by our clients<span class="visually-hidden">, rated 5 out of 5</span></span>
                    </p>
                </div>

                <div class="col-lg-6">
                    {{-- Arch-shaped photo with a thin rose-gold frame behind it.
                         Admin hero image, else photos/hero.jpg, otherwise the gradient with the badge --}}
                    <div class="hero-frame">
                        <x-site.photo :photo="$heroImage" :alt="'Inside '.config('salon.name')" :lazy="false" class="hero-image">
                            <img src="{{ $badgeUrl }}" alt="" width="192" height="192">
                        </x-site.photo>
                        <i class="bi bi-stars hero-sparkle" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Services strip (categories) --}}
    <section class="section" aria-labelledby="categories-title">
        <div class="container">
            <h2 id="categories-title" class="visually-hidden">Our service categories</h2>
            <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 justify-content-center">
                @foreach ($categories as $category)
                    <div class="col">
                        <a href="{{ route('services.index') }}#{{ $category->slug }}" class="card category-card card-hover h-100">
                            <span class="category-icon" aria-hidden="true">
                                <i class="bi bi-{{ $category->icon }}"></i>
                            </span>
                            <span class="category-name">{{ $category->name }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Featured services --}}
    <section class="section pt-0">
        <div class="container">
            <x-site.divider class="mb-5" />

            <x-site.section-title eyebrow="Most popular" title="Featured Services"
                text="Our clients' favourite treatments. All prices in NZD, GST included." />

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                @foreach ($featuredServices as $service)
                    <div class="col">
                        <x-site.service-card :service="$service" />
                    </div>
                @endforeach
            </div>

            <p class="text-center mt-4 mb-0">
                <a href="{{ route('services.index') }}" class="btn btn-primary btn-arrow">
                    View all services <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </p>
        </div>
    </section>

    {{-- 4. Current offers --}}
    <section class="section section-white">
        <div class="container">
            <x-site.section-title eyebrow="Special offers" title="Current Offers"
                text="Use the promo code when you book online." />

            <div class="row row-cols-1 row-cols-md-2 g-4">
                @foreach ($offers as $offer)
                    <div class="col">
                        <x-site.offer-card :offer="$offer" />
                    </div>
                @endforeach
            </div>

            <p class="text-center mt-4 mb-0">
                <a href="{{ route('offers.index') }}">See all offers</a>
            </p>
        </div>
    </section>

    {{-- 5. About preview --}}
    <section class="section">
        <div class="container">
            <x-site.divider class="mb-5" />

            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <x-site.photo :photo="$aboutImage" :alt="'Inside '.config('salon.name')" class="about-image" icon="stars" />
                </div>

                <div class="col-lg-6">
                    <x-site.section-title eyebrow="About us" title="Your Signature Look Starts Here" align="left"
                        text="At DIS Signature we take time to listen, then create a look that suits you and your lifestyle." />

                    <ul class="feature-list list-unstyled">
                        <li>
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            Professional stylists
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            Premium products
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            Relaxing environment
                        </li>
                    </ul>

                    <a href="{{ route('about') }}" class="btn btn-outline-primary btn-arrow">
                        More about us <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Team preview --}}
    <section class="section section-white">
        <div class="container">
            <x-site.section-title eyebrow="Our team" title="Meet Our Team"
                text="Friendly, experienced and always learning the latest techniques." />

            <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                @foreach ($team as $staff)
                    <div class="col">
                        <x-site.staff-card :staff="$staff" />
                    </div>
                @endforeach
            </div>

            <p class="text-center mt-4 mb-0">
                <a href="{{ route('team.index') }}">More about our team</a>
            </p>
        </div>
    </section>

    {{-- 7. Testimonials: the one dark luxury section (rose-gold and pink accents on black) --}}
    <section class="section section-dark">
        <div class="container">
            <x-site.section-title eyebrow="Testimonials" title="What Our Clients Say" />

            <div class="row row-cols-1 row-cols-md-3 g-4">
                @foreach ($testimonials as $review)
                    <div class="col">
                        <x-site.testimonial-card :review="$review" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. Call to action (soft blush band, so it does not sit dark-on-dark next to the testimonials) --}}
    <section class="section">
        <div class="container">
            <div class="cta-band cta-band-light text-center">
                <h2>Ready for your new look?</h2>
                <p>Choose your service and a time that suits you.</p>
                <a href="{{ route('booking.create') }}" class="btn btn-primary btn-lg btn-arrow">
                    Book Appointment
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>

@endsection
