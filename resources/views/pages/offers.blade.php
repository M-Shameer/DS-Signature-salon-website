@extends('layouts.app')

@section('title', 'Current Offers')
@section('meta_description', 'Current specials and promo codes at '.config('salon.name').'.')

@section('content')
    <x-site.page-header title="Current Offers" text="Copy a promo code and use it when you book online." />

    <div class="container section">
        @if (count($offers) > 0)
            <h2 class="visually-hidden">Offers you can use now</h2>
            <div class="row row-cols-1 row-cols-md-2 g-4">
                @foreach ($offers as $offer)
                    <div class="col">
                        <x-site.offer-card :offer="$offer" />
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-tags" aria-hidden="true"></i>
                <h2 class="h4">No offers right now</h2>
                <p>Please check back soon, or have a look at our services.</p>
                <a href="{{ route('services.index') }}" class="btn btn-primary">View services</a>
            </div>
        @endif
    </div>

    <section class="section section-white">
        <div class="container">
            <x-site.section-title title="How to use a promo code" />
            <ol class="row row-cols-1 row-cols-md-3 g-4 list-unstyled text-center">
                <li class="col"><span class="step-number" aria-hidden="true">1</span><p>Copy the code from the offer.</p></li>
                <li class="col"><span class="step-number" aria-hidden="true">2</span><p>Book your appointment online.</p></li>
                <li class="col"><span class="step-number" aria-hidden="true">3</span><p>Enter the code in the "Your details" step.</p></li>
            </ol>
            <p class="text-center small text-secondary mb-0">One promo code per booking. Offers are valid until the date shown.</p>
        </div>
    </section>
@endsection
