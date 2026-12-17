@extends('layouts.admin')
@section('title', 'Staff schedules')
@section('content')
<h2 class="mb-3">Staff schedules</h2>
<form class="card card-body" method="POST" enctype="multipart/form-data" action="{{ $record->exists ? route('admin.staff-schedules.update', $record) : route('admin.staff-schedules.store') }}">
    @csrf
    @if($record->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="staff_id">Staff member</label>
            <select class="form-select" name="staff_id" id="staff_id" required><option value="">Choose staff</option>
            @foreach($staff as $member)<option value="{{ $member->id }}" @selected(old('staff_id', $record->staff_id ?? '') == $member->id)>{{ $member->name }}</option>@endforeach
            </select>
            @error('staff_id')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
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
        <div class="col-md-6"><label class="form-label" for="is_working">Working</label>
            <select class="form-select" id="is_working" name="is_working"><option value="1" @selected(old('is_working', $record->is_working ?? 0) == 1)>Yes</option><option value="0" @selected(old('is_working', $record->is_working ?? 0) == 0)>No</option></select>
            @error('is_working')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="start_time">Start time</label>
            <input type="time" class="form-control" id="start_time" name="start_time" value="{{ old('start_time', substr($record->start_time ?? '', 0, 5)) }}">
            @error('start_time')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="end_time">End time</label>
            <input type="time" class="form-control" id="end_time" name="end_time" value="{{ old('end_time', substr($record->end_time ?? '', 0, 5)) }}">
            @error('end_time')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="mt-4"><button class="btn btn-primary">Save</button> <a class="btn btn-outline-secondary" href="{{ route('admin.staff-schedules.index') }}">Back</a></div>
</form>
@endsection
