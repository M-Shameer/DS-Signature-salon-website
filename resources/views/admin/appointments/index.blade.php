@extends('layouts.admin')
@section('title','Appointments')
@section('content')
<div class="d-flex justify-content-between mb-3"><h2>Appointments</h2><a class="btn btn-primary" href="{{ route('admin.appointments.create') }}">New appointment</a></div>
<form class="row g-2 mb-3" method="GET"><div class="col-md-4"><input class="form-control" name="search" placeholder="Reference or customer" value="{{ request('search') }}"></div><div class="col-md-3"><select class="form-select" name="status"><option value="">All statuses</option>@foreach(['pending','confirmed','completed','cancelled','no_show'] as $status)<option @selected(request('status')===$status)>{{ $status }}</option>@endforeach</select></div><div class="col-md-3"><input type="date" class="form-control" name="date" value="{{ request('date') }}"></div><div class="col"><button class="btn btn-outline-primary">Filter</button></div></form>
<div class="card card-body table-responsive"><table class="table"><thead><tr><th>Reference</th><th>Customer</th><th>Service / package</th><th>Staff</th><th>Date and time</th><th>Status</th><th>Total (NZD)</th><th></th></tr></thead><tbody>
@forelse($bookings as $booking)<tr><td>{{ $booking->reference }}</td><td>{{ $booking->customer?->name }}</td><td>{{ $booking->service?->name ?? $booking->package?->name ?? 'Archived item' }}</td><td>{{ $booking->staff?->name ?? 'Unavailable' }}</td><td>{{ $booking->booking_date->format('d/m/Y') }} {{ $booking->start_time }}</td><td>{{ $booking->status->value }}</td><td>${{ $booking->final_price }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.appointments.show',$booking) }}">View</a></td></tr>@empty<tr><td colspan="8">No appointments.</td></tr>@endforelse
</tbody></table>{{ $bookings->links() }}</div>
@endsection
