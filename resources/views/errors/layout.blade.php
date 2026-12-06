{{-- Layout for error pages. It does NOT use layouts.app on purpose: an error page must
     work even when the session or database is broken, so it needs nothing from them.
     Never print the exception message here. --}}
<!DOCTYPE html>
<html lang="en-NZ">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">

    <title>@yield('title') | {{ config('salon.name') }}</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    {{-- Light/dark mode before the page is drawn (external file because of the CSP) --}}
    <script src="{{ asset('js/theme.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">
    <main class="flex-grow-1 d-flex align-items-center section">
        <div class="container narrow text-center">
            <img src="{{ asset('images/site/logo-badge.png') }}" alt="{{ config('salon.name') }}"
                 class="error-logo" width="96" height="96">
            <p class="eyebrow">Error @yield('code')</p>
            <h1>@yield('title')</h1>
            <p class="lead text-secondary mb-4">@yield('message')</p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ route('home') }}" class="btn btn-primary">Back to Home</a>
                <a href="{{ route('contact') }}" class="btn btn-outline-primary">Contact us</a>
            </div>
        </div>
    </main>
</body>
</html>
