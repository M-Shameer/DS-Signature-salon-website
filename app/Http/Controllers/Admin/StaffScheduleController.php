<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaffSchedule;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Services\ActivityLogger;

class StaffScheduleController extends Controller
{
    // List records in the admin panel.
    public function index()
    {
        $records = StaffSchedule::query()->with('staff')->orderBy('id')->paginate(15);
        return view('admin.staff-schedules.index', compact('records'));
    }

    // Display a blank form.
    public function create()
    {
        $record = new StaffSchedule;
        return view('admin.staff-schedules.form', ['record' => $record, 'staff' => Staff::active()->orderBy('name')->get()]);
    }

    // Save a new record after validation.
    public function store(Request $request)
    {
        return $this->save($request, new StaffSchedule);
    }

    // Display the selected record for editing.
    public function edit(StaffSchedule $record)
    {
        return view('admin.staff-schedules.form', ['record' => $record, 'staff' => Staff::active()->orderBy('name')->get()]);
    }

    // Update an existing record.
    public function update(Request $request, StaffSchedule $record)
    {
        return $this->save($request, $record);
    }

    // Validate and save only the allowed fields.
    private function save(Request $request, StaffSchedule $record)
    {
        $data = $request->validate([
            'staff_id' => 'required|integer|exists:staff,id,deleted_at,NULL',
            'day_of_week' => 'required|integer|between:0,6',
            'is_working' => 'required|boolean',
            'start_time' => 'nullable|required_if:is_working,1|date_format:H:i',
            'end_time' => 'nullable|required_if:is_working,1|date_format:H:i|after:start_time',
        ]);
        $duplicate = StaffSchedule::where('day_of_week', $data['day_of_week'])->where('staff_id', $data['staff_id']);
        if ($record->exists) {
            $duplicate->where('id', '!=', $record->id);
        }
        if ($duplicate->exists()) {
            throw ValidationException::withMessages(['day_of_week' => 'A record already exists for this selection.']);
        }
        if (!$data['is_working']) {
            $data['start_time'] = $data['end_time'] = null;
        }
        $action = $record->exists ? 'updated' : 'created';
        $record->fill($data)->save();
        app(ActivityLogger::class)->log($action, $record);
        return redirect()->route('admin.staff-schedules.index')->with('success', 'Record saved.');
    }

    // Delete the selected record.
    public function destroy(StaffSchedule $record)
    {
        app(ActivityLogger::class)->log('deleted', $record);
        $record->delete();
        return redirect()->route('admin.staff-schedules.index')->with('success', 'Record deleted.');
    }
}
