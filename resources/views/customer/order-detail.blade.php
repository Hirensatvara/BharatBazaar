@extends('layouts.app')

@section('title', 'Order ' . $order->order_number)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <div class="flex items-center text-xs text-gray-500 gap-2 mb-2">
                <a href="{{ route('customer.dashboard') }}" class="hover:text-indigo-600">My Orders</a>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <span class="text-gray-800 font-semibold">{{ $order->order_number }}</span>
            </div>
            <h1 class="text-2xl font-black text-gray-900">Order Summary & Tracking</h1>
        </div>
        <a href="{{ route('customer.dashboard') }}" class="text-xs font-bold text-indigo-600 hover:underline">
            &larr; Back to Orders
        </a>
    </div>

    <!-- Master Details Bar -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 mb-8 shadow-xs grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
        <div>
            <span class="text-gray-400 block font-semibold uppercase">Order Number</span>
            <span class="font-mono font-bold text-gray-900 text-sm">{{ $order->order_number }}</span>
        </div>
        <div>
            <span class="text-gray-400 block font-semibold uppercase">Placed On</span>
            <span class="font-bold text-gray-900">{{ $order->created_at->format('M d, Y - h:i A') }}</span>
        </div>
        <div>
            <span class="text-gray-400 block font-semibold uppercase">Payment Status</span>
            <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                {{ $order->payment_status }} ({{ strtoupper($order->payment_method) }})
            </span>
        </div>
        <div>
            <span class="text-gray-400 block font-semibold uppercase">Total Amount</span>
            <span class="font-mono font-black text-indigo-600 text-sm">₹{{ number_format($order->total_amount, 2) }}</span>
        </div>
    </div>

    <!-- Individual Vendor Packages Tracking -->
    <div class="space-y-6">
        <h2 class="text-base font-bold text-gray-900">Fulfillment Packages ({{ $order->vendorOrders->count() }})</h2>

        @foreach($order->vendorOrders as $vo)
            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
                <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-gray-400">Shipped By Vendor</span>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-sm text-gray-900">{{ $vo->vendor->store_name }}</span>
                            <a href="{{ route('vendor.store', $vo->vendor->slug) }}" class="text-[11px] text-emerald-600 hover:underline">
                                Visit Store
                            </a>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ match($vo->status) {
                            'delivered' => 'bg-emerald-100 text-emerald-800',
                            'shipped' => 'bg-blue-100 text-blue-800',
                            'processing' => 'bg-indigo-100 text-indigo-800',
                            'cancelled' => 'bg-red-100 text-red-800',
                            default => 'bg-amber-100 text-amber-800',
                        } }}">
                            Fulfillment: {{ ucfirst($vo->status) }}
                        </span>

                        @if($vo->tracking_number)
                            <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-xs font-mono">
                                <i class="fa-solid fa-barcode mr-1 text-gray-400"></i> {{ $vo->shipping_carrier ?? 'Courier' }}: {{ $vo->tracking_number }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="divide-y divide-gray-100 p-4 sm:p-6 space-y-4">
                    @foreach($vo->orderItems as $item)
                        <div class="flex items-center justify-between gap-4 pt-2 first:pt-0">
                            <div class="flex items-center gap-4">
                                @if($item->product_image)
                                    <img src="{{ $item->product_image }}" class="w-14 h-14 rounded-xl object-cover border border-gray-100">
                                @endif
                                <div>
                                    <h4 class="text-xs sm:text-sm font-bold text-gray-900">{{ $item->product_name }}</h4>
                                    <p class="text-[11px] text-gray-500">Qty: {{ $item->quantity }} × ₹{{ number_format($item->price, 2) }}</p>
                                </div>
                            </div>
                            <span class="text-xs sm:text-sm font-bold font-mono text-gray-900">₹{{ number_format($item->total, 2) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <!-- Shipping Address Summary -->
    <div class="mt-8 bg-white p-6 rounded-2xl border border-gray-200 shadow-xs">
        <h3 class="text-sm font-bold text-gray-900 mb-2">Shipping Destination</h3>
        <p class="text-xs text-gray-600 leading-relaxed">
            <strong>{{ $order->customer_name }}</strong><br>
            {{ $order->shipping_address }}<br>
            {{ $order->city }}, {{ $order->postal_code }}<br>
            Phone: {{ $order->customer_phone }} | Email: {{ $order->customer_email }}
        </p>
    </div>
</div>
@endsection
