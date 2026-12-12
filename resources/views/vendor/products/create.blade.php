@extends('layouts.vendor')

@section('title', 'Add New Product')
@section('header_title', 'Create Product')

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

    <form action="{{ route('vendor.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="productForm">
        @csrf

        {{-- Basic Information --}}
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-200 shadow-sm space-y-5">
            <h3 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-box text-emerald-500"></i> Basic Information
            </h3>

            {{-- Product Name --}}
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Product Title <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="e.g. Wireless Noise-Cancelling Headphones"
                       class="w-full text-sm rounded-xl border @error('name') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">
                @error('name')<p class="text-xs text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>@enderror
            </div>

            {{-- Category + SKU --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Category <span class="text-red-500">*</span></label>
                    <select name="category_id" required
                            class="w-full text-sm rounded-xl border @error('category_id') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @foreach($cat->children as $child)
                                <option value="{{ $child->id }}" {{ old('category_id') == $child->id ? 'selected' : '' }}>
                                    &nbsp;&nbsp;↳ {{ $child->name }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                    @error('category_id')<p class="text-xs text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">SKU <span class="text-gray-400 font-normal">(auto-generated if blank)</span></label>
                    <input type="text" name="sku" value="{{ old('sku') }}"
                           placeholder="e.g. WH-1000XM5"
                           class="w-full text-sm rounded-xl border @error('sku') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">
                    @error('sku')<p class="text-xs text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Price + Compare Price + Stock --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Price (₹) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 font-bold text-sm">₹</span>
                        <input type="number" step="0.01" name="price" value="{{ old('price') }}" required
                               placeholder="499.00" min="0.01"
                               class="w-full pl-7 text-sm rounded-xl border @error('price') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">
                    </div>
                    @error('price')<p class="text-xs text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Compare Price (₹) <span class="text-gray-400 font-normal">(original / MRP)</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 font-bold text-sm">₹</span>
                        <input type="number" step="0.01" name="compare_price" value="{{ old('compare_price') }}"
                               placeholder="699.00"
                               class="w-full pl-7 text-sm rounded-xl border @error('compare_price') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">
                    </div>
                    @error('compare_price')<p class="text-xs text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Stock Quantity <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', 50) }}" required min="0"
                           class="w-full text-sm rounded-xl border @error('stock') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">
                    @error('stock')<p class="text-xs text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Short Description --}}
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Short Description <span class="text-gray-400 font-normal">(max 500 chars)</span></label>
                <textarea name="short_description" rows="2" maxlength="500"
                          placeholder="Brief summary shown on product cards..."
                          class="w-full text-sm rounded-xl border @error('short_description') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">{{ old('short_description') }}</textarea>
                @error('short_description')<p class="text-xs text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>@enderror
            </div>

            {{-- Full Description --}}
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Full Description</label>
                <textarea name="description" rows="5"
                          placeholder="Detailed specifications, materials, warranty info, etc."
                          class="w-full text-sm rounded-xl border @error('description') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">{{ old('description') }}</textarea>
                @error('description')<p class="text-xs text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Media & Visibility --}}
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-200 shadow-sm space-y-5">
            <h3 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-image text-emerald-500"></i> Product Image
            </h3>

            {{-- Image URL error --}}
            @error('image_url')
                <div class="bg-red-50 border border-red-200 rounded-xl p-3 text-xs text-red-700 flex items-start gap-2">
                    <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0"></i>
                    <span>{{ $message }}</span>
                </div>
            @enderror

            {{-- Image tip box --}}
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-800">
                <p class="font-bold mb-1"><i class="fa-solid fa-lightbulb mr-1"></i> How to get a correct image URL:</p>
                <ul class="list-disc list-inside space-y-0.5 text-amber-700">
                    <li>Go to Google Images → click the image you want</li>
                    <li><strong>Right-click the image</strong> → select <strong>"Copy image address"</strong></li>
                    <li>Paste that URL here — it must end in <code class="bg-amber-100 px-1 rounded">.jpg</code>, <code class="bg-amber-100 px-1 rounded">.png</code>, or <code class="bg-amber-100 px-1 rounded">.webp</code></li>
                    <li class="text-red-600 font-semibold">❌ Do NOT paste a Google search page URL or imgres URL</li>
                </ul>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
                {{-- File Upload --}}
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Upload Image File</label>
                    <input type="file" name="featured_image" accept="image/jpeg,image/png,image/jpg,image/webp"
                           id="imageFile"
                           class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer">
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG, WEBP — max 2MB</p>
                    @error('featured_image')<p class="text-xs text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>@enderror
                </div>

                {{-- Image URL --}}
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Or Paste Direct Image URL</label>
                    <input type="url" name="image_url" value="{{ old('image_url') }}"
                           id="imageUrl"
                           placeholder="https://example.com/product-image.jpg"
                           class="w-full text-sm rounded-xl border @error('image_url') border-red-400 bg-red-50 @else border-gray-300 @enderror py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">
                    <p class="text-xs text-gray-400 mt-1">Must be a direct link ending in .jpg / .png / .webp</p>
                </div>
            </div>

            {{-- Live Preview --}}
            <div id="imagePreviewContainer" class="{{ old('image_url') ? '' : 'hidden' }} mt-2">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Image Preview</p>
                <img id="imagePreview"
                     src="{{ old('image_url', '') }}"
                     alt="Preview"
                     referrerpolicy="no-referrer"
                     class="w-32 h-32 rounded-xl object-cover border-2 border-emerald-200 shadow-sm">
            </div>

            {{-- Status + Featured --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-gray-100">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Listing Status</label>
                    <select name="status" class="w-full text-sm rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                        <option value="active"  {{ old('status', 'active') === 'active'   ? 'selected' : '' }}>✅ Active — Publicly Visible</option>
                        <option value="draft"   {{ old('status') === 'draft'              ? 'selected' : '' }}>📝 Draft — Hidden</option>
                        <option value="inactive"{{ old('status') === 'inactive'           ? 'selected' : '' }}>⏸ Inactive — Temporarily Off</option>
                    </select>
                </div>
                <div class="flex items-center pt-5">
                    <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                        <span>⭐ Mark as Featured Product</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Buttons --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('vendor.products.index') }}"
               class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-sm transition">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm shadow-md transition flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Publish Product
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const urlInput    = document.getElementById('imageUrl');
    const fileInput   = document.getElementById('imageFile');
    const previewImg  = document.getElementById('imagePreview');
    const previewBox  = document.getElementById('imagePreviewContainer');

    // Live URL preview
    function updateUrlPreview() {
        let val = urlInput.value.trim();
        // If Google imgres URL pasted, automatically extract the direct image URL!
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
            previewImg.onerror = function () {
                // Keep preview box visible if user is still typing, hide only if genuinely invalid
            };
        } else {
            previewBox.classList.add('hidden');
        }
    }

    urlInput.addEventListener('input', updateUrlPreview);
    urlInput.addEventListener('paste', function () {
        setTimeout(updateUrlPreview, 50);
    });

    // File upload preview
    fileInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewBox.classList.remove('hidden');
                urlInput.value = '';   // clear URL field if file is chosen
            };
            reader.readAsDataURL(file);
        }
    });

    // Block Google imgres URLs with live warning
    urlInput.addEventListener('blur', function () {
        const val = this.value.trim();
        if (val && (val.includes('google.com/imgres') || val.includes('google.com/search'))) {
            this.classList.add('border-red-400', 'bg-red-50');
            const warn = document.getElementById('urlWarning');
            if (warn) warn.remove();
            const msg = document.createElement('p');
            msg.id = 'urlWarning';
            msg.className = 'text-xs text-red-600 mt-1 font-semibold';
            msg.innerHTML = '<i class="fa-solid fa-triangle-exclamation mr-1"></i>This is a Google search URL, not a direct image link. Right-click the image on Google → "Copy image address" instead.';
            this.parentNode.appendChild(msg);
        } else {
            this.classList.remove('border-red-400', 'bg-red-50');
            const warn = document.getElementById('urlWarning');
            if (warn) warn.remove();
        }
    });
});
</script>
@endsection
