@extends('layouts.app')

@section('title', 'Services & Prices')
@section('meta_description', 'See all hair and beauty services at DIS Signature Hair & Beauty Salon with prices in NZD (GST incl.).')

@section('content')
    <x-site.page-header title="Our Services" text="All prices are in New Zealand dollars and include GST." />

    <div class="container section">
        {{-- Without JavaScript these links jump to the category. With app.js they filter the list. --}}
        <nav class="filter-bar" aria-label="Service categories">
            <a href="#all" class="filter-btn js-filter active" data-filter="all" aria-current="true">All</a>
            @foreach ($categories as $category)
                <a href="#{{ $category->slug }}" class="filter-btn js-filter" data-filter="{{ $category->slug }}">{{ $category->name }}</a>
            @endforeach
        </nav>

        @foreach ($categories as $category)
            <section class="category-section" id="{{ $category->slug }}" data-category="{{ $category->slug }}">
                <h2 class="category-heading">
                    <i class="bi bi-{{ $category->icon }}" aria-hidden="true"></i>
                    {{ $category->name }}
                </h2>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                    @foreach ($category->services as $service)
                        <div class="col">
                            <x-site.service-card :service="$service" />
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
@endsection
