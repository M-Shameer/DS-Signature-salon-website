@extends('layouts.app')

@section('title', 'Our Team')
@section('meta_description', 'Meet the stylists at DIS Signature Hair & Beauty Salon and book with your favourite.')

@section('content')
    <x-site.page-header title="Our Team" text="Meet the people who will look after you." />

    <div class="container section">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach ($team as $staff)
                <div class="col">
                    <x-site.staff-card :staff="$staff" :show-bio="true" />
                </div>
            @endforeach
        </div>
    </div>
@endsection
