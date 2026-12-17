@extends('layouts.admin')
@section('title', 'Business hours')
@section('content')
<h2 class="mb-3">Business hours</h2>
<form class="card card-body" method="POST" enctype="multipart/form-data" action="{{ $record->exists ? route('admin.business-hours.update', $record) : route('admin.business-hours.store') }}">
    @csrf
    @if($record->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="day_of_week">Day</label>
            <select class="form-select" name="day_of_week" id="day_of_week">
                <option value="0" @selected(old('day_of_week', $record->day_of_week ?? '') == 0)>Sunday</option>
                <option value="1" @selected(old('day_of_week', $record->day_of_week ?? '') == 1)>Monday</option>
                <option value="2" @selected(old('day_of_week', $record->day_of_week ?? '') == 2)>Tuesday</option>
                <option value="3" @selected(old('day_of_week', $record->day_of_week ?? '') == 3)>Wednesday</option>
                <option value="4" @selected(old('day_of_week', $record->day_of_week ?? '') == 4)>Thursday</option>
                <option value="5" @selected(old('day_of_week', $record->day_of_week ?? '') == 5)>Friday</option>
                <option value="6" @selected(old('day_of_week', $record->day_of_week ?? '') == 6)>Saturday</option>
            </select>
            @error('day_of_week')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="is_open">Open</label>
            <select class="form-select" id="is_open" name="is_open"><option value="1" @selected(old('is_open', $record->is_open ?? 0) == 1)>Yes</option><option value="0" @selected(old('is_open', $record->is_open ?? 0) == 0)>No</option></select>
            @error('is_open')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="open_time">Opening time</label>
            <input type="time" class="form-control" id="open_time" name="open_time" value="{{ old('open_time', substr($record->open_time ?? '', 0, 5)) }}">
            @error('open_time')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="close_time">Closing time</label>
            <input type="time" class="form-control" id="close_time" name="close_time" value="{{ old('close_time', substr($record->close_time ?? '', 0, 5)) }}">
            @error('close_time')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="break_start">Break start</label>
            <input type="time" class="form-control" id="break_start" name="break_start" value="{{ old('break_start', substr($record->break_start ?? '', 0, 5)) }}">
            @error('break_start')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="break_end">Break end</label>
            <input type="time" class="form-control" id="break_end" name="break_end" value="{{ old('break_end', substr($record->break_end ?? '', 0, 5)) }}">
            @error('break_end')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="mt-4"><button class="btn btn-primary">Save</button> <a class="btn btn-outline-secondary" href="{{ route('admin.business-hours.index') }}">Back</a></div>
</form>
@endsection
