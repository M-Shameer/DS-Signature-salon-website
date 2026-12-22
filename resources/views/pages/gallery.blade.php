@extends('layouts.app')

@section('title', 'Gallery')
@section('meta_description', 'Photos of hair and beauty work from '.config('salon.name').'.')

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
                <li class="col" data-category="{{ $image->category }}">
                    {{-- The picture uploaded in the admin panel, otherwise a gradient tile.
                         app.js copies the title and the photo (or tone) into the lightbox.
                         The image has alt="" because the caption already names the button. --}}
                    <button type="button" class="gallery-tile gallery-tone-{{ $image->tone }}"
                            data-bs-toggle="modal" data-bs-target="#lightbox"
                            data-title="{{ $image->title }}" data-tone="{{ $image->tone }}"
                            @if ($image->photo) data-src="{{ $image->photo->url }}" @endif>
                        @if ($image->photo)
                            <img src="{{ $image->photo->url }}" alt="" width="{{ $image->photo->width }}"
                                 height="{{ $image->photo->height }}" loading="lazy" class="gallery-photo">
                        @else
                            <i class="bi bi-image" aria-hidden="true"></i>
                        @endif
                        <span class="gallery-caption">{{ $image->title }}</span>
                    </button>
                </li>
            @endforeach
        </ul>

        {{-- Page links (only shown when there are more than 12 pictures) --}}
        <div class="mt-4">
            {{ $images->links() }}
        </div>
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
                    {{-- app.js shows the photo when the tile has one, otherwise the gradient --}}
                    <img alt="" class="lightbox-photo" hidden>
                    <div class="lightbox-picture" aria-hidden="true">
                        <i class="bi bi-image"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
