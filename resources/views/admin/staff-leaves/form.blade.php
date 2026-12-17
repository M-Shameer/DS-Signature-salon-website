@extends('layouts.admin')
@section('title', 'Staff leaves')
@section('content')
<h2 class="mb-3">Staff leaves</h2>
<form class="card card-body" method="POST" enctype="multipart/form-data" action="{{ $record->exists ? route('admin.staff-leaves.update', $record) : route('admin.staff-leaves.store') }}">
    @csrf
    @if($record->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="staff_id">Staff member</label>
            <select class="form-select" name="staff_id" id="staff_id" required><option value="">Choose staff</option>
            @foreach($staff as $member)<option value="{{ $member->id }}" @selected(old('staff_id', $record->staff_id ?? '') == $member->id)>{{ $member->name }}</option>@endforeach
            </select>
            @error('staff_id')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="date">Leave date</label>
            <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $record->date?->format('Y-m-d')) }}">
            @error('date')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="reason">Reason</label>
            <input type="text" class="form-control" id="reason" name="reason" value="{{ old('reason', $record->reason ?? '') }}">
            @error('reason')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="mt-4"><button class="btn btn-primary">Save</button> <a class="btn btn-outline-secondary" href="{{ route('admin.staff-leaves.index') }}">Back</a></div>
</form>
@endsection
