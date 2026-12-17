@extends('layouts.admin')
@section('title', 'Business hours')
@section('content')
<div class="d-flex justify-content-between mb-3"><h2>Business hours</h2><a class="btn btn-primary" href="{{ route('admin.business-hours.create') }}">Add new</a></div>
<div class="card card-body table-responsive"><table class="table align-middle"><thead><tr><th>Day</th><th>Open</th><th>Opening time</th><th>Closing time</th><th>Break start</th><th>Break end</th><th>Actions</th></tr></thead><tbody>
@forelse($records as $record)
<tr><td>{{ ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'][$record->day_of_week] }}</td><td>{{ $record->is_open ? 'Yes' : 'No' }}</td><td>{{ $record->open_time }}</td><td>{{ $record->close_time }}</td><td>{{ $record->break_start }}</td><td>{{ $record->break_end }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.business-hours.edit', $record) }}">Edit</a>
<form class="d-inline" method="POST" action="{{ route('admin.business-hours.destroy', $record) }}">@csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger" data-confirm="Delete this record?">Delete</button></form></td></tr>
@empty<tr><td colspan="7">No records yet.</td></tr>@endforelse
</tbody></table>{{ $records->links() }}</div>
@endsection
