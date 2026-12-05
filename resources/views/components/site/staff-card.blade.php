{{-- One stylist: photo (or placeholder), name, role, specialties and a "Book with {name}" button.
     $staff has: name, slug, role, specialties, photo_url (null = placeholder). --}}
@props(['staff', 'showBio' => false])

<article class="card staff-card card-hover h-100 text-center">
    <div class="card-body d-flex flex-column align-items-center">
        {{-- Arch-shaped photo, like the home hero --}}
        @if ($staff->photo_url)
            <img src="{{ $staff->photo_url }}" alt="Photo of {{ $staff->name }}"
                 class="staff-photo" width="240" height="300" loading="lazy">
        @else
            <div class="staff-photo staff-photo-placeholder" aria-hidden="true">
                <i class="bi bi-person"></i>
            </div>
        @endif

        <h3 class="h5 mb-1">{{ $staff->name }}</h3>
        <p class="staff-role">{{ $staff->role }}</p>
        <p class="small text-secondary">{{ $staff->specialties }}</p>

        @if ($showBio)
            <p>{{ $staff->bio }}</p>
        @endif

        <a href="{{ route('booking.create', ['staff' => $staff->slug]) }}" class="btn btn-outline-primary mt-auto">
            Book with {{ $staff->name }}
        </a>
    </div>
</article>
