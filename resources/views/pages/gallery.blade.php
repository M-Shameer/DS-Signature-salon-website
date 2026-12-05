@extends('layouts.app')

@section('title', 'Gallery')
@section('meta_description', 'Photos of hair and beauty work by the DIS Signature Hair & Beauty Salon team.')

@section('content')
    <x-site.page-header title="Gallery" text="A taste of our work. Select a picture to see it larger." />

    <div class="container section">
        <div class="filter-bar" role="group" aria-label="Gallery categories">
            <button type="button" class="filter-btn js-filter active" data-filter="all" aria-pressed="true">All</button>
            @foreach ($categories as $category)
                <button type="button" class="filter-btn js-filter" data-filter="{{ $category->slug }}" aria-pressed="false">{{ $category->name }}</button>
            @endforeach
        </div>

        <ul class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 list-unstyled">
            @foreach ($images as $image)
                <li class="col" data-category="{{ $image->category_slug }}">
                    {{-- Placeholder tile until real photos (C3). app.js copies title and tone into the lightbox. --}}
                    <button type="button" class="gallery-tile gallery-tone-{{ $image->tone }}"
                            data-bs-toggle="modal" data-bs-target="#lightbox"
                            data-title="{{ $image->title }}" data-tone="{{ $image->tone }}">
                        <i class="bi bi-image" aria-hidden="true"></i>
                        <span class="gallery-caption">{{ $image->title }}</span>
                    </button>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Lightbox: Bootstrap modal (closes with Esc, the X button or a click outside) --}}
    <div class="modal fade" id="lightbox" tabindex="-1" aria-labelledby="lightbox-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="lightbox-title">Picture</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="lightbox-picture" aria-hidden="true">
                        <i class="bi bi-image"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
