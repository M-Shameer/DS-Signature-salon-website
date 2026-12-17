<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    protected CategoryService $categoryService;

public function edit(\App\Models\Category $category)
{
    return view('admin.categories.edit', compact('category'));
}

public function update(
    Request $request,
    \App\Models\Category $category
) {
    $validated = $request->validate([
        'name' => [
            'required',
            'string',
            'max:100',
            \Illuminate\Validation\Rule::unique('categories', 'name')
                ->ignore($category->id),
        ],
        'description' => ['nullable', 'string', 'max:1000'],
            // Bootstrap Icons name only, e.g. scissors
            'icon' => ['nullable', 'string', 'max:50', 'regex:/^[a-z0-9-]+$/'],
        'sort_order' => ['nullable', 'integer', 'min:0'],
        'is_active' => ['nullable', 'boolean'],
    ]);

    $validated['is_active'] = $request->boolean('is_active');

    $this->categoryService->updateCategory($category, $validated);
        app(\App\Services\ActivityLogger::class)->log('category_update', $category);

    return redirect()
        ->route('admin.categories.index')
        ->with('success', 'Category updated successfully.');
}


    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index(Request $request)
    {
        $search = $request->input('search');

        $categories = $this->categoryService
            ->getAllCategories($search);

        return view('admin.categories.index', compact('categories', 'search'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name'),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            // Bootstrap Icons name only, e.g. scissors
            'icon' => ['nullable', 'string', 'max:50', 'regex:/^[a-z0-9-]+$/'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $category = $this->categoryService->createCategory($validated);
        app(\App\Services\ActivityLogger::class)->log('category_create', $category);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function destroy(\App\Models\Category $category)
{
    $deleted = $this->categoryService->deleteCategory($category);

    if (!$deleted) {
        return redirect()
            ->route('admin.categories.index')
            ->with('error', 'This category cannot be deleted because it has services assigned to it.');
    }

    app(\App\Services\ActivityLogger::class)->log('category_deleted', $category);
    return redirect()
        ->route('admin.categories.index')
        ->with('success', 'Category deleted successfully.');
}

}
