<header class="site-header sticky-top">
    <nav class="navbar navbar-expand-xl" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand site-logo" href="{{ route('home') }}">
                <x-site.logo />
            </a>

            {{-- Theme button + menu button. On wide screens this group moves to the far right. --}}
            <div class="d-flex align-items-center gap-2 order-xl-last ms-xl-2">
                {{-- Light/dark switch. Hidden until app.js wires it, so it never shows without JS. --}}
                <button type="button" class="theme-toggle" id="themeToggle"
                        aria-label="Dark mode" aria-pressed="false" hidden>
                    <i class="bi bi-moon-stars theme-icon-moon" aria-hidden="true"></i>
                    <i class="bi bi-sun theme-icon-sun" aria-hidden="true"></i>
                </button>

                <button class="navbar-toggler" type="button"
                        data-bs-toggle="collapse" data-bs-target="#mainMenu"
                        aria-controls="mainMenu" aria-expanded="false" aria-label="Open menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="mainMenu">
                <ul class="navbar-nav ms-auto mb-3 mb-xl-0">
                    <x-site.nav-link route="home">Home</x-site.nav-link>
                    <x-site.nav-link route="about">About</x-site.nav-link>
                    <x-site.nav-link route="services.index" active="services.*">Services</x-site.nav-link>
                    <x-site.nav-link route="packages.index">Packages</x-site.nav-link>
                    <x-site.nav-link route="offers.index">Offers</x-site.nav-link>
                    <x-site.nav-link route="team.index">Team</x-site.nav-link>
                    <x-site.nav-link route="gallery.index">Gallery</x-site.nav-link>
                    <x-site.nav-link route="contact">Contact</x-site.nav-link>
                    {{-- Phones/tablets: a normal menu link. Wide screens show the "My Booking" pill instead. --}}
                    <x-site.nav-link route="booking.manage" class="d-xl-none">My Booking</x-site.nav-link>
                </ul>
                {{-- Wide screens only: small outline pill next to "Book Appointment" --}}
                <a href="{{ route('booking.manage') }}"
                   @class(['btn btn-outline-primary btn-sm rounded-pill nav-booking-pill d-none d-xl-inline-block ms-xl-2', 'active' => request()->routeIs('booking.manage')])
                   @if (request()->routeIs('booking.manage')) aria-current="page" @endif>My Booking</a>
                <a href="{{ route('booking.create') }}" class="btn btn-primary ms-xl-2">
                    <i class="bi bi-calendar-heart" aria-hidden="true"></i>
                    Book Appointment
                </a>
            </div>
        </div>
    </nav>
</header>
