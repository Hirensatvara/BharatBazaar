@extends('layouts.admin')

@section('title', 'Category Management')
@section('header_title', 'Marketplace Categories')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Categories & Taxonomy</h2>
            <p class="text-xs text-gray-500">Organize products into hierarchical departments and collections</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Categories Table (8 cols) -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 text-gray-500 font-bold uppercase tracking-wider border-b border-gray-200">
                        <tr>
                            <th class="py-3.5 px-4">Category</th>
                            <th class="py-3.5 px-4">Slug</th>
                            <th class="py-3.5 px-4">Parent</th>
                            <th class="py-3.5 px-4">Products</th>
                            <th class="py-3.5 px-4">Featured</th>
                            <th class="py-3.5 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($categories as $cat)
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="py-3.5 px-4 font-bold text-gray-900 flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm shrink-0">
                                        <i class="fa-solid fa-{{ $cat->icon ?? 'tag' }}"></i>
                                    </div>
                                    <span>{{ $cat->name }}</span>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-gray-500">{{ $cat->slug }}</td>
                                <td class="py-3.5 px-4 text-gray-600">{{ $cat->parent->name ?? '—' }}</td>
                                <td class="py-3.5 px-4 font-bold text-indigo-600">{{ $cat->products_count }} items</td>
                                <td class="py-3.5 px-4">
                                    @if($cat->is_featured)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Featured</span>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.categories.edit', $cat->id) }}" class="p-1.5 text-gray-500 hover:text-indigo-600" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('WARNING: Deleting category &quot;{{ $cat->name }}&quot; will permanently delete all {{ $cat->products_count }} product(s) in this category and all its subcategories from both the marketplace and vendor catalogs.\n\nAre you sure you want to proceed?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600" title="Delete">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-100">
                {{ $categories->links() }}
            </div>
        </div>

        <!-- Add Category Form (4 cols) -->
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-gray-200 shadow-xs space-y-4">
            <h3 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-folder-plus text-indigo-600"></i>
                <span>Add New Category</span>
            </h3>

            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Category Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Consumer Electronics" class="w-full rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                </div>

                <div>
                    <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Parent Category</label>
                    <select name="parent_id" class="w-full rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none bg-white">
                        <option value="">None (Top Level Root)</option>
                        @foreach($parentCategories as $pCat)
                            <option value="{{ $pCat->id }}">{{ $pCat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">FontAwesome Icon Class</label>
                    <input type="text" name="icon" value="{{ old('icon', 'tag') }}" placeholder="e.g. laptop, shirt, house, dumbbell" class="w-full rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-mono">
                </div>

                <div>
                    <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Category Image URL (Optional)</label>
                    <input type="url" name="image" value="{{ old('image') }}" placeholder="https://..." class="w-full rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                </div>

                <div>
                    <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="flex items-center font-bold text-gray-700 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 mr-2">
                        Display on Homepage Category Grid
                    </label>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-xs transition">
                    Create Category
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
