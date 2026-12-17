@extends('layouts.admin')
@section('title','New appointment')
@section('content')
<h2>New appointment</h2><p>Choose one service or package. The server checks availability and calculates prices.</p>
<form class="card card-body" action="{{ route('admin.appointments.store') }}" method="POST" data-slot-form data-slot-url="{{ route('admin.appointments.slots') }}">
@csrf
<div class="row g-3">
<div class="col-md-6"><label for="name">Customer name</label><input id="name" class="form-control" name="name" value="{{ old('name') }}" required></div>
<div class="col-md-6"><label for="phone">NZ phone</label><input id="phone" class="form-control" name="phone" value="{{ old('phone') }}" required></div>
<div class="col-md-6"><label for="email">Email</label><input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}"></div>
<div class="col-md-6"><label for="source">Source</label><select id="source" class="form-select" name="source"><option value="phone">Phone</option><option value="walk_in" @selected(old('source')==='walk_in')>Walk-in</option></select></div>
<div class="col-md-6"><label for="service_id">Service</label><select id="service_id" class="form-select" name="service_id"><option value="">None</option>@foreach($services as $service)<option value="{{ $service->id }}" @selected(old('service_id')==$service->id)>{{ $service->name }} (${{ $service->price }})</option>@endforeach</select></div>
<div class="col-md-6"><label for="package_id">Package</label><select id="package_id" class="form-select" name="package_id"><option value="">None</option>@foreach($packages as $package)<option value="{{ $package->id }}" @selected(old('package_id')==$package->id)>{{ $package->name }} (${{ $package->price }})</option>@endforeach</select></div>
<div class="col-md-6"><label for="staff_id">Staff</label><select id="staff_id" name="staff_id" class="form-select"><option value="">Any qualified staff</option>@foreach($staff as $member)<option value="{{ $member->id }}" @selected(old('staff_id')==$member->id)>{{ $member->name }}</option>@endforeach</select></div>
<div class="col-md-6"><label for="booking_date">Date (NZ)</label><input id="booking_date" type="date" class="form-control" name="booking_date" value="{{ old('booking_date') }}" required></div>
<div class="col-md-6"><label for="start_time">Available start time</label><select id="start_time" class="form-select" name="start_time" required><option value="">Load times first</option></select><button type="button" class="btn btn-sm btn-outline-primary mt-2" data-load-slots>Load available times</button><p data-slot-message role="status"></p></div>
<div class="col-md-6"><label for="offer_code">Promo code (optional)</label><input id="offer_code" name="offer_code" class="form-control" value="{{ old('offer_code') }}"></div>
<div class="col-12"><label for="customer_notes">Customer notes</label><textarea id="customer_notes" class="form-control" name="customer_notes">{{ old('customer_notes') }}</textarea></div>
</div><div class="mt-3"><button class="btn btn-primary">Create appointment</button> <a class="btn btn-outline-secondary" href="{{ route('admin.appointments.index') }}">Back</a></div>
</form>
@endsection
