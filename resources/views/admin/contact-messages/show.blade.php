@extends('layouts.admin')
@section('title','Message details')
@section('content')
<h2>{{ $message->subject }}</h2><a href="{{ route('admin.contact-messages.index') }}">Back</a><div class="card card-body my-3"><p>From: {{ $message->name }} ({{ $message->email }})</p><p>Phone: {{ $message->phone }}</p><p class="admin-prewrap">{{ $message->message }}</p></div>
<form class="d-inline" method="POST" action="{{ route('admin.contact-messages.update',$message) }}">@csrf @method('PATCH')<button class="btn btn-primary">Mark as read</button></form> <form class="d-inline" method="POST" action="{{ route('admin.contact-messages.destroy',$message) }}">@csrf @method('DELETE')<button class="btn btn-outline-danger" data-confirm="Delete this message?">Delete</button></form>
@endsection
