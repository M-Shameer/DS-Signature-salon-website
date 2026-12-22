@extends('layouts.admin')
@section('title', 'Closed dates')
@section('content')
<h2 class="mb-3">Closed dates</h2>
<form class="card card-body" method="POST" enctype="multipart/form-data" action="{{ $record->exists ? route('admin.closed-dates.update', $record) : route('admin.closed-dates.store') }}">
    @csrf
    @if($record->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="date">Closed date</label>
            <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $record->date?->format('Y-m-d')) }}">
            @error('date')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3"><label class="form-label" for="start_time">From (optional)</label>
            <input type="time" class="form-control" id="start_time" name="start_time" value="{{ old('start_time', substr((string) $record->start_time, 0, 5)) }}">
            @error('start_time')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3"><label class="form-label" for="end_time">Until (optional)</label>
            <input type="time" class="form-control" id="end_time" name="end_time" value="{{ old('end_time', substr((string) $record->end_time, 0, 5)) }}">
            @error('end_time')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 form-text mt-0">Leave both times empty to close the whole day.</div>
        <div class="col-md-6"><label class="form-label" for="reason">Reason</label>
            <input type="text" class="form-control" id="reason" name="reason" value="{{ old('reason', $record->reason ?? '') }}">
            @error('reason')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="mt-4"><button class="btn btn-primary">Save</button> <a class="btn btn-outline-secondary" href="{{ route('admin.closed-dates.index') }}">Back</a></div>
</form>
@endsection
