<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaffLeave;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Services\ActivityLogger;

class StaffLeaveController extends Controller
{
    // List records in the admin panel.
    public function index()
    {
        $records = StaffLeave::query()->with('staff')->orderBy('id')->paginate(15);
        return view('admin.staff-leaves.index', compact('records'));
    }

    // Display a blank form.
    public function create()
    {
        $record = new StaffLeave;
        return view('admin.staff-leaves.form', ['record' => $record, 'staff' => Staff::active()->orderBy('name')->get()]);
    }

    // Save a new record after validation.
    public function store(Request $request)
    {
        return $this->save($request, new StaffLeave);
    }

    // Display the selected record for editing.
    public function edit(StaffLeave $record)
    {
        return view('admin.staff-leaves.form', ['record' => $record, 'staff' => Staff::active()->orderBy('name')->get()]);
    }

    // Update an existing record.
    public function update(Request $request, StaffLeave $record)
    {
        return $this->save($request, $record);
    }

    // Validate and save only the allowed fields.
    private function save(Request $request, StaffLeave $record)
    {
        $data = $request->validate([
            'staff_id' => 'required|integer|exists:staff,id,deleted_at,NULL',
            'date' => 'required|date_format:Y-m-d',
            'reason' => 'nullable|string|max:255',
        ]);
        $duplicate = StaffLeave::where('date', $data['date'])->where('staff_id', $data['staff_id']);
        if ($record->exists) {
            $duplicate->where('id', '!=', $record->id);
        }
        if ($duplicate->exists()) {
            throw ValidationException::withMessages(['date' => 'A record already exists for this selection.']);
        }
        $action = $record->exists ? 'updated' : 'created';
        $record->fill($data)->save();
        app(ActivityLogger::class)->log($action, $record);
        return redirect()->route('admin.staff-leaves.index')->with('success', 'Record saved.');
    }

    // Delete the selected record.
    public function destroy(StaffLeave $record)
    {
        app(ActivityLogger::class)->log('deleted', $record);
        $record->delete();
        return redirect()->route('admin.staff-leaves.index')->with('success', 'Record deleted.');
    }
}
