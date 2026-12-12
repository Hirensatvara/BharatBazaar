@extends('layouts.app')

@section('title', 'Browse Catalog')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb & Title -->
    <div class="mb-8">
        <div class="flex items-center text-xs text-gray-500 gap-2 mb-2">
            <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <span class="text-gray-800 font-semibold">Catalog</span>
            @if(request('category'))
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <span class="text-indigo-600 font-semibold uppercase">{{ request('category') }}</span>
            @endif
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h1 class="text-2xl sm:text-3xl font-black text-gray-900">Marketplace Products</h1>
            <p class="text-xs text-gray-500 font-medium">Showing {{ $products->total() }} results</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 lg:gap-8" x-data="{ filtersOpen: false }">
        <!-- Mobile Filter Toggle -->
        <div class="lg:hidden flex items-center justify-between gap-3">
            <button type="button"
                    @click="filtersOpen = !filtersOpen"
                    :aria-expanded="filtersOpen.toString()"
                    class="w-full py-3 px-4 bg-white border border-gray-200 rounded-xl shadow-xs text-xs font-bold text-gray-800 flex items-center justify-between">
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-sliders text-indigo-600"></i>
                    <span>Filters & Sort</span>
                </span>
                <i class="fa-solid text-gray-400" :class="filtersOpen ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
            </button>
        </div>

        <!-- Filter Sidebar -->
        <aside class="lg:col-span-1" :class="filtersOpen ? 'block' : 'hidden lg:block'">
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-gray-200 lg:sticky lg:top-24 space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-gray-900 flex items-center gap-2">
                        <i class="fa-solid fa-sliders text-indigo-600"></i>
                        <span>Filters</span>
                    </h2>
                    @if(request()->hasAny(['q', 'category', 'vendor', 'min_price', 'max_price', 'sort']))
                        <a href="{{ route('products.index') }}" class="text-xs text-indigo-600 hover:underline">Clear all</a>
                    @endif
                </div>

                <form action="{{ route('products.index') }}" method="GET" class="space-y-6">
                    @if(request('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif

                    <!-- Sort -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Sort By</label>
                        <select name="sort" onchange="this.form.submit()" class="w-full text-xs rounded-xl border-gray-300 py-2.5 px-3 bg-gray-50 focus:ring-2 focus:ring-indigo-600 focus:outline-none border">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest Arrivals</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Alphabetical (A-Z)</option>
                        </select>
                    </div>

                    <!-- Categories -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Categories</label>
                        <div class="space-y-1.5 max-h-52 overflow-y-auto pr-1">
                            <a href="{{ route('products.index', array_merge(request()->except('category', 'page'))) }}" class="block px-2.5 py-1.5 rounded-lg text-xs {{ !request('category') ? 'bg-indigo-50 text-indigo-700 font-bold' : 'text-gray-600 hover:bg-gray-100' }}">
                                All Categories
                            </a>
                            @foreach($categories as $cat)
                                <a href="{{ route('products.index', array_merge(request()->except('page'), ['category' => $cat->slug])) }}" class="block px-2.5 py-1.5 rounded-lg text-xs {{ request('category') === $cat->slug ? 'bg-indigo-50 text-indigo-700 font-bold' : 'text-gray-600 hover:bg-gray-100' }}">
                                    {{ $cat->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Vendors Filter -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Vendors / Stores</label>
                        <div class="space-y-1.5 max-h-44 overflow-y-auto pr-1">
                            <a href="{{ route('products.index', array_merge(request()->except('vendor', 'page'))) }}" class="block px-2.5 py-1.5 rounded-lg text-xs {{ !request('vendor') ? 'bg-indigo-50 text-indigo-700 font-bold' : 'text-gray-600 hover:bg-gray-100' }}">
                                All Vendors
                            </a>
                            @foreach($vendors as $v)
                                <a href="{{ route('products.index', array_merge(request()->except('page'), ['vendor' => $v->slug])) }}" class="block px-2.5 py-1.5 rounded-lg text-xs {{ request('vendor') === $v->slug ? 'bg-indigo-50 text-indigo-700 font-bold' : 'text-gray-600 hover:bg-gray-100' }}">
                                    {{ $v->store_name }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Range Filter -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Price (₹)</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-full text-xs rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-full text-xs rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow transition">
                        Apply Filters
                    </button>
                </form>
            </div>
        </aside>

        <!-- Product Grid -->
        <main class="lg:col-span-3">
            @if($products->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center">
                    <div class="w-16 h-16 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mx-auto text-2xl mb-4">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <h3 class="text-base font-bold text-gray-900 mb-1">No products found</h3>
                    <p class="text-xs text-gray-500 mb-6">Try adjusting your filters or search keywords to find what you are looking for.</p>
                    <a href="{{ route('products.index') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-xs font-bold shadow-sm">
                        Reset Filters
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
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

                                    @if($product->vendor)
                                        <a href="{{ route('vendor.store', $product->vendor->slug) }}" class="absolute bottom-3 left-3 bg-white/95 backdrop-blur text-gray-800 hover:text-indigo-600 text-[11px] font-semibold px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1.5 transition">
                                            <i class="fa-solid fa-store text-emerald-600 text-[10px]"></i>
                                            <span>{{ Str::limit($product->vendor->store_name, 16) }}</span>
                                        </a>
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
                                    <div class="text-[11px] text-gray-500">
                                        @if($product->stock > 0)
                                            <span class="text-emerald-600 font-medium">
                                                <i class="fa-solid fa-circle-check text-[9px] mr-1"></i>
                                                @if($product->canViewStockDetails())
                                                    In Stock ({{ $product->stock }})
                                                @else
                                                    In Stock
                                                @endif
                                            </span>
                                        @else
                                            <span class="text-red-500 font-medium"><i class="fa-solid fa-circle-xmark text-[9px] mr-1"></i>Out of Stock</span>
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
        </main>
    </div>
</div>
@endsection
