<?php

namespace App\Services;

use App\Models\Category;
class CategoryService
{

public function deleteCategory(Category $category): bool
{
    if ($category->services()->withTrashed()->exists()) {
        return false;
    }

    return (bool) $category->delete();
}

public function updateCategory(Category $category, array $data): Category
{
    $baseSlug = \Illuminate\Support\Str::slug($data['name']);
    $baseSlug = $baseSlug ?: 'category';

    $slug = $baseSlug;
    $counter = 2;

    while (
        Category::where('slug', $slug)
            ->where('id', '!=', $category->id)
            ->exists()
    ) {
        $slug = $baseSlug . '-' . $counter;
        $counter++;
    }

    $category->update([
        'name' => $data['name'],
        'slug' => $slug,
        'description' => $data['description'] ?? null,
        'icon' => $data['icon'] ?? null,
        'sort_order' => $data['sort_order'] ?? 0,
        'is_active' => $data['is_active'] ?? false,
    ]);

    return $category;
}

    public function getAllCategories(?string $search = null)
    {
        return Category::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();
    }

public function createCategory(array $data): Category
{
    $baseSlug = \Illuminate\Support\Str::slug($data['name']);
    $baseSlug = $baseSlug ?: 'category';

    $slug = $baseSlug;
    $counter = 2;

    while (Category::where('slug', $slug)->exists()) {
        $slug = $baseSlug . '-' . $counter;
        $counter++;
    }

    return Category::create([
        'name' => $data['name'],
        'slug' => $slug,
        'description' => $data['description'] ?? null,
        'icon' => $data['icon'] ?? null,
        'sort_order' => $data['sort_order'] ?? 0,
        'is_active' => $data['is_active'] ?? false,
    ]);
}

}
