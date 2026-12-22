<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    // List records in the admin panel.
    // ?status=pending shows only reviews still waiting for approval.
    public function index(Request $request)
    {
        $status = $request->query('status') === 'pending' ? 'pending' : 'all';
        $records = Testimonial::query()->with('booking:id,reference')
            ->when($status === 'pending', fn ($query) => $query->pending())
            ->orderByDesc('id')->paginate(15)->withQueryString();
        $pendingCount = Testimonial::pending()->count();

        return view('admin.testimonials.index', compact('records', 'status', 'pendingCount'));
    }

    // Display a blank form.
    public function create()
    {
        $record = new Testimonial;

        return view('admin.testimonials.form', compact('record'));
    }

    // Save a new record after validation.
    public function store(Request $request)
    {
        return $this->save($request, new Testimonial);
    }

    // Display the selected record for editing.
    public function edit(Testimonial $record)
    {
        return view('admin.testimonials.form', compact('record'));
    }

    // Update an existing record.
    public function update(Request $request, Testimonial $record)
    {
        return $this->save($request, $record);
    }

    // Validate and save only the allowed fields.
    private function save(Request $request, Testimonial $record)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'rating' => 'required|integer|between:1,5',
            'message' => 'required|string|max:2000',
            'is_approved' => 'required|boolean',
            'sort_order' => 'required|integer|min:0|max:100000',
        ]);
        $action = $record->exists ? 'updated' : 'created';
        $record->fill($data)->save();
        app(ActivityLogger::class)->log($action, $record);

        return redirect()->route('admin.testimonials.index')->with('success', 'Record saved.');
    }

    // Delete the selected record.
    public function destroy(Testimonial $record)
    {
        app(ActivityLogger::class)->log('deleted', $record);
        $record->delete();

        return redirect()->route('admin.testimonials.index')->with('success', 'Record deleted.');
    }
}
