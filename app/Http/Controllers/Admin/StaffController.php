<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Staff;
use App\Services\ActivityLogger;
use App\Services\StaffService;
use App\Support\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function __construct(
        private StaffService $staffService
    ) {}

    public function index(Request $request)
    {
        $staff = $this->staffService->getAllStaff(
            $request->only(['search', 'status'])
        );

        return view('admin.staff.index', compact('staff'));
    }

    public function create()
    {
        $services = Service::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.staff.create', compact('services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=6000,max_height=6000'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'role' => ['nullable', 'string', 'max:80'],
            'specialties' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],

            'service_ids' => ['required', 'array', 'min:1'],
            'service_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('services', 'id')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('photo')) {
            $data['photo'] = app(ImageOptimizer::class)->store($request->file('photo'), 'staff');
        }

        $staff = $this->staffService->createStaff($data);
        app(ActivityLogger::class)->log('staff_create', $staff);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff member created successfully.');
    }

    public function edit(Staff $staff)
    {
        $services = Service::where('is_active', true)
            ->orderBy('name')
            ->get();

        $staff->load('services');

        return view('admin.staff.edit', compact('staff', 'services'));
    }

    public function update(Request $request, Staff $staff)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=6000,max_height=6000'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'role' => ['nullable', 'string', 'max:80'],
            'specialties' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],

            'service_ids' => ['required', 'array', 'min:1'],
            'service_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('services', 'id')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('photo')) {

            $data['photo'] = app(ImageOptimizer::class)->store($request->file('photo'), 'staff');
        }

        $oldPhoto = $staff->photo;
        $this->staffService->updateStaff($staff, $data);
        app(ActivityLogger::class)->log('staff_update', $staff);
        if ($request->hasFile('photo') && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff member updated successfully.');
    }

    public function destroy(Staff $staff)
    {
        if ($staff->bookings()->whereDate('booking_date', '>=', today())->whereIn('status', ['pending', 'confirmed'])->exists()) {
            return back()->with('error', 'Reschedule or cancel upcoming appointments before deleting this staff member.');
        }
        $this->staffService->deleteStaff($staff);
        app(ActivityLogger::class)->log('staff_delete', $staff);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff member deleted successfully.');
    }
}
