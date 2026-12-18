@extends('layouts.app')

@section('title', 'About Us')
@section('meta_description', 'Learn about '.config('salon.name').' and what our clients say about us.')

@section('content')
    <x-site.page-header title="About Us" :text="config('salon.tagline').'.'" />

    <section class="section">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <x-site.photo :photo="$aboutImage" :alt="'Inside '.config('salon.name')" class="about-image" icon="stars" />
                </div>
                <div class="col-lg-6">
                    <x-site.section-title eyebrow="Our story" title="A salon where you feel at home" align="left" />
                    {{-- About text from Admin → Settings (escaped by e(), then nl2br adds line breaks), otherwise the built-in story --}}
                    @if ($aboutText)
                        <p>{!! nl2br(e($aboutText)) !!}</p>
                    @else
                        <p>DIS Signature began with a simple idea: great hair and beauty care should feel personal. We take time to listen, give honest advice and create a look that suits you and your lifestyle.</p>
                        <p>Whether you need a quick trim or a full pamper day, you will be welcomed warmly and leave feeling your best.</p>
                    @endif
                    <ul class="feature-list list-unstyled">
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Professional stylists</li>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Premium products</li>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Relaxing environment</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- The official neon logo, shown big on a dark band (the neon colours are made for a dark background,
         so this section stays dark in light mode and in dark mode) --}}
    <section class="section section-dark">
        <div class="container text-center">
            <x-site.section-title eyebrow="Our salon sign" title="Look for the neon at our door"
                                  text="Our signature neon logo greets every client who walks in." />
            <img src="{{ $logoUrl }}"
                 alt="{{ config('salon.name') }} neon logo with scissors and flowing golden hair"
                 class="brand-sign" width="800" height="545" loading="lazy">
        </div>
    </section>

    <section class="section section-white">
        <div class="container">
            <x-site.section-title eyebrow="What matters to us" title="Our Values" />
            <div class="row row-cols-1 row-cols-md-3 g-4 text-center">
                <div class="col">
                    <div class="card h-100"><div class="card-body">
                        <h3 class="h5">Care</h3>
                        <p class="mb-0">Every visit starts with listening to what you want.</p>
                    </div></div>
                </div>
                <div class="col">
                    <div class="card h-100"><div class="card-body">
                        <h3 class="h5">Quality</h3>
                        <p class="mb-0">We use products we trust and keep learning new techniques.</p>
                    </div></div>
                </div>
                <div class="col">
                    <div class="card h-100"><div class="card-body">
                        <h3 class="h5">Honesty</h3>
                        <p class="mb-0">Clear prices and real advice, with no pressure.</p>
                    </div></div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <x-site.section-title eyebrow="Testimonials" title="What Our Clients Say" />
            <div class="row row-cols-1 row-cols-md-3 g-4">
                @foreach ($testimonials as $review)
                    <div class="col">
                        <x-site.testimonial-card :review="$review" />
                    </div>
                @endforeach
            </div>
            <p class="text-center mt-5 mb-0">
                <a href="{{ route('booking.create') }}" class="btn btn-primary btn-lg">Book Appointment</a>
            </p>
        </div>
    </section>
@endsection
