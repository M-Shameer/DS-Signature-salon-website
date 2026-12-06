@extends('layouts.app')

@section('title', 'Our Team')
@section('meta_description', 'Meet the team at '.config('salon.name').' and book your appointment.')

@section('content')
    <x-site.page-header title="Our Team" text="Meet who will look after you." />

    <div class="container section">
        <h2 class="visually-hidden">Our stylists</h2>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 justify-content-center">
            @foreach ($team as $staff)
                <div class="col">
                    <x-site.staff-card :staff="$staff" :show-bio="true" />
                </div>
            @endforeach
        </div>
    </div>
@endsection
