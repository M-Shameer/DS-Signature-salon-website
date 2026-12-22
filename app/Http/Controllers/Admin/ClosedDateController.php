<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClosedDate;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ClosedDateController extends Controller
{
    // List records in the admin panel.
    public function index()
    {
        $records = ClosedDate::query()->orderBy('id')->paginate(15);

        return view('admin.closed-dates.index', compact('records'));
    }

    // Display a blank form.
    public function create()
    {
        $record = new ClosedDate;

        return view('admin.closed-dates.form', compact('record'));
    }

    // Save a new record after validation.
    public function store(Request $request)
    {
        return $this->save($request, new ClosedDate);
    }

    // Display the selected record for editing.
    public function edit(ClosedDate $record)
    {
        return view('admin.closed-dates.form', compact('record'));
    }

    // Update an existing record.
    public function update(Request $request, ClosedDate $record)
    {
        return $this->save($request, $record);
    }

    // Validate and save only the allowed fields.
    private function save(Request $request, ClosedDate $record)
    {
        $data = $request->validate([
            'date' => 'required|date_format:Y-m-d',
            'start_time' => 'nullable|date_format:H:i|required_with:end_time',
            'end_time' => 'nullable|date_format:H:i|required_with:start_time|after:start_time',
            'reason' => 'nullable|string|max:255',
        ]);
        $duplicate = ClosedDate::where('date', $data['date']);
        if ($record->exists) {
            $duplicate->where('id', '!=', $record->id);
        }
        if ($duplicate->exists()) {
            throw ValidationException::withMessages(['date' => 'A record already exists for this selection.']);
        }
        $action = $record->exists ? 'updated' : 'created';
        $record->fill($data)->save();
        app(ActivityLogger::class)->log($action, $record);

        return redirect()->route('admin.closed-dates.index')->with('success', 'Record saved.');
    }

    // Delete the selected record.
    public function destroy(ClosedDate $record)
    {
        app(ActivityLogger::class)->log('deleted', $record);
        $record->delete();

        return redirect()->route('admin.closed-dates.index')->with('success', 'Record deleted.');
    }
}
