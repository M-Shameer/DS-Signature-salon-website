
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Sets light/dark before the page is drawn (no flash). No defer on purpose. --}}
    <script src="{{ asset('js/theme.js') }}"></script>

    <title>@yield('title', 'Dashboard') | Salon Admin</title>

    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body class="admin-body">

    <div class="admin-wrapper">

        <!-- Sidebar -->
        <aside class="admin-sidebar">

            <div class="sidebar-brand">
                <img src="{{ asset('images/site/logo-badge.png') }}" alt="Salon logo" class="sidebar-logo" width="44" height="44">
                <span>Salon Admin</span>
            </div>

            <nav class="sidebar-nav" aria-label="Admin menu">

                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.categories.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    <span>Categories</span>
                </a>

                <a href="{{ route('admin.services.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <i class="bi bi-scissors"></i>
                    <span>Services</span>
                </a>

                <a href="{{ route('admin.packages.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    <span>Packages</span>
                </a>

                <a href="{{ route('admin.offers.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.offers.*') ? 'active' : '' }}">
                    <i class="bi bi-percent"></i>
                    <span>Offers</span>
                </a>

                <a href="{{ route('admin.staff.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Staff</span>
                </a>

                <a href="{{ route('admin.staff-schedules.index') }}" class="sidebar-link {{ request()->routeIs('admin.staff-schedules.*') ? 'active' : '' }}"><i class="bi bi-chevron-right"></i><span>Staff schedules</span></a>
                <a href="{{ route('admin.staff-leaves.index') }}" class="sidebar-link {{ request()->routeIs('admin.staff-leaves.*') ? 'active' : '' }}"><i class="bi bi-chevron-right"></i><span>Staff leaves</span></a>
                <a href="{{ route('admin.business-hours.index') }}" class="sidebar-link {{ request()->routeIs('admin.business-hours.*') ? 'active' : '' }}"><i class="bi bi-chevron-right"></i><span>Business hours</span></a>
                <a href="{{ route('admin.closed-dates.index') }}" class="sidebar-link {{ request()->routeIs('admin.closed-dates.*') ? 'active' : '' }}"><i class="bi bi-chevron-right"></i><span>Closed dates</span></a>
                <a href="{{ route('admin.gallery.index') }}" class="sidebar-link {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}"><i class="bi bi-chevron-right"></i><span>Gallery</span></a>
                <a href="{{ route('admin.testimonials.index') }}" class="sidebar-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}"><i class="bi bi-chevron-right"></i><span>Reviews</span></a>
                <a href="{{ route('admin.faqs.index') }}" class="sidebar-link {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}"><i class="bi bi-chevron-right"></i><span>FAQs</span></a>
                <a href="{{ route('admin.appointments.index') }}" class="sidebar-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}"><i class="bi bi-chevron-right"></i><span>Appointments</span></a>
                <a href="{{ route('admin.customers.index') }}" class="sidebar-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}"><i class="bi bi-chevron-right"></i><span>Customers</span></a>
                <a href="{{ route('admin.contact-messages.index') }}" class="sidebar-link {{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}"><i class="bi bi-chevron-right"></i><span>Contact messages</span></a>
                <a href="{{ route('admin.account.edit') }}" class="sidebar-link {{ request()->routeIs('admin.account.*') ? 'active' : '' }}"><i class="bi bi-chevron-right"></i><span>My account</span></a>
                <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i class="bi bi-chevron-right"></i><span>Settings</span></a>
                <a href="{{ route('admin.activity-logs.index') }}" class="sidebar-link {{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}"><i class="bi bi-chevron-right"></i><span>Activity logs</span></a>
            </nav>

            <div class="sidebar-footer">

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf

                    <button type="submit" class="sidebar-logout">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>
                </form>

            </div>

        </aside>

        <!-- Main Content -->
        <main class="admin-main">

            <header class="admin-topbar">

                <div>
                    <h5 class="mb-0">@yield('page-heading', 'Dashboard')</h5>
                </div>

                <div class="admin-topbar-tools">
                    <button type="button" class="theme-toggle" id="themeToggle"
                            aria-label="Dark mode" aria-pressed="false" hidden>
                        <i class="bi bi-moon-stars theme-icon-moon" aria-hidden="true"></i>
                        <i class="bi bi-sun theme-icon-sun" aria-hidden="true"></i>
                    </button>

                    <div class="admin-user">
                        <i class="bi bi-person-circle"></i>
                        <span>{{ auth()->user()->name }}</span>
                    </div>
                </div>

            </header>

            <section class="admin-content">

                @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
                @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                @yield('content')

            </section>

        </main>

    </div>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/admin.js') }}"></script>

    @stack('scripts')

</body>
</html>
