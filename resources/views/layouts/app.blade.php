<!DOCTYPE html>
<html lang="en-NZ">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') | {{ config('salon.name') }}</title>
    <meta name="description" content="@yield('meta_description', config('salon.name').' in New Zealand. '.config('salon.tagline').'. Book your appointment online.')">

    @hasSection('noindex')
        {{-- Private pages: search engines must not list them --}}
        <meta name="robots" content="noindex, nofollow">
    @else
        {{-- The one "real" address of this page (without ?query) --}}
        <link rel="canonical" href="{{ url()->current() }}">

        {{-- Preview shown when the page is shared (Facebook, WhatsApp, X) --}}
        <meta property="og:type" content="website">
        <meta property="og:locale" content="en_NZ">
        <meta property="og:site_name" content="{{ config('salon.name') }}">
        <meta property="og:title" content="@yield('title') | {{ config('salon.name') }}">
        <meta property="og:description" content="@yield('meta_description')">
        <meta property="og:url" content="{{ url()->current() }}">
        {{-- 1200×630 is the size Facebook, WhatsApp and X use for a big preview card --}}
        <meta property="og:image" content="{{ asset('images/site/og-image.jpg') }}">
        <meta property="og:image:type" content="image/jpeg">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="{{ config('salon.name') }} logo">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="@yield('title') | {{ config('salon.name') }}">
        <meta name="twitter:description" content="@yield('meta_description')">
        <meta name="twitter:url" content="{{ url()->current() }}">
        <meta name="twitter:image" content="{{ asset('images/site/og-image.jpg') }}">
        <meta name="twitter:image:alt" content="{{ config('salon.name') }} logo">
    @endif

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    {{-- Light/dark mode: must run before the page is drawn, so no "defer" (an external file, never inline: CSP) --}}
    <script src="{{ asset('js/theme.js') }}"></script>

    {{-- Start downloading our two local fonts early so text does not "jump" later. --}}
    <link rel="preload" href="{{ asset('fonts/montserrat-variable.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/playfair-display-variable.woff2') }}" as="font" type="font/woff2" crossorigin>
    {{-- Extra files one page needs early (e.g. the script font on the home page) --}}
    @yield('preload')

    {{-- Bootstrap and Bootstrap Icons are stored locally in public/vendor (no CDN). --}}
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    {{-- Our own styles load last so they can override Bootstrap. --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <x-site.salon-schema />
</head>
<body class="d-flex flex-column min-vh-100">
    <a href="#main" class="visually-hidden-focusable skip-link">Skip to main content</a>

    <x-site.navbar />

    <main id="main" class="flex-grow-1">
        @yield('content')
    </main>

    <x-site.footer />

    {{-- Phones only: sticky "Book Now" bar (hidden on the booking form by its component class) --}}
    <x-site.mobile-book-bar />

    {{-- md+ screens only: floating WhatsApp button (not rendered without a valid whatsapp_url) --}}
    <x-site.whatsapp-float />

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
    {{-- Page-specific script files --}}
    @yield('scripts')
</body>
</html>
