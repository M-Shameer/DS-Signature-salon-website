@extends('layouts.admin')
@section('title','Customer details')
@section('content')
<h2>{{ $customer->name }}</h2><a href="{{ route('admin.customers.index') }}">Back</a>
<form method="POST" action="{{ route('admin.customers.update',$customer) }}" class="card card-body my-3">@csrf @method('PUT')
<label for="name">Name</label><input id="name" class="form-control" name="name" value="{{ old('name',$customer->name) }}" required>
<label for="phone">Phone</label><input id="phone" class="form-control" name="phone" value="{{ old('phone',$customer->phone) }}" required>
<label for="email">Email</label><input id="email" type="email" class="form-control" name="email" value="{{ old('email',$customer->email) }}">
<label for="notes">Notes</label><textarea id="notes" class="form-control" name="notes">{{ old('notes',$customer->notes) }}</textarea>
<label for="is_blocked">Blocked from booking</label><select id="is_blocked" class="form-select" name="is_blocked"><option value="0" @selected(!old('is_blocked',$customer->is_blocked))>No</option><option value="1" @selected(old('is_blocked',$customer->is_blocked))>Yes</option></select><div class="mt-3"><button class="btn btn-primary">Save customer</button></div></form>
<h3>Booking history</h3><div class="card card-body table-responsive"><table class="table"><thead><tr><th>Reference</th><th>Item</th><th>Date</th><th>Status</th><th>Price</th></tr></thead><tbody>@forelse($bookings as $booking)<tr><td><a href="{{ route('admin.appointments.show',$booking) }}">{{ $booking->reference }}</a></td><td>{{ $booking->service?->name ?? $booking->package?->name ?? 'Archived' }}</td><td>{{ $booking->booking_date->format('d/m/Y') }}</td><td>{{ $booking->status->value }}</td><td>${{ $booking->final_price }}</td></tr>@empty<tr><td colspan="5">No bookings.</td></tr>@endforelse</tbody></table>{{ $bookings->links() }}</div>
@endsection
