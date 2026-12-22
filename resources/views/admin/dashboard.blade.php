@extends('layouts.admin')

@section('title', 'Dashboard')

@section('page-heading', 'Dashboard Overview')

@section('content')

    <div class="mb-4">
        <h4 class="fw-bold">Welcome to Salon Admin</h4>
        <p class="text-muted">
            Manage your salon operations from one place.
        </p>
    </div>

    {{-- Every summary card is one link to its admin page. "focus-ring" shows a clear outline for keyboard users. --}}
    <div class="row g-3">

        <!-- Total Appointments -->
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('admin.appointments.index') }}" class="card dashboard-card h-100 text-reset text-decoration-none focus-ring" data-card="appointments">
                <div class="card-body">
                    <i class="bi bi-calendar-check dashboard-icon" aria-hidden="true"></i>
                    <h6>Total Appointments</h6>
                    <h3>{{ $totalAppointments }}</h3>
                </div>
            </a>
        </div>

        <!-- Total Customers -->
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('admin.customers.index') }}" class="card dashboard-card h-100 text-reset text-decoration-none focus-ring" data-card="customers">
                <div class="card-body">
                    <i class="bi bi-people dashboard-icon" aria-hidden="true"></i>
                    <h6>Total Customers</h6>
                    <h3>{{ $totalCustomers }}</h3>
                </div>
            </a>
        </div>

        <!-- Total Services -->
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('admin.services.index') }}" class="card dashboard-card h-100 text-reset text-decoration-none focus-ring" data-card="services">
                <div class="card-body">
                    <i class="bi bi-scissors dashboard-icon" aria-hidden="true"></i>
                    <h6>Active Services</h6>
                    <h3>{{ $totalServices }}</h3>
                </div>
            </a>
        </div>

        <!-- Messages (unread / total) -->
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('admin.contact-messages.index') }}" class="card dashboard-card h-100 text-reset text-decoration-none focus-ring" data-card="messages">
                <div class="card-body">
                    <i class="bi bi-envelope dashboard-icon" aria-hidden="true"></i>
                    <h6>Messages</h6>
                    <h3>{{ $unreadMessages }} unread</h3>
                    <p class="text-muted mb-0">{{ $totalMessages }} total</p>
                </div>
            </a>
        </div>

    </div>

    <div class="row g-3 mt-2">

        <!-- Today's Appointments -->
        <div class="col-md-6">
            <a href="{{ route('admin.appointments.index', ['date' => $today]) }}" class="card dashboard-card h-100 text-reset text-decoration-none focus-ring" data-card="today">
                <div class="card-body">
                    <h6>Today's Appointments</h6>
                    <h3>{{ $todayAppointments }}</h3>
                    <p class="text-muted mb-0">Appointments scheduled for today.</p>
                </div>
            </a>
        </div>

        <!-- Today's completed booking value -->
        <div class="col-md-6">
            <a href="{{ route('admin.appointments.index', ['date' => $today, 'status' => 'completed']) }}" class="card dashboard-card h-100 text-reset text-decoration-none focus-ring" data-card="today-value">
                <div class="card-body">
                    <h6>Today's completed booking value</h6>
                    <h3>NZ${{ number_format((float) $todayRevenue, 2) }}</h3>
                </div>
            </a>
        </div>

        <!-- Upcoming -->
        <div class="col-md-4">
            <a href="{{ route('admin.appointments.index') }}" class="card dashboard-card h-100 text-reset text-decoration-none focus-ring" data-card="upcoming">
                <div class="card-body"><h6>Upcoming</h6><h3>{{ $upcoming }}</h3></div>
            </a>
        </div>

        <!-- Completed -->
        <div class="col-md-4">
            <a href="{{ route('admin.appointments.index', ['status' => 'completed']) }}" class="card dashboard-card h-100 text-reset text-decoration-none focus-ring" data-card="completed">
                <div class="card-body"><h6>Completed</h6><h3>{{ $completed }}</h3></div>
            </a>
        </div>

        <!-- Cancelled -->
        <div class="col-md-4">
            <a href="{{ route('admin.appointments.index', ['status' => 'cancelled']) }}" class="card dashboard-card h-100 text-reset text-decoration-none focus-ring" data-card="cancelled">
                <div class="card-body"><h6>Cancelled</h6><h3>{{ $cancelled }}</h3></div>
            </a>
        </div>

        <!-- Active staff -->
        <div class="col-md-4">
            <a href="{{ route('admin.staff.index') }}" class="card dashboard-card h-100 text-reset text-decoration-none focus-ring" data-card="staff">
                <div class="card-body"><h6>Active staff</h6><h3>{{ $activeStaff }}</h3></div>
            </a>
        </div>

        <!-- Estimated total completed booking value -->
        <div class="col-md-8">
            <a href="{{ route('admin.appointments.index', ['status' => 'completed']) }}" class="card dashboard-card h-100 text-reset text-decoration-none focus-ring" data-card="total-value">
                <div class="card-body">
                    <h6>Estimated total completed booking value</h6>
                    <h3>NZ${{ number_format((float) $estimatedRevenue, 2) }}</h3>
                    <p class="text-muted mb-0">Not verified payment revenue; customers pay at the salon.</p>
                </div>
            </a>
        </div>

    </div>
@endsection
