<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Sets light/dark before the page is drawn (no flash). No defer on purpose. --}}
    <script src="{{ asset('js/theme.js') }}"></script>

    <title>Admin Login | Salon Admin Panel</title>

    <link rel="stylesheet"
          href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">

    <link rel="stylesheet"
          href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">

    <link rel="stylesheet"
          href="{{ asset('css/admin.css') }}">
</head>

<body class="admin-login-page">

    <button type="button" class="theme-toggle admin-login-toggle" id="themeToggle"
            aria-label="Dark mode" aria-pressed="false" hidden>
        <i class="bi bi-moon-stars theme-icon-moon" aria-hidden="true"></i>
        <i class="bi bi-sun theme-icon-sun" aria-hidden="true"></i>
    </button>

    <main class="container min-vh-100 d-flex align-items-center justify-content-center">

        <div class="card shadow-lg border-0 rounded-4"
             id="admin-login-card">

            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">

                    <img src="{{ asset('images/site/logo-badge.png') }}" alt="Salon logo" class="admin-login-logo" width="96" height="96">

                    <h2 class="fw-bold mt-2">
                        Salon Admin
                    </h2>

                    <p class="text-muted">
                        Sign in to manage your salon
                    </p>

                </div>

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('admin.login.submit') }}">

                    @csrf

                    <div class="mb-3">

                        <label for="email" class="form-label">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            autocomplete="username"
                            required
                            autofocus
                        >

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="mb-4">

                        <label for="password" class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                    </div>

                    <button type="submit"
                            class="btn btn-primary w-100 py-2">

                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Sign In

                    </button>

                </form>

                <p class="text-center text-muted small mt-4 mb-0">
                    Salon Admin Panel
                </p>

            </div>
        </div>

    </main>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/admin.js') }}"></script>

</body>
</html>
