@extends('layouts.admin')
@section('title','My account')
@section('content')
<h2>My account</h2>
<form action="{{ route('admin.account.update') }}" method="POST">@csrf @method('PUT')
<section class="card card-body mb-3"><div class="row g-3">
<div class="col-md-6"><label for="name" class="form-label">Name</label><input class="form-control @error('name') is-invalid @enderror" type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="col-md-6"><label for="email" class="form-label">Email</label><input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="col-md-6"><label for="password" class="form-label">New password</label><input class="form-control @error('password') is-invalid @enderror" type="password" id="password" name="password" autocomplete="new-password"><div class="form-text">Leave blank to keep the current password. At least 8 characters, with upper and lower case letters, a number and a symbol.</div>@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="col-md-6"><label for="password_confirmation" class="form-label">Confirm new password</label><input class="form-control" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"></div>
<div class="col-md-6"><label for="current_password" class="form-label">Current password</label><input class="form-control @error('current_password') is-invalid @enderror" type="password" id="current_password" name="current_password" autocomplete="current-password" required>@error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
</div></section>
<button class="btn btn-primary" type="submit">Save changes</button>
</form>
@endsection
