@extends('layouts.app')

@section('title', 'Packages')
@section('meta_description', 'Save with DIS Signature Hair & Beauty Salon packages that combine our most popular services.')

@section('content')
    <x-site.page-header title="Packages" text="Combine services and save. Prices in NZD, GST included." />

    <div class="container section">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach ($packages as $package)
                <div class="col">
                    <x-site.package-card :package="$package" />
                </div>
            @endforeach
        </div>
    </div>
@endsection
