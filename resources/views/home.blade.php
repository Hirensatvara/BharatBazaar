@extends('layouts.app')

@section('title', 'BharatBazaar - India\'s Multi-Vendor Marketplace')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-slate-950 via-gray-900 to-slate-950 text-white overflow-hidden py-12 sm:py-20 lg:py-24">
    <div class="absolute inset-0 opacity-15 bg-[radial-gradient(#f97316_1px,transparent_1px)] [background-size:20px_20px]"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
            <div class="space-y-5 sm:space-y-6 text-center lg:text-left">
                
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-tight">
                    Discover Quality From <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-orange-400 to-emerald-400">Independent Bharat Sellers</span>
                </h1>
                <p class="text-sm sm:text-lg text-slate-300 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                    Explore authentic handlooms, organic Kerala spices, Ayurvedic wellness, and cutting-edge tech gear directly from verified Indian sellers in a single seamless checkout.
                </p>
                <div class="flex flex-col sm:flex-row flex-wrap gap-3 sm:gap-4 justify-center lg:justify-start pt-2">
                    <a href="{{ route('products.index') }}" class="w-full sm:w-auto text-center px-6 sm:px-7 py-3.5 bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 text-white font-bold rounded-xl shadow-lg shadow-orange-600/30 transition transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-compass mr-2"></i> Explore Marketplace
                    </a>
                    <a href="{{ route('register') }}?type=vendor" class="w-full sm:w-auto text-center px-6 sm:px-7 py-3.5 bg-slate-800/90 hover:bg-slate-700 text-slate-200 border border-slate-700 font-bold rounded-xl transition">
                        <i class="fa-solid fa-store mr-2 text-amber-400"></i> Open Your Seller Store
                    </a>
                </div>
            </div>

            <!-- Hero Feature Highlights -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                <div class="bg-slate-900/80 backdrop-blur border border-slate-800 p-4 sm:p-6 rounded-2xl shadow-xl">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-orange-600/20 text-orange-400 flex items-center justify-center text-xl mb-3 sm:mb-4">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-white mb-1">Multi-Vendor Cart</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Add items from multiple independent Indian vendors in one cart with automatic order splitting.</p>
                </div>
                <div class="bg-slate-900/80 backdrop-blur border border-slate-800 p-4 sm:p-6 rounded-2xl shadow-xl">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-emerald-600/20 text-emerald-400 flex items-center justify-center text-xl mb-3 sm:mb-4">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-white mb-1">Fair Commission & GST</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Automated revenue split, transparent vendor earnings, and Indian GST tax compliance.</p>
                </div>
                <div class="bg-slate-900/80 backdrop-blur border border-slate-800 p-4 sm:p-6 rounded-2xl shadow-xl">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-amber-600/20 text-amber-400 flex items-center justify-center text-xl mb-3 sm:mb-4">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-white mb-1">Buyer Protected</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Escrow-backed buyer protection, verified merchant KYC, and hassle-free returns.</p>
                </div>
                <div class="bg-slate-900/80 backdrop-blur border border-slate-800 p-4 sm:p-6 rounded-2xl shadow-xl">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-indigo-600/20 text-indigo-400 flex items-center justify-center text-xl mb-3 sm:mb-4">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-white mb-1">Pan-India Delivery</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Integrated with trusted logistics networks (Delhivery, BlueDart) for fast live tracking.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Categories -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-6 sm:mb-8">
        <div>
            <h2 class="text-xl sm:text-2xl font-black text-gray-900">Shop by Category</h2>
            <p class="text-xs text-gray-500 mt-1">Explore our hand-picked curated collections</p>
        </div>
        <a href="{{ route('products.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 flex items-center gap-1 whitespace-nowrap">
            <span>View All</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 sm:gap-4">
        @foreach($featuredCategories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="group bg-white p-5 rounded-2xl border border-gray-200/80 hover:border-indigo-300 hover:shadow-md transition text-center flex flex-col items-center">
                <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl mb-3 group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition">
                    <i class="fa-solid fa-{{ $category->icon ?? 'tag' }}"></i>
                </div>
                <h3 class="text-sm font-bold text-gray-900 group-hover:text-indigo-600 transition">{{ $category->name }}</h3>
                <span class="text-[11px] text-gray-400 mt-0.5">{{ $category->products_count }} items</span>
            </a>
        @endforeach
    </div>
</section>

<!-- Featured Products -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <div class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-amber-600 mb-1">
                <i class="fa-solid fa-fire"></i> Hot Deals
            </div>
            <h2 class="text-2xl font-black text-gray-900">Featured Products</h2>
        </div>
        <a href="{{ route('products.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 flex items-center gap-1">
            <span>Browse Catalog</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($featuredProducts as $product)
            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-lg transition flex flex-col justify-between group">
                <div>
                    <!-- Product Image & Badge -->
                    <div class="relative bg-gray-100 aspect-square overflow-hidden">
                        <img src="{{ $product->featured_image }}" alt="{{ $product->name }}" referrerpolicy="no-referrer" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80';" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @if($product->discount_percent)
                            <span class="absolute top-3 left-3 bg-red-600 text-white text-[11px] font-bold px-2 py-0.5 rounded-full shadow-sm">
                                -{{ $product->discount_percent }}% OFF
                            </span>
                        @endif

                        @if($product->vendor)
                            <a href="{{ route('vendor.store', $product->vendor->slug) }}" class="absolute bottom-3 left-3 bg-white/95 backdrop-blur text-gray-800 hover:text-indigo-600 text-[11px] font-semibold px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1.5 transition">
                                <i class="fa-solid fa-store text-emerald-600 text-[10px]"></i>
                                <span>{{ Str::limit($product->vendor->store_name, 16) }}</span>
                            </a>
                        @endif
                    </div>

                    <!-- Details -->
                    <div class="p-4 space-y-2">
                        @if($product->category)
                            <span class="text-[11px] font-semibold text-indigo-600 uppercase tracking-wider">{{ $product->category->name }}</span>
                        @endif
                        <h3 class="text-sm font-bold text-gray-900 line-clamp-2 leading-snug">
                            <a href="{{ route('products.show', $product->slug) }}" class="hover:text-indigo-600 transition">
                                {{ $product->name }}
                            </a>
                        </h3>
                        
                        <!-- Price -->
                        <div class="flex items-baseline gap-2 pt-1">
                            <span class="text-lg font-black text-gray-900 font-mono">₹{{ number_format($product->price, 2) }}</span>
                            @if($product->compare_price)
                                <span class="text-xs text-gray-400 line-through font-mono">₹{{ number_format($product->compare_price, 2) }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Card Bottom Actions -->
                <div class="p-4 pt-0">
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="w-full py-2.5 px-3 bg-indigo-50 hover:bg-indigo-600 text-indigo-700 hover:text-white text-xs font-bold rounded-xl transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-cart-plus"></i>
                            <span>Add to Cart</span>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Featured Vendors Showcase -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
    <div class="bg-gradient-to-br from-indigo-900 via-indigo-800 to-slate-900 rounded-3xl p-5 sm:p-8 lg:p-10 text-white shadow-xl">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-emerald-400 text-xs font-bold uppercase tracking-wider">Independent Creators</span>
                <h2 class="text-2xl sm:text-3xl font-black mt-1">Top Verified Vendors</h2>
                <p class="text-xs text-indigo-200 mt-1">Explore dedicated storefronts from our highest rated marketplace sellers</p>
            </div>
            <a href="{{ route('register') }}?type=vendor" class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold rounded-xl text-xs transition inline-flex items-center gap-2 self-start md:self-auto">
                <i class="fa-solid fa-plus-circle"></i>
                <span>Join as a Seller</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($featuredVendors as $v)
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/15 flex flex-col justify-between hover:bg-white/15 transition">
                    <div>
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-12 h-12 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-lg shadow-md shrink-0">
                                {{ strtoupper(substr($v->store_name, 0, 1)) }}
                            </div>
                            <div class="truncate">
                                <h3 class="font-bold text-white text-base truncate">{{ $v->store_name }}</h3>
                                <span class="text-xs text-emerald-300 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-check text-[10px]"></i> Verified Seller
                                </span>
                            </div>
                        </div>
                        <p class="text-xs text-indigo-100 line-clamp-2 mb-4 leading-relaxed">
                            {{ $v->description ?? 'Quality curated merchandise with fast customer fulfillment.' }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-white/10 flex items-center justify-between">
                        <span class="text-xs text-indigo-200 font-medium">{{ $v->products_count }} Products</span>
                        <a href="{{ route('vendor.store', $v->slug) }}" class="text-xs font-bold text-amber-400 hover:text-amber-300 flex items-center gap-1">
                            <span>Visit Store</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Latest Arrivals -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-black text-gray-900">Fresh Arrivals</h2>
            <p class="text-xs text-gray-500 mt-1">Recently listed products from our seller network</p>
        </div>
        <a href="{{ route('products.index') }}?sort=newest" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 flex items-center gap-1">
            <span>See Everything</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($latestProducts as $product)
            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-lg transition flex flex-col justify-between group">
                <div>
                    <div class="relative bg-gray-100 aspect-square overflow-hidden">
                        <img src="{{ $product->featured_image }}" alt="{{ $product->name }}" referrerpolicy="no-referrer" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80';" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @if($product->vendor)
                            <a href="{{ route('vendor.store', $product->vendor->slug) }}" class="absolute bottom-3 left-3 bg-white/95 backdrop-blur text-gray-800 text-[11px] font-semibold px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1.5">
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
                    </div>
                </div>

                <div class="p-4 pt-0">
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="w-full py-2.5 px-3 bg-indigo-50 hover:bg-indigo-600 text-indigo-700 hover:text-white text-xs font-bold rounded-xl transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-cart-plus"></i>
                            <span>Add to Cart</span>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
