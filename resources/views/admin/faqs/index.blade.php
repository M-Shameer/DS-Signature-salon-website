@extends('layouts.admin')
@section('title', 'FAQs')
@section('content')
<div class="d-flex justify-content-between mb-3"><h2>FAQs</h2><a class="btn btn-primary" href="{{ route('admin.faqs.create') }}">Add new</a></div>
<div class="card card-body table-responsive"><table class="table align-middle"><thead><tr><th>Question</th><th>Answer</th><th>Sort order</th><th>Active</th><th>Actions</th></tr></thead><tbody>
@forelse($records as $record)
<tr><td>{{ $record->question }}</td><td>{{ \Illuminate\Support\Str::limit($record->answer, 80) }}</td><td>{{ $record->sort_order }}</td><td>{{ $record->is_active ? 'Yes' : 'No' }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.faqs.edit', $record) }}">Edit</a>
<form class="d-inline" method="POST" action="{{ route('admin.faqs.destroy', $record) }}">@csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger" data-confirm="Delete this record?">Delete</button></form></td></tr>
@empty<tr><td colspan="5">No records yet.</td></tr>@endforelse
</tbody></table>{{ $records->links() }}</div>
@endsection
