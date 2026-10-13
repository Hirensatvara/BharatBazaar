@extends('layouts.admin')

@section('title', 'Edit Category - ' . $category->name)
@section('header_title', 'Edit Category')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.categories.index') }}" class="text-xs font-bold text-gray-500 hover:text-gray-900 flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to Categories</span>
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-200 shadow-xs space-y-4">
        <h3 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3">Edit Category Details</h3>

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Category Name *</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-bold">
            </div>

            <div>
                <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Parent Category</label>
                <select name="parent_id" class="w-full rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none bg-white">
                    <option value="">None (Top Level Root)</option>
                    @foreach($parentCategories as $pCat)
                        <option value="{{ $pCat->id }}" {{ old('parent_id', $category->parent_id) == $pCat->id ? 'selected' : '' }}>
                            {{ $pCat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">FontAwesome Icon Class</label>
                <input type="text" name="icon" value="{{ old('icon', $category->icon) }}" class="w-full rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-mono">
            </div>

            <div>
                <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Image URL</label>
                <input type="url" name="image" value="{{ old('image', $category->image) }}" class="w-full rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
            </div>

            <div>
                <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 pt-2">
                <div>
                    <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Status</label>
                    <select name="status" class="w-full rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none bg-white font-bold">
                        <option value="active" {{ old('status', $category->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $category->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="flex items-center pt-5">
                    <label class="flex items-center font-bold text-gray-700 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $category->is_featured) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 mr-2">
                        Featured on Home
                    </label>
                </div>
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-xl font-bold hover:bg-gray-200">
                    Cancel
                </a>
                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-xs">
                    Update Category
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
