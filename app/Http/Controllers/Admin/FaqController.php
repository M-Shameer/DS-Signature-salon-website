<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Services\ActivityLogger;

class FaqController extends Controller
{
    // List records in the admin panel.
    public function index()
    {
        $records = Faq::query()->orderBy('id')->paginate(15);
        return view('admin.faqs.index', compact('records'));
    }

    // Display a blank form.
    public function create()
    {
        $record = new Faq;
        return view('admin.faqs.form', compact('record'));
    }

    // Save a new record after validation.
    public function store(Request $request)
    {
        return $this->save($request, new Faq);
    }

    // Display the selected record for editing.
    public function edit(Faq $record)
    {
        return view('admin.faqs.form', compact('record'));
    }

    // Update an existing record.
    public function update(Request $request, Faq $record)
    {
        return $this->save($request, $record);
    }

    // Validate and save only the allowed fields.
    private function save(Request $request, Faq $record)
    {
        $data = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:5000',
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
        ]);
        $action = $record->exists ? 'updated' : 'created';
        $record->fill($data)->save();
        app(ActivityLogger::class)->log($action, $record);
        return redirect()->route('admin.faqs.index')->with('success', 'Record saved.');
    }

    // Delete the selected record.
    public function destroy(Faq $record)
    {
        app(ActivityLogger::class)->log('deleted', $record);
        $record->delete();
        return redirect()->route('admin.faqs.index')->with('success', 'Record deleted.');
    }
}
