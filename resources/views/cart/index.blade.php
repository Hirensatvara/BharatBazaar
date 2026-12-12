@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-black text-gray-900">Your Shopping Cart</h1>
        <p class="text-xs text-gray-500 mt-1">Review your items before proceeding to multi-vendor checkout</p>
    </div>

    @if(empty($cart))
        <div class="bg-white rounded-3xl border border-gray-200 p-12 text-center max-w-xl mx-auto my-12 shadow-sm">
            <div class="w-20 h-20 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center mx-auto text-3xl mb-4">
                <i class="fa-solid fa-cart-arrow-down"></i>
            </div>
            <h2 class="text-xl font-bold text-gray-900 mb-2">Your cart is empty</h2>
            <p class="text-xs text-gray-500 mb-6 max-w-sm mx-auto leading-relaxed">
                Looks like you haven't added any products to your cart yet. Explore our marketplace to find great deals from verified vendors!
            </p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-md shadow-indigo-200 transition">
                <i class="fa-solid fa-compass"></i>
                <span>Start Shopping</span>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Cart Items Grouped by Vendor (8 cols) -->
            <div class="lg:col-span-8 space-y-6">
                @foreach($vendorGroups as $vId => $group)
                    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
                        <!-- Vendor Store Header -->
                        <div class="bg-slate-50 px-4 sm:px-6 py-3.5 border-b border-gray-200 flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2 min-w-0">
                                <i class="fa-solid fa-store text-emerald-600 shrink-0"></i>
                                <span class="text-xs text-gray-400 font-semibold">Store:</span>
                                <a href="{{ route('vendor.store', $group['vendor_slug']) }}" class="text-xs font-bold text-gray-900 hover:text-indigo-600 truncate">
                                    {{ $group['vendor_name'] }}
                                </a>
                                <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded-full whitespace-nowrap">Fulfillment Partner</span>
                            </div>
                            <span class="text-xs text-gray-500 font-mono whitespace-nowrap">Subtotal: <strong>₹{{ number_format($group['subtotal'], 2) }}</strong></span>
                        </div>

                        <!-- Vendor Items -->
                        <div class="divide-y divide-gray-100">
                            @foreach($group['items'] as $productId => $item)
                                <div class="p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="flex items-start sm:items-center gap-3 sm:gap-4 w-full sm:w-auto min-w-0">
                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" referrerpolicy="no-referrer" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80';" class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl object-cover border border-gray-100 shrink-0">
                                        <div class="space-y-1 min-w-0 flex-1">
                                            <h3 class="text-sm font-bold text-gray-900 hover:text-indigo-600">
                                                <a href="{{ route('products.show', $item['slug']) }}">{{ $item['name'] }}</a>
                                            </h3>
                                            <p class="text-xs text-gray-500 font-mono">Price: ₹{{ number_format($item['price'], 2) }}</p>
                                            <div class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">
                                                <i class="fa-solid fa-rotate-left text-[10px]"></i>
                                                <span>7-Day Free Replacement Eligible</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Controls -->
                                    <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto">
                                        <!-- Quantity Form -->
                                        <form action="{{ route('cart.update') }}" method="POST" class="flex items-center border border-gray-200 rounded-xl overflow-hidden bg-gray-50">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $productId }}">
                                            <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}" {{ $item['quantity'] <= 1 ? 'disabled' : '' }} class="w-8 h-8 flex items-center justify-center text-gray-600 hover:bg-gray-200 text-xs font-bold transition disabled:opacity-40">
                                                -
                                            </button>
                                            <span class="w-10 text-center text-xs font-bold font-mono">{{ $item['quantity'] }}</span>
                                            <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" class="w-8 h-8 flex items-center justify-center text-gray-600 hover:bg-gray-200 text-xs font-bold transition">
                                                +
                                            </button>
                                        </form>

                                        <!-- Line Total -->
                                        <div class="text-sm font-black text-gray-900 font-mono w-20 text-right">
                                            ₹{{ number_format($item['price'] * $item['quantity'], 2) }}
                                        </div>

                                        <!-- Remove Item Form -->
                                        <form action="{{ route('cart.remove') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $productId }}">
                                            <button type="submit" class="text-gray-400 hover:text-red-600 transition text-sm p-1" title="Remove item">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="flex justify-between items-center pt-2">
                    <a href="{{ route('products.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1">
                        <i class="fa-solid fa-arrow-left text-[10px]"></i>
                        <span>Continue Shopping</span>
                    </a>

                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs font-semibold text-gray-500 hover:text-red-600">
                            Clear Entire Cart
                        </button>
                    </form>
                </div>
            </div>

            <!-- Order Summary Sidebar (4 cols) -->
            <div class="lg:col-span-4">
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-5 sticky top-24">
                    <h2 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3">Order Summary</h2>

                    <div class="space-y-3 text-xs text-gray-600">
                        <div class="flex justify-between">
                            <span>Subtotal ({{ array_sum(array_column($cart, 'quantity')) }} items)</span>
                            <span class="font-bold text-gray-900 font-mono">₹{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Pan-India Shipping</span>
                            <span class="font-bold text-gray-900 font-mono">
                                @if($shippingFee == 0)
                                    <span class="text-emerald-600 font-bold uppercase text-[10px] bg-emerald-50 px-2 py-0.5 rounded">FREE</span>
                                @else
                                    ₹{{ number_format($shippingFee, 2) }}
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span>Estimated GST (5%)</span>
                            <span class="font-bold text-gray-900 font-mono">₹{{ number_format(round($subtotal * 0.05, 2), 2) }}</span>
                        </div>
                        <div class="pt-3 border-t border-gray-100 flex justify-between items-baseline text-sm">
                            <span class="font-bold text-gray-900">Total Due</span>
                            <span class="text-xl font-black text-orange-600 font-mono">₹{{ number_format($total + round($subtotal * 0.05, 2), 2) }}</span>
                        </div>
                    </div>

                    <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-[11px] text-amber-800 space-y-1">
                        <p class="font-bold flex items-center gap-1.5">
                            <i class="fa-solid fa-split text-amber-600"></i> Multi-Vendor Order Splitting
                        </p>
                        <p class="text-amber-700 leading-relaxed">
                            Your cart contains items from <strong>{{ count($vendorGroups) }}</strong> independent vendor(s). Items will be securely dispatched directly by each store.
                        </p>
                    </div>

                    <!-- 7-Day Replacement Policy Card -->
                    <div class="p-4 bg-emerald-50/80 border border-emerald-200 rounded-2xl text-xs space-y-2">
                        <p class="font-bold flex items-center gap-2 text-emerald-900 text-xs">
                            <i class="fa-solid fa-shield-halved text-emerald-600 text-sm"></i>
                            <span>7-Day Return & Replacement Policy</span>
                        </p>
                        <ul class="space-y-1.5 text-[11px] text-emerald-800 leading-relaxed">
                            <li class="flex items-start gap-1.5">
                                <i class="fa-solid fa-circle-check text-emerald-600 text-[10px] mt-0.5 shrink-0"></i>
                                <span><strong>7-Day Replacement Guarantee:</strong> Products can be replaced within <strong>7 days</strong> of delivery for damaged, defective, or incorrect items.</span>
                            </li>
                            <li class="flex items-start gap-1.5">
                                <i class="fa-solid fa-clock-rotate-left text-amber-600 text-[10px] mt-0.5 shrink-0"></i>
                                <span><strong>Strict Deadline:</strong> After <strong>7 days</strong> from order delivery, products cannot be replaced or returned under any circumstances.</span>
                            </li>
                            <li class="flex items-start gap-1.5">
                                <i class="fa-solid fa-truck-fast text-emerald-600 text-[10px] mt-0.5 shrink-0"></i>
                                <span><strong>Hassle-Free Process:</strong> Easy replacement requests handled directly by our verified vendors.</span>
                            </li>
                        </ul>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="w-full py-3.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-md shadow-indigo-200 transition flex items-center justify-center gap-2">
                        <span>Proceed to Checkout</span>
                        <i class="fa-solid fa-arrow-right text-[11px]"></i>
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
