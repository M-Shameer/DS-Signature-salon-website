@extends('layouts.admin')
@section('title', 'FAQs')
@section('content')
<h2 class="mb-3">FAQs</h2>
<form class="card card-body" method="POST" enctype="multipart/form-data" action="{{ $record->exists ? route('admin.faqs.update', $record) : route('admin.faqs.store') }}">
    @csrf
    @if($record->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="question">Question</label>
            <input type="text" class="form-control" id="question" name="question" value="{{ old('question', $record->question ?? '') }}">
            @error('question')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="answer">Answer</label>
            <textarea class="form-control" id="answer" name="answer" rows="4">{{ old('answer', $record->answer ?? '') }}</textarea>
            @error('answer')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="sort_order">Sort order</label>
            <input type="number" class="form-control" id="sort_order" name="sort_order" value="{{ old('sort_order', $record->sort_order ?? 0) }}">
            @error('sort_order')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="is_active">Active</label>
            <select class="form-select" id="is_active" name="is_active"><option value="1" @selected(old('is_active', $record->is_active ?? 0) == 1)>Yes</option><option value="0" @selected(old('is_active', $record->is_active ?? 0) == 0)>No</option></select>
            @error('is_active')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="mt-4"><button class="btn btn-primary">Save</button> <a class="btn btn-outline-secondary" href="{{ route('admin.faqs.index') }}">Back</a></div>
</form>
@endsection
