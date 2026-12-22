{{-- A real photo, or the gradient placeholder when there is no file yet.
     $photo comes from App\Support\Site\SitePhotos::find() in the controller: {url, width, height} or null.
     Usage: <x-site.photo :photo="$aboutImage" alt="Our salon" class="about-image" icon="stars" />
     lazy="false" for the first big picture on the page (the hero), so it loads at once.
     Put HTML between the tags to show it inside the placeholder instead of the icon. --}}
@props(['photo', 'alt', 'lazy' => true, 'icon' => 'image'])

@if ($photo)
    <img src="{{ $photo->url }}" alt="{{ $alt }}" width="{{ $photo->width }}" height="{{ $photo->height }}"
         @if ($lazy) loading="lazy" @else fetchpriority="high" @endif
         {{ $attributes->merge(['class' => 'site-photo']) }}>
@else
    <div {{ $attributes->merge(['class' => 'photo-placeholder']) }} aria-hidden="true">
        @if ($slot->isEmpty())
            <i class="bi bi-{{ $icon }}"></i>
        @else
            {{ $slot }}
        @endif
    </div>
@endif
