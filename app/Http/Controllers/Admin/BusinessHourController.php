<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessHour;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Services\ActivityLogger;

class BusinessHourController extends Controller
{
    // List records in the admin panel.
    public function index()
    {
        $records = BusinessHour::query()->orderBy('id')->paginate(15);
        return view('admin.business-hours.index', compact('records'));
    }

    // Display a blank form.
    public function create()
    {
        $record = new BusinessHour;
        return view('admin.business-hours.form', compact('record'));
    }

    // Save a new record after validation.
    public function store(Request $request)
    {
        return $this->save($request, new BusinessHour);
    }

    // Display the selected record for editing.
    public function edit(BusinessHour $record)
    {
        return view('admin.business-hours.form', compact('record'));
    }

    // Update an existing record.
    public function update(Request $request, BusinessHour $record)
    {
        return $this->save($request, $record);
    }

    // Validate and save only the allowed fields.
    private function save(Request $request, BusinessHour $record)
    {
        $data = $request->validate([
            'day_of_week' => 'required|integer|between:0,6',
            'is_open' => 'required|boolean',
            'open_time' => 'nullable|required_if:is_open,1|date_format:H:i',
            'close_time' => 'nullable|required_if:is_open,1|date_format:H:i|after:open_time',
            'break_start' => 'nullable|required_with:break_end|date_format:H:i|after_or_equal:open_time|before:close_time',
            'break_end' => 'nullable|required_with:break_start|date_format:H:i|after:break_start|before_or_equal:close_time',
        ]);
        $duplicate = BusinessHour::where('day_of_week', $data['day_of_week']);
        if ($record->exists) {
            $duplicate->where('id', '!=', $record->id);
        }
        if ($duplicate->exists()) {
            throw ValidationException::withMessages(['day_of_week' => 'A record already exists for this selection.']);
        }
        if (!$data['is_open']) {
            $data['open_time'] = $data['close_time'] = $data['break_start'] = $data['break_end'] = null;
        }
        $action = $record->exists ? 'updated' : 'created';
        $record->fill($data)->save();
        app(ActivityLogger::class)->log($action, $record);
        return redirect()->route('admin.business-hours.index')->with('success', 'Record saved.');
    }

    // Delete the selected record.
    public function destroy(BusinessHour $record)
    {
        app(ActivityLogger::class)->log('deleted', $record);
        $record->delete();
        return redirect()->route('admin.business-hours.index')->with('success', 'Record deleted.');
    }
}
