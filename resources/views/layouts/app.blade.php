<!DOCTYPE html>
<html lang="en-NZ">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') | DIS Signature Hair &amp; Beauty Salon</title>
    <meta name="description" content="@yield('meta_description', 'DIS Signature Hair & Beauty Salon in New Zealand. Look Good, Feel Beautiful. Book your appointment online.')">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    {{-- Start downloading our two local fonts early so text does not "jump" later. --}}
    <link rel="preload" href="{{ asset('fonts/montserrat-variable.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/playfair-display-variable.woff2') }}" as="font" type="font/woff2" crossorigin>

    {{-- Bootstrap and Bootstrap Icons are stored locally in public/vendor (no CDN). --}}
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    {{-- Our own styles load last so they can override Bootstrap. --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    {{-- Extra <head> tags for one page, e.g. noindex --}}
    @yield('head')
</head>
<body class="d-flex flex-column min-vh-100">
    <a href="#main" class="visually-hidden-focusable skip-link">Skip to main content</a>

    <x-site.navbar />

    <main id="main" class="flex-grow-1">
        @yield('content')
    </main>

    <x-site.footer />

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
    {{-- Page-specific script files --}}
    @yield('scripts')
</body>
</html>
