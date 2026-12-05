@extends('layouts.app')

@section('title', 'Hair & Beauty Salon in New Zealand')
@section('meta_description', 'DIS Signature Hair & Beauty Salon in New Zealand. Look Good, Feel Beautiful. Book your appointment online.')

@section('content')

    {{-- 1. Hero --}}
    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <p class="eyebrow">Premium Hair &amp; Beauty Salon</p>
                    <h1 class="hero-title">Look Good, <span class="text-pink">Feel Beautiful</span></h1>
                    <p class="hero-text">
                        Expert stylists, premium products and a calm, welcoming space.
                        Book your next appointment online in under a minute.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('booking.create') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-calendar-heart" aria-hidden="true"></i>
                            Book Appointment
                        </a>
                        <a href="{{ route('services.index') }}" class="btn btn-outline-primary btn-lg">Our Services</a>
                    </div>
                </div>

                <div class="col-lg-6">
                    @if ($heroImage)
                        <img src="{{ $heroImage }}" alt="Inside DIS Signature Hair &amp; Beauty Salon"
                             class="hero-image" width="640" height="720">
                    @else
                        {{-- Placeholder until a hero image is uploaded (C3: setting('hero_image')) --}}
                        <div class="hero-image hero-placeholder" aria-hidden="true">
                            <img src="{{ asset('images/site/logo-badge.png') }}" alt="" width="192" height="192">
                        </div>
                    @endif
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
                <a href="{{ route('services.index') }}" class="btn btn-primary">View all services</a>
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
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="about-image about-placeholder" aria-hidden="true">
                        <i class="bi bi-stars"></i>
                    </div>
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

                    <a href="{{ route('about') }}" class="btn btn-outline-primary">More about us</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Team preview --}}
    <section class="section section-white">
        <div class="container">
            <x-site.section-title eyebrow="Our team" title="Meet Our Stylists"
                text="Friendly, experienced and always learning the latest techniques." />

            <div class="row row-cols-1 row-cols-md-3 g-4">
                @foreach ($team as $staff)
                    <div class="col">
                        <x-site.staff-card :staff="$staff" />
                    </div>
                @endforeach
            </div>

            <p class="text-center mt-4 mb-0">
                <a href="{{ route('team.index') }}">Meet the whole team</a>
            </p>
        </div>
    </section>

    {{-- 7. Testimonials --}}
    <section class="section">
        <div class="container">
            <x-site.section-title eyebrow="Testimonials" title="What Our Clients Say" />

            <div class="row row-cols-1 row-cols-md-3 g-4">
                @foreach ($testimonials as $review)
                    <div class="col">
                        <figure class="card testimonial-card h-100">
                            <div class="card-body">
                                <div class="stars" aria-hidden="true">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $review->rating)
                                            <i class="bi bi-star-fill"></i>
                                        @else
                                            <i class="bi bi-star"></i>
                                        @endif
                                    @endfor
                                </div>
                                <p class="visually-hidden">Rated {{ $review->rating }} out of 5</p>

                                <blockquote class="testimonial-text">
                                    <p>{{ $review->text }}</p>
                                </blockquote>
                                <figcaption class="testimonial-name">{{ $review->customer_name }}</figcaption>
                            </div>
                        </figure>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. Call to action (dark band) --}}
    <section class="section pt-0">
        <div class="container">
            <div class="cta-band text-center">
                <h2>Ready for your new look?</h2>
                <p>Choose your service, pick a stylist and a time that suits you.</p>
                <a href="{{ route('booking.create') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-calendar-heart" aria-hidden="true"></i>
                    Book Appointment
                </a>
            </div>
        </div>
    </section>

@endsection
