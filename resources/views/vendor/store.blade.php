@extends('layouts.app')

@section('title', $vendor->store_name . ' - Storefront')

@section('content')
<!-- Store Hero Banner -->
<div class="bg-gradient-to-r from-slate-900 to-indigo-950 text-white relative">
    <div class="h-48 sm:h-64 w-full bg-cover bg-center opacity-40" style="background-image: url('{{ $vendor->banner ?? 'https://images.unsplash.com/photo-1557804506-669a67965ba0?w=1600&auto=format&fit=crop&q=80' }}')"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative -mt-16 sm:-mt-20 pb-8">
        <div class="flex flex-col sm:flex-row items-center sm:items-end gap-6 bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/20 shadow-2xl">
            <!-- Store Logo -->
            <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl bg-emerald-600 border-4 border-white shadow-xl flex items-center justify-center text-white text-3xl font-black shrink-0 overflow-hidden">
                @if($vendor->logo)
                    <img src="{{ $vendor->logo }}" alt="{{ $vendor->store_name }}" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr($vendor->store_name, 0, 1)) }}
                @endif
            </div>

            <!-- Store Details -->
            <div class="flex-1 text-center sm:text-left space-y-2">
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                    <h1 class="text-2xl sm:text-3xl font-black text-white">{{ $vendor->store_name }}</h1>
                    <span class="bg-emerald-500/20 text-emerald-300 border border-emerald-400/40 text-[11px] font-bold px-2.5 py-0.5 rounded-full flex items-center gap-1">
                        <i class="fa-solid fa-circle-check text-[10px]"></i> Verified Merchant
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                    {{ $vendor->description ?? 'Welcome to our official marketplace storefront. We offer certified authentic products with prompt dispatch.' }}
                </p>
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-4 text-xs text-slate-400 pt-1">
                    @if($vendor->phone)
                        <span><i class="fa-solid fa-phone mr-1"></i> {{ $vendor->phone }}</span>
                    @endif
                    @if($vendor->address)
                        <span><i class="fa-solid fa-location-dot mr-1"></i> {{ $vendor->address }}</span>
                    @endif
                    <span><i class="fa-solid fa-calendar-days mr-1"></i> Member since {{ $vendor->created_at->format('M Y') }}</span>
                </div>
            </div>

            <!-- Store Stats -->
            <div class="bg-white/10 px-5 py-3 rounded-2xl border border-white/10 text-center shrink-0">
                <span class="block text-2xl font-black text-white font-mono">{{ $products->total() }}</span>
                <span class="text-[11px] text-indigo-200 uppercase tracking-wider font-semibold">Active Items</span>
            </div>
        </div>
    </div>
</div>

<!-- Store Products Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Filter bar -->
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-8 bg-white p-4 rounded-2xl border border-gray-200">
        <form action="{{ route('vendor.store', $vendor->slug) }}" method="GET" class="flex-1 max-w-md w-full relative">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products in this store..." class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-gray-400 text-xs"></i>
        </form>

        <div class="flex items-center gap-3 w-full sm:w-auto">
            @if($vendorCategories->isNotEmpty())
                <div class="flex items-center gap-2 overflow-x-auto text-xs">
                    <a href="{{ route('vendor.store', $vendor->slug) }}" class="px-3 py-1.5 rounded-lg font-bold {{ !request('category') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        All
                    </a>
                    @foreach($vendorCategories as $vcat)
                        <a href="{{ route('vendor.store', ['slug' => $vendor->slug, 'category' => $vcat->slug]) }}" class="px-3 py-1.5 rounded-lg font-bold whitespace-nowrap {{ request('category') === $vcat->slug ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            {{ $vcat->name }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Product Grid -->
    @if($products->isEmpty())
        <div class="bg-white rounded-3xl border border-gray-200 p-12 text-center">
            <i class="fa-solid fa-box-open text-gray-300 text-4xl mb-3"></i>
            <h3 class="text-base font-bold text-gray-900">No products available</h3>
            <p class="text-xs text-gray-500">This store doesn't have any products matching your criteria.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
                <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-lg transition flex flex-col justify-between group">
                    <div>
                        <div class="relative bg-gray-100 aspect-square overflow-hidden">
                            <img src="{{ $product->featured_image }}" alt="{{ $product->name }}" referrerpolicy="no-referrer" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80';" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @if($product->discount_percent)
                                <span class="absolute top-3 left-3 bg-red-600 text-white text-[11px] font-bold px-2 py-0.5 rounded-full shadow-sm">
                                    -{{ $product->discount_percent }}%
                                </span>
                            @endif
                        </div>

                        <div class="p-4 space-y-2">
                            @if($product->category)
                                <span class="text-[11px] font-semibold text-indigo-600 uppercase tracking-wider">{{ $product->category->name }}</span>
                            @endif
                            <h3 class="text-sm font-bold text-gray-900 line-clamp-2 leading-snug">
                                <a href="{{ route('products.show', $product->slug) }}" class="hover:text-indigo-600 transition">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <div class="flex items-baseline gap-2 pt-1">
                                <span class="text-lg font-black text-gray-900 font-mono">₹{{ number_format($product->price, 2) }}</span>
                                @if($product->compare_price)
                                    <span class="text-xs text-gray-400 line-through font-mono">₹{{ number_format($product->compare_price, 2) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="p-4 pt-0">
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" {{ $product->stock <= 0 ? 'disabled' : '' }} class="w-full py-2.5 px-3 {{ $product->stock > 0 ? 'bg-indigo-50 hover:bg-indigo-600 text-indigo-700 hover:text-white' : 'bg-gray-100 text-gray-400 cursor-not-allowed' }} text-xs font-bold rounded-xl transition flex items-center justify-center gap-2">
                                <i class="fa-solid fa-cart-plus"></i>
                                <span>{{ $product->stock > 0 ? 'Add to Cart' : 'Sold Out' }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
