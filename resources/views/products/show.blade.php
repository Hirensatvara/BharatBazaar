@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ currentImage: '{{ $product->featured_image }}', qty: 1 }">
    <!-- Breadcrumb -->
    <div class="flex items-center text-xs text-gray-500 gap-2 mb-6">
        <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <a href="{{ route('products.index') }}" class="hover:text-indigo-600">Products</a>
        @if($product->category)
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-indigo-600">{{ $product->category->name }}</a>
        @endif
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <span class="text-gray-800 font-semibold truncate">{{ $product->name }}</span>
    </div>

    <!-- Product Overview Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 bg-white p-6 sm:p-8 rounded-3xl border border-gray-200 shadow-sm">
        <!-- Image Gallery (5 cols) -->
        <div class="lg:col-span-5 space-y-4">
            <div class="aspect-square bg-gray-50 rounded-2xl overflow-hidden border border-gray-100 flex items-center justify-center relative">
                <img :src="currentImage" alt="{{ $product->name }}" referrerpolicy="no-referrer" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80';" class="w-full h-full object-cover">
                @if($product->discount_percent)
                    <span class="absolute top-4 left-4 bg-red-600 text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-md">
                        -{{ $product->discount_percent }}% OFF
                    </span>
                @endif
            </div>

            @if($product->gallery_images && count($product->gallery_images) > 0)
                <div class="flex gap-3 overflow-x-auto pb-2">
                    <button type="button" @click="currentImage = '{{ $product->featured_image }}'" class="w-16 h-16 rounded-xl border-2 overflow-hidden shrink-0" :class="currentImage === '{{ $product->featured_image }}' ? 'border-indigo-600' : 'border-gray-200'">
                        <img src="{{ $product->featured_image }}" referrerpolicy="no-referrer" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80';" class="w-full h-full object-cover">
                    </button>
                    @foreach($product->gallery_images as $img)
                        <button type="button" @click="currentImage = '{{ $img }}'" class="w-16 h-16 rounded-xl border-2 overflow-hidden shrink-0" :class="currentImage === '{{ $img }}' ? 'border-indigo-600' : 'border-gray-200'">
                            <img src="{{ $img }}" referrerpolicy="no-referrer" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80';" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Product Specs & Purchase (7 cols) -->
        <div class="lg:col-span-7 flex flex-col justify-between space-y-6">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    @if($product->category)
                        <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider bg-indigo-50 px-2.5 py-1 rounded-md">
                            {{ $product->category->name }}
                        </span>
                    @endif
                    <span class="text-xs text-gray-400 font-mono">SKU: {{ $product->sku ?? 'N/A' }}</span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-black text-gray-900 leading-tight">
                    {{ $product->name }}
                </h1>

                <!-- Rating & Reviews -->
                <div class="flex items-center gap-3 text-xs">
                    <div class="flex text-amber-400">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                    <span class="font-bold text-gray-800">4.8</span>
                    <span class="text-gray-400">(24 customer reviews)</span>
                </div>

                <!-- Price Block -->
                <div class="flex items-baseline gap-3 pt-2">
                    <span class="text-3xl sm:text-4xl font-black text-gray-900 font-mono">
                        ₹{{ number_format($product->price, 2) }}
                    </span>
                    @if($product->compare_price)
                        <span class="text-lg text-gray-400 line-through font-mono">
                            ₹{{ number_format($product->compare_price, 2) }}
                        </span>
                        <span class="text-xs text-emerald-600 font-bold">
                            Save ₹{{ number_format($product->compare_price - $product->price, 2) }}
                        </span>
                    @endif
                </div>

                <!-- Short Description -->
                <p class="text-sm text-gray-600 leading-relaxed pt-2">
                    {{ $product->short_description ?? 'High-quality merchandise inspected and guaranteed by our marketplace vendors.' }}
                </p>

                <!-- Stock Status -->
                <div class="pt-2">
                    @if($product->stock > 0)
                        <div class="inline-flex items-center gap-2 text-xs font-semibold text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-full border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            @if($product->canViewStockDetails())
                                <span>In Stock ({{ $product->stock }} units ready to ship)</span>
                            @else
                                <span>In Stock</span>
                            @endif
                        </div>
                    @else
                        <div class="inline-flex items-center gap-2 text-xs font-semibold text-red-700 bg-red-50 px-3 py-1.5 rounded-full border border-red-200">
                            <i class="fa-solid fa-circle-xmark"></i>
                            <span>Currently Out of Stock</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Add to Cart Form -->
            <div class="border-t border-gray-100 pt-6 space-y-4">
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    
                    <div class="flex flex-col sm:flex-row gap-4 items-stretch sm:items-center">
                        <!-- Quantity Counter -->
                        <div class="flex items-center border border-gray-300 rounded-xl overflow-hidden bg-gray-50 shrink-0 w-36">
                            <button type="button" @click="if(qty > 1) qty--" class="w-10 h-12 flex items-center justify-center text-gray-600 hover:bg-gray-200 text-sm font-bold transition">
                                -
                            </button>
                            <input type="number" name="quantity" x-model="qty" min="1" max="{{ $product->stock }}" class="w-16 h-12 text-center bg-white border-x border-gray-300 text-sm font-bold font-mono focus:outline-none">
                            <button type="button" @click="if(qty < {{ $product->stock }}) qty++" class="w-10 h-12 flex items-center justify-center text-gray-600 hover:bg-gray-200 text-sm font-bold transition">
                                +
                            </button>
                        </div>

                        <!-- Add Button -->
                        <button type="submit" {{ $product->stock <= 0 ? 'disabled' : '' }} class="flex-1 py-3.5 px-6 {{ $product->stock > 0 ? 'bg-indigo-600 hover:bg-indigo-700 shadow-indigo-200 shadow-md' : 'bg-gray-200 text-gray-400 cursor-not-allowed' }} text-white font-bold text-sm rounded-xl transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-cart-shopping"></i>
                            <span>{{ $product->stock > 0 ? 'Add to Cart' : 'Currently Unavailable' }}</span>
                        </button>
                    </div>
                </form>

                <!-- 7-Day Replacement Policy & Buyer Trust Banner -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 rounded-2xl bg-indigo-50/50 border border-indigo-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-rotate-left text-sm"></i>
                        </div>
                        <div>
                            <h5 class="text-xs font-bold text-gray-900">7-Day Replacement</h5>
                            <p class="text-[10px] text-gray-500">Eligible within 7 days of delivery</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-truck-fast text-sm"></i>
                        </div>
                        <div>
                            <h5 class="text-xs font-bold text-gray-900">Pan-India Delivery</h5>
                            <p class="text-[10px] text-gray-500">Speedy & tracked seller delivery</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-shield-halved text-sm"></i>
                        </div>
                        <div>
                            <h5 class="text-xs font-bold text-gray-900">BharatBazaar Assured</h5>
                            <p class="text-[10px] text-gray-500">100% verified genuine products</p>
                        </div>
                    </div>
                </div>

                <!-- Vendor Seller Box -->
                @if($product->vendor)
                    <div class="mt-6 p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-lg shadow-sm shrink-0">
                                {{ strtoupper(substr($product->vendor->store_name, 0, 1)) }}
                            </div>
                            <div>
                                <span class="text-[11px] text-gray-400 font-bold uppercase tracking-wider">Sold & Shipped By</span>
                                <h4 class="text-sm font-bold text-gray-900 flex items-center gap-1.5">
                                    <span>{{ $product->vendor->store_name }}</span>
                                    <i class="fa-solid fa-circle-check text-emerald-600 text-xs" title="Verified Marketplace Vendor"></i>
                                </h4>
                                <p class="text-[11px] text-gray-500">{{ $product->vendor->address ?? 'Verified Marketplace Merchant' }}</p>
                            </div>
                        </div>

                        <a href="{{ route('vendor.store', $product->vendor->slug) }}" class="px-4 py-2 bg-white hover:bg-emerald-50 text-emerald-700 border border-emerald-300 font-bold text-xs rounded-xl shadow-xs transition shrink-0">
                            Visit Store
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Product Description Tab -->
    <div class="mt-12 bg-white p-8 rounded-3xl border border-gray-200">
        <h2 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-4 mb-6">Product Description & Details</h2>
        <div class="prose prose-indigo max-w-none text-sm text-gray-600 leading-relaxed space-y-4">
            {!! nl2br(e($product->description ?? $product->short_description)) !!}
        </div>

        <!-- 7-Day Return & Replacement Policy Notice -->
        <div class="mt-8 p-5 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <h4 class="text-xs font-bold text-gray-900 uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-rotate-left text-emerald-600"></i>
                    <span>BharatBazaar 7-Day Replacement Policy</span>
                </h4>
                <p class="text-xs text-gray-600 leading-relaxed">
                    This item is eligible for replacement within <strong>7 days</strong> of delivery if received damaged, defective, or not as described.
                    <span class="text-red-600 font-semibold block sm:inline mt-0.5">Note: Replacement requests cannot be submitted after 7 days.</span>
                </p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-bold shrink-0">
                <i class="fa-solid fa-circle-check"></i> 7 Days Assured
            </span>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
        <div class="mt-12">
            <h2 class="text-xl font-black text-gray-900 mb-6">You May Also Like</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($relatedProducts as $rel)
                    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-md transition group">
                        <div class="aspect-square bg-gray-50 overflow-hidden">
                            <img src="{{ $rel->featured_image }}" alt="{{ $rel->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                        <div class="p-4 space-y-1">
                            <h4 class="text-xs font-bold text-gray-900 truncate">
                                <a href="{{ route('products.show', $rel->slug) }}" class="hover:text-indigo-600">
                                    {{ $rel->name }}
                                </a>
                            </h4>
                            <div class="text-sm font-black text-gray-900 font-mono">₹{{ number_format($rel->price, 2) }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
