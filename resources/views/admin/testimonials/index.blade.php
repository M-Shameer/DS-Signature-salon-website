@extends('layouts.admin')
@section('title', 'Reviews')
@section('content')
<div class="d-flex justify-content-between mb-3"><h2>Reviews</h2><a class="btn btn-primary" href="{{ route('admin.testimonials.create') }}">Add new</a></div>
<div class="btn-group mb-3" role="group" aria-label="Filter reviews">
    <a class="btn btn-sm {{ $status === 'all' ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route('admin.testimonials.index') }}">All</a>
    <a class="btn btn-sm {{ $status === 'pending' ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route('admin.testimonials.index', ['status' => 'pending']) }}">Pending approval ({{ $pendingCount }})</a>
</div>
<div class="card card-body table-responsive"><table class="table align-middle"><thead><tr><th>Customer name</th><th>Booking</th><th>Rating (1–5)</th><th>Review</th><th>Approved</th><th>Sort order</th><th>Actions</th></tr></thead><tbody>
@forelse($records as $record)
<tr><td>{{ $record->customer_name }}</td><td>{{ $record->booking?->reference ?? '—' }}</td><td>{{ $record->rating }}</td><td>{{ \Illuminate\Support\Str::limit($record->message, 80) }}</td><td>{{ $record->is_approved ? 'Yes' : 'Pending' }}</td><td>{{ $record->sort_order }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.testimonials.edit', $record) }}">Edit</a>
<form class="d-inline" method="POST" action="{{ route('admin.testimonials.destroy', $record) }}">@csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger" data-confirm="Delete this record?">Delete</button></form></td></tr>
@empty<tr><td colspan="7">No records yet.</td></tr>@endforelse
</tbody></table>{{ $records->links() }}</div>
@endsection
