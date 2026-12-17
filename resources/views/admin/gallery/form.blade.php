@extends('layouts.admin')
@section('title', 'Gallery')
@section('content')
<h2 class="mb-3">Gallery</h2>
<form class="card card-body" method="POST" enctype="multipart/form-data" action="{{ $record->exists ? route('admin.gallery.update', $record) : route('admin.gallery.store') }}">
    @csrf
    @if($record->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="title">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $record->title ?? '') }}">
            @error('title')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="category">Category</label>
            <select class="form-select" id="category" name="category">
                <option value="">No category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(old('category', $record->category) === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><label class="form-label" for="image">Image</label>
            @if($record->image)<img class="admin-thumb d-block mb-2" src="{{ asset('storage/'.$record->image) }}" alt="Current image">@endif
            <input type="file" class="form-control" name="image" id="image" accept="image/jpeg,image/png,image/webp">
            @error('image')<div class="text-danger">{{ $message }}</div>@enderror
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
    <div class="mt-4"><button class="btn btn-primary">Save</button> <a class="btn btn-outline-secondary" href="{{ route('admin.gallery.index') }}">Back</a></div>
</form>
@endsection
