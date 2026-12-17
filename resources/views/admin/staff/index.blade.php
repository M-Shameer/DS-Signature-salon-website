@extends('layouts.admin')

@section('title', 'Staff')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Staff Management</h2>
            <p class="text-muted mb-0">Manage your salon team members.</p>
        </div>

        <a href="{{ route('admin.staff.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Staff
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Search and Filter --}}
    <div class="card mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('admin.staff.index') }}">
                <div class="row g-3">

                    <div class="col-md-5">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by name, email or phone"
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-md-4">
                        <select name="status" class="form-select">
                            <option value="">All Staff</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Filter
                        </button>

                        <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- Staff Table --}}
    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Assigned Services</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($staff as $member)

                        <tr>
                            <td>{{ $staff->firstItem() + $loop->index }}</td>

                            <td>
                                @if($member->photo)
                                    <img
                                        src="{{ asset('storage/' . $member->photo) }}"
                                        alt="{{ $member->name }}"
                                        width="45"
                                        height="45"
                                        class="rounded-circle"
                                    >
                                @else
                                    <i class="bi bi-person-circle fs-2 text-secondary"></i>
                                @endif
                            </td>

                            <td>
                                <strong>{{ $member->name }}</strong>
                            </td>

                            <td>{{ $member->email ?? '—' }}</td>

                            <td>{{ $member->phone ?? '—' }}</td>

                            <td>
                                @forelse($member->services as $service)
                                    <span class="badge bg-light text-dark">
                                        {{ $service->name }}
                                    </span>
                                @empty
                                    <span class="text-muted">No services</span>
                                @endforelse
                            </td>

                            <td>
                                @if($member->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a
                                        href="{{ route('admin.staff.edit', $member) }}"
                                        class="btn btn-sm btn-warning"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form
                                        action="{{ route('admin.staff.destroy', $member) }}"
                                        method="POST"
                                        data-form-confirm="Are you sure you want to delete this staff member?"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No staff members found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            {{ $staff->links('pagination::bootstrap-5') }}

        </div>
    </div>

</div>

@endsection
