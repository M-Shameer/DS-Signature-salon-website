@extends('layouts.admin')
@section('title', 'Staff schedules')
@section('content')
<div class="d-flex justify-content-between mb-3"><h2>Staff schedules</h2><a class="btn btn-primary" href="{{ route('admin.staff-schedules.create') }}">Add new</a></div>
<div class="card card-body table-responsive"><table class="table align-middle"><thead><tr><th>Staff member</th><th>Day</th><th>Working</th><th>Start time</th><th>End time</th><th>Actions</th></tr></thead><tbody>
@forelse($records as $record)
<tr><td>{{ $record->staff?->name ?? 'Unavailable' }}</td><td>{{ ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'][$record->day_of_week] }}</td><td>{{ $record->is_working ? 'Yes' : 'No' }}</td><td>{{ $record->start_time }}</td><td>{{ $record->end_time }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.staff-schedules.edit', $record) }}">Edit</a>
<form class="d-inline" method="POST" action="{{ route('admin.staff-schedules.destroy', $record) }}">@csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger" data-confirm="Delete this record?">Delete</button></form></td></tr>
@empty<tr><td colspan="6">No records yet.</td></tr>@endforelse
</tbody></table>{{ $records->links() }}</div>
@endsection
