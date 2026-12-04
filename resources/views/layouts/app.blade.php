<!DOCTYPE html>
<html lang="en-NZ">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') | DS Salon</title>
    <meta name="description" content="@yield('meta_description', 'DS Salon – hair and beauty salon in New Zealand. Book your appointment online.')">

    <link rel="icon" href="{{ asset('favicon.ico') }}">

    {{-- Bootstrap and Bootstrap Icons are stored locally in public/vendor (no CDN). --}}
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    {{-- Our own styles load last so they can override Bootstrap. --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <a href="#main" class="visually-hidden-focusable skip-link">Skip to main content</a>

    <x-site.navbar />

    <main id="main">
        @yield('content')
    </main>

    <x-site.footer />

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
