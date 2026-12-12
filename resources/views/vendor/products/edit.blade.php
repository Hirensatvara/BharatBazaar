@extends('layouts.vendor')

@section('title', 'Edit ' . $product->name)
@section('header_title', 'Edit Product')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('vendor.products.index') }}" class="text-xs font-bold text-gray-500 hover:text-gray-900 flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to Products</span>
        </a>
    </div>

    {{-- Global Errors --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-2xl p-4">
            <div class="flex items-start gap-3">
                <i class="fa-solid fa-circle-exclamation text-red-500 mt-0.5"></i>
                <div>
                    <p class="text-sm font-bold text-red-700 mb-1">Please fix the following errors:</p>
                    <ul class="list-disc list-inside text-xs text-red-600 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('vendor.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Basic Information --}}
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-200 shadow-sm space-y-5">
            <h3 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-box text-emerald-500"></i> Basic Information
            </h3>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Product Title <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full text-sm rounded-xl border @error('name') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">
                @error('name')<p class="text-xs text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Category <span class="text-red-500">*</span></label>
                    <select name="category_id" required
                            class="w-full text-sm rounded-xl border @error('category_id') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @foreach($cat->children as $child)
                                <option value="{{ $child->id }}" {{ old('category_id', $product->category_id) == $child->id ? 'selected' : '' }}>
                                    &nbsp;&nbsp;↳ {{ $child->name }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                    @error('category_id')<p class="text-xs text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">SKU</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                           class="w-full text-sm rounded-xl border @error('sku') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">
                    @error('sku')<p class="text-xs text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Price (₹) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 font-bold text-sm">₹</span>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required min="0.01"
                               class="w-full pl-7 text-sm rounded-xl border @error('price') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">
                    </div>
                    @error('price')<p class="text-xs text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Compare Price (₹)</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 font-bold text-sm">₹</span>
                        <input type="number" step="0.01" name="compare_price" value="{{ old('compare_price', $product->compare_price) }}"
                               class="w-full pl-7 text-sm rounded-xl border @error('compare_price') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">
                    </div>
                    @error('compare_price')<p class="text-xs text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Stock Quantity <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required min="0"
                           class="w-full text-sm rounded-xl border @error('stock') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">
                    @error('stock')<p class="text-xs text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Short Description <span class="text-gray-400 font-normal">(max 500 chars)</span></label>
                <textarea name="short_description" rows="2" maxlength="500"
                          class="w-full text-sm rounded-xl border @error('short_description') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">{{ old('short_description', $product->short_description) }}</textarea>
                @error('short_description')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Full Description</label>
                <textarea name="description" rows="5"
                          class="w-full text-sm rounded-xl border @error('description') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">{{ old('description', $product->description) }}</textarea>
            </div>
        </div>

        {{-- Media --}}
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-200 shadow-sm space-y-5">
            <h3 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-image text-emerald-500"></i> Product Image
            </h3>

            @error('image_url')
                <div class="bg-red-50 border border-red-200 rounded-xl p-3 text-xs text-red-700 flex items-start gap-2">
                    <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0"></i>
                    <span>{{ $message }}</span>
                </div>
            @enderror

            {{-- Image tip --}}
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-800">
                <p class="font-bold mb-1"><i class="fa-solid fa-lightbulb mr-1"></i> How to get a correct image URL:</p>
                <ul class="list-disc list-inside space-y-0.5 text-amber-700">
                    <li>Go to Google Images → click the image</li>
                    <li><strong>Right-click the image</strong> → <strong>"Copy image address"</strong></li>
                    <li>URL must end in <code class="bg-amber-100 px-1 rounded">.jpg</code>, <code class="bg-amber-100 px-1 rounded">.png</code>, or <code class="bg-amber-100 px-1 rounded">.webp</code></li>
                    <li class="text-red-600 font-semibold">❌ Do NOT paste Google search/imgres page URLs</li>
                </ul>
            </div>

            {{-- Current image --}}
            @if($product->featured_image)
                <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-xl border border-gray-100">
                    <img src="{{ $product->featured_image }}" referrerpolicy="no-referrer" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80';" class="w-20 h-20 rounded-xl object-cover border border-gray-200 shadow-sm" alt="Current image">
                    <div>
                        <p class="text-xs font-bold text-gray-700">Current Image</p>
                        <p class="text-xs text-gray-400 mt-0.5">Upload a new file or paste a new URL to replace it</p>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Upload New Image</label>
                    <input type="file" name="featured_image" accept="image/jpeg,image/png,image/jpg,image/webp"
                           id="imageFile"
                           class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer">
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG, WEBP — max 2MB</p>
                    @error('featured_image')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Or New Direct Image URL</label>
                    <input type="url" name="image_url"
                           value="{{ old('image_url') }}"
                           id="imageUrl"
                           placeholder="https://example.com/image.jpg"
                           class="w-full text-sm rounded-xl border @error('image_url') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">
                    <p class="text-xs text-gray-400 mt-1">Paste a direct .jpg / .png / .webp URL only</p>
                </div>
            </div>

            {{-- New Image Preview --}}
            <div id="imagePreviewContainer" class="hidden mt-2">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">New Image Preview</p>
                <img id="imagePreview" src="" alt="Preview" referrerpolicy="no-referrer" class="w-32 h-32 rounded-xl object-cover border-2 border-emerald-200 shadow-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-gray-100">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Listing Status</label>
                    <select name="status" class="w-full text-sm rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                        <option value="active"   {{ old('status', $product->status) === 'active'   ? 'selected' : '' }}>✅ Active — Publicly Visible</option>
                        <option value="draft"    {{ old('status', $product->status) === 'draft'    ? 'selected' : '' }}>📝 Draft — Hidden</option>
                        <option value="inactive" {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>⏸ Inactive — Temporarily Off</option>
                    </select>
                </div>
                <div class="flex items-center pt-5">
                    <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1"
                               {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                        <span>⭐ Mark as Featured Product</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('vendor.products.index') }}"
               class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-sm transition">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm shadow-md transition flex items-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i> Save Changes
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const urlInput   = document.getElementById('imageUrl');
    const fileInput  = document.getElementById('imageFile');
    const previewImg = document.getElementById('imagePreview');
    const previewBox = document.getElementById('imagePreviewContainer');

    function updateEditUrlPreview() {
        let val = urlInput.value.trim();
        if (val.includes('google.') && val.includes('imgurl=')) {
            try {
                const parsed = new URL(val);
                const direct = parsed.searchParams.get('imgurl');
                if (direct) {
                    val = direct;
                    urlInput.value = direct;
                }
            } catch(e) {}
        }
        if (val.length > 5) {
            previewImg.src = val;
            previewBox.classList.remove('hidden');
        } else {
            previewBox.classList.add('hidden');
        }
    }

    urlInput.addEventListener('input', updateEditUrlPreview);
    urlInput.addEventListener('paste', function () {
        setTimeout(updateEditUrlPreview, 50);
    });

    fileInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                previewImg.src = e.target.result;
                previewBox.classList.remove('hidden');
                urlInput.value = '';
            };
            reader.readAsDataURL(file);
        }
    });

    urlInput.addEventListener('blur', function () {
        const val = this.value.trim();
        const warn = document.getElementById('urlWarning');
        if (val && (val.includes('google.com/imgres') || val.includes('google.com/search'))) {
            this.classList.add('border-red-400', 'bg-red-50');
            if (!warn) {
                const msg = document.createElement('p');
                msg.id = 'urlWarning';
                msg.className = 'text-xs text-red-600 mt-1 font-semibold';
                msg.innerHTML = '<i class="fa-solid fa-triangle-exclamation mr-1"></i>This is a Google search URL. Right-click the image → "Copy image address" instead.';
                this.parentNode.appendChild(msg);
            }
        } else {
            this.classList.remove('border-red-400', 'bg-red-50');
            if (warn) warn.remove();
        }
    });
});
</script>
@endsection
