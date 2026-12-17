@extends('layouts.admin')
@section('title','Activity logs')
@section('content')
<h2>Activity logs</h2><div class="card card-body table-responsive"><table class="table"><thead><tr><th>Date</th><th>Admin</th><th>Action</th><th>Record</th><th>Description</th></tr></thead><tbody>@forelse($logs as $log)<tr><td>{{ $log->created_at?->format('d/m/Y H:i') }}</td><td>{{ $log->user?->name ?? 'System' }}</td><td>{{ $log->action }}</td><td>{{ $log->subject_type }} #{{ $log->subject_id }}</td><td>{{ $log->description }}</td></tr>@empty<tr><td colspan="5">No activity.</td></tr>@endforelse</tbody></table>{{ $logs->links() }}</div>
@endsection
