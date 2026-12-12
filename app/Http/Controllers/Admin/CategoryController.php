<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent')->withCount('products')->paginate(15);
        $parentCategories = Category::whereNull('parent_id')->get();
        return view('admin.categories.index', compact('categories', 'parentCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'parent_id' => 'nullable|exists:categories,id',
            'icon' => 'nullable|string|max:50',
            'image' => 'nullable|url',
            'description' => 'nullable|string|max:500',
            'is_featured' => 'nullable|boolean',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'parent_id' => $request->parent_id,
            'icon' => $request->icon ?? 'tag',
            'image' => $request->image,
            'description' => $request->description,
            'is_featured' => $request->boolean('is_featured'),
            'status' => 'active',
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $parentCategories = Category::whereNull('parent_id')->where('id', '!=', $id)->get();
        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'parent_id' => 'nullable|exists:categories,id|not_in:' . $id,
            'icon' => 'nullable|string|max:50',
            'image' => 'nullable|url',
            'description' => 'nullable|string|max:500',
            'is_featured' => 'nullable|boolean',
            'status' => 'required|in:active,inactive',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'parent_id' => $request->parent_id,
            'icon' => $request->icon ?? $category->icon,
            'image' => $request->image,
            'description' => $request->description,
            'is_featured' => $request->boolean('is_featured'),
            'status' => $request->status,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy($id)
    {
        $category = Category::with('children')->findOrFail($id);
        $categoryName = $category->name;

        // Collect all category IDs (parent + all child subcategories)
        $childIds = $category->children()->pluck('id')->toArray();
        $allCategoryIds = array_merge([$category->id], $childIds);

        // Count products that will be cascade deleted
        $productsCount = \App\Models\Product::whereIn('category_id', $allCategoryIds)->count();
        $subcategoriesCount = count($childIds);

        \Illuminate\Support\Facades\DB::transaction(function () use ($category) {
            $category->delete();
        });

        $msg = "Category '{$categoryName}' deleted successfully.";
        if ($productsCount > 0) {
            $msg .= " Automatically deleted {$productsCount} associated product(s)" .
                    ($subcategoriesCount > 0 ? " across {$subcategoriesCount} subcategor(ies)" : "") .
                    " from both the marketplace and vendor portals.";
        }

        return redirect()->route('admin.categories.index')->with('success', $msg);
    }
}
