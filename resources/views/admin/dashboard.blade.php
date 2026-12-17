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

    <div class="row g-3">

        <!-- Total Appointments -->
        <div class="col-md-6 col-xl-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <i class="bi bi-calendar-check dashboard-icon"></i>

                    <h6>Total Appointments</h6>

                    <h3>{{ $totalAppointments }}</h3>
                </div>
            </div>
        </div>

        <!-- Total Customers -->
        <div class="col-md-6 col-xl-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <i class="bi bi-people dashboard-icon"></i>

                    <h6>Total Customers</h6>

                    <h3>{{ $totalCustomers }}</h3>
                </div>
            </div>
        </div>

        <!-- Total Services -->
        <div class="col-md-6 col-xl-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <i class="bi bi-scissors dashboard-icon"></i>

                    <h6>Active Services</h6>

                    <h3>{{ $totalServices }}</h3>
                </div>
            </div>
        </div>

        <!-- Today's completed booking value -->
        <div class="col-md-6 col-xl-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <i class="bi bi-currency-dollar dashboard-icon"></i>

                    <h6>Today's completed booking value</h6>

                    <h3>NZ${{ number_format((float) $todayRevenue, 2) }}</h3>
                </div>
            </div>
        </div>

    </div>

    <!-- Today's Appointments -->
    <div class="card dashboard-card mt-4">
        <div class="card-body">
            <h5 class="fw-bold">Today's Appointments</h5>

            <h2>{{ $todayAppointments }}</h2>

            <p class="text-muted mb-0">
                Appointments scheduled for today.
            </p>
        </div>
    </div>

<div class="row g-3 mt-2">
    <div class="col-md-4"><div class="card card-body"><h6>Upcoming</h6><h3>{{ $upcoming }}</h3></div></div>
    <div class="col-md-4"><div class="card card-body"><h6>Completed</h6><h3>{{ $completed }}</h3></div></div>
    <div class="col-md-4"><div class="card card-body"><h6>Cancelled</h6><h3>{{ $cancelled }}</h3></div></div>
    <div class="col-md-4"><div class="card card-body"><h6>Active staff</h6><h3>{{ $activeStaff }}</h3></div></div>
    <div class="col-md-8"><div class="card card-body"><h6>Estimated total completed booking value</h6><h3>NZ${{ number_format((float)$estimatedRevenue,2) }}</h3><p class="text-muted mb-0">Not verified payment revenue; customers pay at the salon.</p></div></div>
</div>
@endsection
