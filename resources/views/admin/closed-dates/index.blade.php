@extends('layouts.admin')
@section('title', 'Closed dates')
@section('content')
<div class="d-flex justify-content-between mb-3"><h2>Closed dates</h2><a class="btn btn-primary" href="{{ route('admin.closed-dates.create') }}">Add new</a></div>
<div class="card card-body table-responsive"><table class="table align-middle"><thead><tr><th>Closed date</th><th>Hours</th><th>Reason</th><th>Actions</th></tr></thead><tbody>
@forelse($records as $record)
<tr><td>{{ $record->date?->format('d/m/Y') }}</td><td>{{ $record->isFullDay() ? 'All day' : substr($record->start_time, 0, 5).' – '.substr($record->end_time, 0, 5) }}</td><td>{{ $record->reason }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.closed-dates.edit', $record) }}">Edit</a>
<form class="d-inline" method="POST" action="{{ route('admin.closed-dates.destroy', $record) }}">@csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger" data-confirm="Delete this record?">Delete</button></form></td></tr>
@empty<tr><td colspan="4">No records yet.</td></tr>@endforelse
</tbody></table>{{ $records->links() }}</div>
@endsection
