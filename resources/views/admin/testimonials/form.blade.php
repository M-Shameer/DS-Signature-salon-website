@extends('layouts.admin')
@section('title', 'Testimonials')
@section('content')
<h2 class="mb-3">Testimonials</h2>
<form class="card card-body" method="POST" enctype="multipart/form-data" action="{{ $record->exists ? route('admin.testimonials.update', $record) : route('admin.testimonials.store') }}">
    @csrf
    @if($record->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="customer_name">Customer name</label>
            <input type="text" class="form-control" id="customer_name" name="customer_name" value="{{ old('customer_name', $record->customer_name ?? '') }}">
            @error('customer_name')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="rating">Rating (1–5)</label>
            <input type="number" class="form-control" id="rating" name="rating" value="{{ old('rating', $record->rating ?? 0) }}">
            @error('rating')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="message">Review</label>
            <textarea class="form-control" id="message" name="message" rows="4">{{ old('message', $record->message ?? '') }}</textarea>
            @error('message')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="is_approved">Approved</label>
            <select class="form-select" id="is_approved" name="is_approved"><option value="1" @selected(old('is_approved', $record->is_approved ?? 0) == 1)>Yes</option><option value="0" @selected(old('is_approved', $record->is_approved ?? 0) == 0)>No</option></select>
            @error('is_approved')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="sort_order">Sort order</label>
            <input type="number" class="form-control" id="sort_order" name="sort_order" value="{{ old('sort_order', $record->sort_order ?? 0) }}">
            @error('sort_order')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="mt-4"><button class="btn btn-primary">Save</button> <a class="btn btn-outline-secondary" href="{{ route('admin.testimonials.index') }}">Back</a></div>
</form>
@endsection
