<header class="site-header sticky-top">
    <nav class="navbar navbar-expand-xl" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand site-logo" href="{{ route('home') }}">
                <x-site.logo />
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#mainMenu"
                    aria-controls="mainMenu" aria-expanded="false" aria-label="Open menu">
                <span class="navbar-toggler-icon"></span>
            </button>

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
                </ul>
                <a href="{{ route('booking.create') }}" class="btn btn-primary ms-xl-3">
                    <i class="bi bi-calendar-heart" aria-hidden="true"></i>
                    Book Appointment
                </a>
            </div>
        </div>
    </nav>
</header>
