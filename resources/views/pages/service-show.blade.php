@extends('layouts.app')

@section('title', $service->name)
@section('meta_description', $service->summary)

@section('content')
    <x-site.page-header :title="$service->name" :text="$category->name"
        :crumbs="[['label' => 'Services', 'url' => route('services.index')]]" />

    <div class="container section">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-8">
                <h2 class="h3">About this service</h2>
                <p>{{ $service->description }}</p>

                <h2 class="h3 mt-5">Stylists who do this</h2>
                <ul class="list-group">
                    @foreach ($stylists as $stylist)
                        <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <span>
                                <strong>{{ $stylist->name }}</strong>
                                <span class="text-secondary small d-block">{{ $stylist->role }}</span>
                            </span>
                            <a href="{{ route('booking.create', ['service' => $service->slug, 'staff' => $stylist->slug]) }}" class="btn btn-sm btn-outline-primary">
                                Book with {{ $stylist->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <p class="service-duration mb-1">
                            <i class="bi bi-clock" aria-hidden="true"></i>
                            {{ $service->formatted_duration }}
                        </p>
                        <p class="service-price">
                            ${{ number_format($service->price, 2) }}
                            <span class="small text-secondary fw-normal">GST incl.</span>
                        </p>
                        <a href="{{ route('booking.create', ['service' => $service->slug]) }}" class="btn btn-primary btn-lg w-100">Book this</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (count($related) > 0)
        <section class="section section-white">
            <div class="container">
                <x-site.section-title title="Other services in this category" />
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                    @foreach ($related as $item)
                        <div class="col">
                            <x-site.service-card :service="$item" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
