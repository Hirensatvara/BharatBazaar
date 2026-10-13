@extends('layouts.vendor')

@section('title', 'Shop Settings')
@section('header_title', 'Vendor Shop Profile')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Customize Your Public Store</h2>
            <p class="text-xs text-gray-500">Configure your storefront appearance, bio, and business contact</p>
        </div>
        <a href="{{ route('vendor.store', $vendor->slug) }}" target="_blank" class="px-4 py-2 bg-white hover:bg-gray-50 text-emerald-700 border border-emerald-300 font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
            <span>Preview Storefront</span>
        </a>
    </div>

    <form action="{{ route('vendor.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-200 shadow-xs space-y-6">
            <h3 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3">Store Information</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Store / Brand Name *</label>
                    <input type="text" name="store_name" value="{{ old('store_name', $vendor->store_name) }}" required class="w-full text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none font-bold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Store Contact Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $vendor->phone) }}" class="w-full text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Store Address / City</label>
                <input type="text" name="address" value="{{ old('address', $vendor->address) }}" placeholder="e.g. 742 Evergreen Terrace, Springfield" class="w-full text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Store Bio & Description</label>
                <textarea name="description" rows="3" class="w-full text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none">{{ old('description', $vendor->description) }}</textarea>
            </div>
        </div>

        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-200 shadow-xs space-y-6">
            <h3 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3">Branding Assets</h3>

            <!-- Logo -->
            <div class="space-y-3">
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Store Logo</label>
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-emerald-600 text-white flex items-center justify-center font-bold text-xl overflow-hidden shrink-0 border border-gray-200">
                        @if($vendor->logo)
                            <img src="{{ $vendor->logo }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($vendor->store_name, 0, 1)) }}
                        @endif
                    </div>
                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="file" name="logo" accept="image/*" class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700">
                        <input type="url" name="logo_url" value="{{ old('logo_url', $vendor->logo) }}" placeholder="Or paste Logo Image URL" class="w-full text-xs rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- Banner -->
            <div class="space-y-3 pt-4 border-t border-gray-100">
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Storefront Hero Banner</label>
                @if($vendor->banner)
                    <div class="h-28 w-full rounded-2xl bg-cover bg-center border border-gray-200" style="background-image: url('{{ $vendor->banner }}')"></div>
                @endif
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="file" name="banner" accept="image/*" class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700">
                    <input type="url" name="banner_url" value="{{ old('banner_url', $vendor->banner) }}" placeholder="Or paste Banner Image URL" class="w-full text-xs rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-md transition">
                Save Store Settings
            </button>
        </div>
    </form>
</div>
@endsection
