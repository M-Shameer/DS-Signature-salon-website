<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\GalleryImage;
use App\Services\ActivityLogger;
use App\Support\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class GalleryImageController extends Controller
{
    // List records in the admin panel.
    public function index()
    {
        $records = GalleryImage::query()->orderBy('id')->paginate(15);

        return view('admin.gallery.index', compact('records'));
    }

    // Display a blank form.
    public function create()
    {
        $record = new GalleryImage;
        $categories = Category::orderBy('sort_order')->orderBy('name')->get(['name', 'slug']);

        return view('admin.gallery.form', compact('record', 'categories'));
    }

    // Save a new record after validation.
    public function store(Request $request)
    {
        return $this->save($request, new GalleryImage);
    }

    // Display the selected record for editing.
    public function edit(GalleryImage $record)
    {
        $categories = Category::orderBy('sort_order')->orderBy('name')->get(['name', 'slug']);

        return view('admin.gallery.form', compact('record', 'categories'));
    }

    // Update an existing record.
    public function update(Request $request, GalleryImage $record)
    {
        return $this->save($request, $record);
    }

    // Validate and save only the allowed fields.
    private function save(Request $request, GalleryImage $record)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            // Stores a category slug, so the website gallery filter can match it.
            'category' => ['nullable', 'string', Rule::exists('categories', 'slug')],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120|dimensions:max_width=6000,max_height=6000',
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
        ]);
        if (! $record->exists && ! $request->hasFile('image')) {
            throw ValidationException::withMessages(['image' => 'Please choose an image.']);
        }
        $action = $record->exists ? 'updated' : 'created';
        $previous = $record->image;
        $newImage = null;
        if ($request->hasFile('image')) {
            $newImage = app(ImageOptimizer::class)->store($request->file('image'), 'gallery');
            $data['image'] = $newImage;
        } else {
            unset($data['image']);
        }
        try {
            $record->fill($data)->save();
        } catch (\Throwable $e) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }
            throw $e;
        }
        if ($newImage && $previous) {
            Storage::disk('public')->delete($previous);
        }
        app(ActivityLogger::class)->log($action, $record);

        return redirect()->route('admin.gallery.index')->with('success', 'Record saved.');
    }

    // Delete the selected record.
    public function destroy(GalleryImage $record)
    {
        app(ActivityLogger::class)->log('deleted', $record);
        $path = $record->image;
        $record->delete();
        if ($path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()->route('admin.gallery.index')->with('success', 'Record deleted.');
    }
}
