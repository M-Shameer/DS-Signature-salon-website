@extends('layouts.admin')
@section('title','Contact messages')
@section('content')
<h2>Contact messages</h2><form method="GET" class="d-flex gap-2 mb-3"><input class="form-control" name="search" placeholder="Name or subject" value="{{ request('search') }}"><label><input type="checkbox" name="unread" value="1" @checked(request('unread'))> Unread only</label><button class="btn btn-outline-primary">Filter</button></form>
<div class="card card-body table-responsive"><table class="table"><thead><tr><th>Sender</th><th>Subject</th><th>Received</th><th>Read</th><th></th></tr></thead><tbody>@forelse($messages as $message)<tr><td>{{ $message->name }}</td><td>{{ $message->subject }}</td><td>{{ $message->created_at->format('d/m/Y') }}</td><td>{{ $message->is_read ? 'Yes':'No' }}</td><td><a href="{{ route('admin.contact-messages.show',$message) }}">View</a></td></tr>@empty<tr><td colspan="5">No messages.</td></tr>@endforelse</tbody></table>{{ $messages->links() }}</div>
@endsection
