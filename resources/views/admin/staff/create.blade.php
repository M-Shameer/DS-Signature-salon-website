@extends('layouts.admin')

@section('title', 'Add Staff')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2>Add Staff Member</h2>
        <p class="text-muted">Add a new member to your salon team.</p>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.staff.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Full Name *</label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               required>
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}">
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="text"
                               name="phone"
                               class="form-control"
                               value="{{ old('phone') }}">
                        @error('phone')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Staff Photo</label>
                        <input type="file"
                               name="photo"
                               class="form-control"
                               accept="image/*">
                        @error('photo')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="role">Role (e.g. Senior Stylist)</label>
                        <input type="text" id="role" name="role" maxlength="80" class="form-control" value="{{ old('role') }}">
                        @error('role')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="specialties">Specialties (e.g. Cuts, colour, facials)</label>
                        <input type="text" id="specialties" name="specialties" maxlength="255" class="form-control" value="{{ old('specialties') }}">
                        @error('specialties')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Biography</label>
                        <textarea name="bio"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Write a short staff biography...">{{ old('bio') }}</textarea>
                        @error('bio')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Assign Services *</label>

                        <select name="service_ids[]"
                                class="form-select"
                                multiple
                                size="6"
                                required>

                            @foreach($services as $service)
                                <option value="{{ $service->id }}"
                                    {{ in_array($service->id, old('service_ids', [])) ? 'selected' : '' }}>
                                    {{ $service->name }}
                                </option>
                            @endforeach

                        </select>

                        <small class="text-muted">
                            Hold Ctrl to select multiple services.
                        </small>

                        @error('service_ids')
                            <small class="text-danger d-block">{{ $message }}</small>
                        @enderror

                        @error('service_ids.*')
                            <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Display Order *</label>
                        <input type="number"
                               name="sort_order"
                               class="form-control"
                               min="0"
                               value="{{ old('sort_order', 0) }}"
                               required>
                        @error('sort_order')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input type="checkbox"
                                   name="is_active"
                                   value="1"
                                   class="form-check-input"
                                   id="is_active"
                                   {{ old('is_active', '1') ? 'checked' : '' }}>

                            <label class="form-check-label" for="is_active">
                                Active Staff Member
                            </label>
                        </div>
                    </div>

                    <div class="col-12 mt-4">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Save Staff Member
                        </button>

                        <a href="{{ route('admin.staff.index') }}"
                           class="btn btn-secondary">
                            Cancel
                        </a>

                    </div>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
