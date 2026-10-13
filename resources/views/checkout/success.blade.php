@extends('layouts.app')

@section('title', 'Order Placed Successfully')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Success Banner -->
    <div class="bg-white rounded-3xl border border-gray-200 p-8 sm:p-10 text-center shadow-sm mb-8">
        <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto text-3xl mb-4 shadow-emerald-100 shadow-md">
            <i class="fa-solid fa-check"></i>
        </div>
        <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">
            Payment & Order Confirmed
        </span>
        <h1 class="text-2xl sm:text-3xl font-black text-gray-900 mt-3 mb-2">Thank You For Your Order!</h1>
        <p class="text-sm text-gray-500 max-w-md mx-auto leading-relaxed">
            Your master order has been placed and split into <strong>{{ $order->vendorOrders->count() }} vendor package(s)</strong> for immediate fulfillment.
        </p>

        <div class="inline-flex items-center gap-3 bg-gray-50 px-5 py-2.5 rounded-2xl border border-gray-200 mt-6 text-xs text-gray-700">
            <span>Order Number: <strong class="font-mono text-gray-900 text-sm">{{ $order->order_number }}</strong></span>
            <span class="text-gray-300">|</span>
            <span>Date: <strong>{{ $order->created_at->format('M d, Y') }}</strong></span>
            <span class="text-gray-300">|</span>
            <span>Total: <strong class="font-mono text-indigo-600 text-sm">₹{{ number_format($order->total_amount, 2) }}</strong></span>
        </div>
    </div>

    <!-- Vendor Split Fulfillment Packages -->
    <div class="space-y-6 mb-8">
        <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
            <i class="fa-solid fa-boxes-packing text-indigo-600"></i>
            <span>Dispatched Packages ({{ $order->vendorOrders->count() }} Vendor Packages)</span>
        </h2>

        @foreach($order->vendorOrders as $vendorOrder)
            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
                <!-- Sub-Order Header -->
                <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-xs">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <div>
                            <span class="text-[11px] text-gray-400 font-semibold block uppercase tracking-wider">Fulfilled by</span>
                            <a href="{{ route('vendor.store', $vendorOrder->vendor->slug) }}" class="text-sm font-bold text-gray-900 hover:text-indigo-600">
                                {{ $vendorOrder->vendor->store_name }}
                            </a>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                            <span>Status: {{ ucfirst($vendorOrder->status) }}</span>
                        </span>
                        <span class="text-xs text-gray-500 font-mono">Package Subtotal: <strong>₹{{ number_format($vendorOrder->subtotal, 2) }}</strong></span>
                    </div>
                </div>

                <!-- Package Items -->
                <div class="divide-y divide-gray-100">
                    @foreach($vendorOrder->orderItems as $item)
                        <div class="p-4 sm:px-6 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                @if($item->product_image)
                                    <img src="{{ $item->product_image }}" alt="{{ $item->product_name }}" class="w-14 h-14 rounded-xl object-cover border border-gray-100">
                                @else
                                    <div class="w-14 h-14 rounded-xl bg-gray-100 flex items-center justify-center text-gray-400">
                                        <i class="fa-solid fa-box"></i>
                                    </div>
                                @endif
                                <div>
                                    <h4 class="text-xs sm:text-sm font-bold text-gray-900">{{ $item->product_name }}</h4>
                                    <p class="text-[11px] text-gray-500">Qty: {{ $item->quantity }} × ₹{{ number_format($item->price, 2) }}</p>
                                </div>
                            </div>
                            <span class="text-xs sm:text-sm font-black text-gray-900 font-mono">₹{{ number_format($item->total, 2) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <!-- Actions -->
    <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
        @auth
            <a href="{{ route('customer.dashboard') }}" class="w-full sm:w-auto px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-md transition text-center">
                <i class="fa-solid fa-receipt mr-2"></i> View in My Orders
            </a>
        @endauth
        <a href="{{ route('products.index') }}" class="w-full sm:w-auto px-6 py-3 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 font-bold rounded-xl text-xs transition text-center">
            Continue Shopping
        </a>
    </div>
</div>
@endsection
