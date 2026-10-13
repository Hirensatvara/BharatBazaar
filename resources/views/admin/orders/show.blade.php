@extends('layouts.admin')

@section('title', 'Order ' . $order->order_number)
@section('header_title', 'Order ' . $order->order_number)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-gray-500 hover:text-gray-900 flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to Orders</span>
        </a>
    </div>

    <!-- Master Order Header -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
        <div>
            <span class="text-gray-400 block font-semibold uppercase">Order Number</span>
            <span class="font-mono font-bold text-gray-900 text-sm">{{ $order->order_number }}</span>
        </div>
        <div>
            <span class="text-gray-400 block font-semibold uppercase">Date</span>
            <span class="font-bold text-gray-900">{{ $order->created_at->format('M d, Y h:i A') }}</span>
        </div>
        <div>
            <span class="text-gray-400 block font-semibold uppercase">Payment Method</span>
            <span class="font-bold text-gray-900 uppercase">{{ $order->payment_method }}</span>
        </div>
        <div>
            <span class="text-gray-400 block font-semibold uppercase">Total Paid</span>
            <span class="font-mono font-black text-indigo-600 text-sm">₹{{ number_format($order->total_amount, 2) }}</span>
        </div>
    </div>

    <!-- Admin Status Control Form -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs">
        <h3 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-sliders text-indigo-600"></i>
            <span>Master Order Controls</span>
        </h3>

        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Master Order Status</label>
                <select name="status" class="w-full text-xs rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none bg-white font-bold">
                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Payment Status</label>
                <select name="payment_status" class="w-full text-xs rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none bg-white font-bold">
                    <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid / Cleared</option>
                    <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed / Refunded</option>
                </select>
            </div>

            <div>
                <button type="submit" class="w-full py-2 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-xs transition">
                    Update Order Status
                </button>
            </div>
        </form>
    </div>

    <!-- Vendor Split Breakdown -->
    <div class="space-y-6">
        <h2 class="text-base font-bold text-gray-900">Vendor Sub-Orders Breakdown ({{ $order->vendorOrders->count() }} Vendors)</h2>

        @foreach($order->vendorOrders as $vo)
            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
                <!-- Sub-Order Header -->
                <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-xs">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <div>
                            <span class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider">Vendor Store</span>
                            <a href="{{ route('admin.vendors.show', $vo->vendor->id) }}" class="text-sm font-bold text-gray-900 hover:text-indigo-600 block">
                                {{ $vo->vendor->store_name }}
                            </a>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-4 text-xs font-mono">
                        <span>Subtotal: <strong>₹{{ number_format($vo->subtotal, 2) }}</strong></span>
                        <span class="text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                            Platform Fee ({{ (int)$vo->commission_rate }}%): <strong>₹{{ number_format($vo->commission_amount, 2) }}</strong>
                        </span>
                        <span class="text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded border border-indigo-200">
                            Vendor Net: <strong>₹{{ number_format($vo->vendor_earnings, 2) }}</strong>
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ match($vo->status) {
                            'delivered' => 'bg-emerald-100 text-emerald-800',
                            'shipped' => 'bg-blue-100 text-blue-800',
                            'processing' => 'bg-indigo-100 text-indigo-800',
                            'cancelled' => 'bg-red-100 text-red-800',
                            default => 'bg-amber-100 text-amber-800',
                        } }}">
                            {{ $vo->status }}
                        </span>
                    </div>
                </div>

                <div class="divide-y divide-gray-100 p-6 space-y-3">
                    @foreach($vo->orderItems as $item)
                        <div class="flex items-center justify-between text-xs pt-2 first:pt-0">
                            <div class="flex items-center gap-3">
                                @if($item->product_image)
                                    <img src="{{ $item->product_image }}" class="w-12 h-12 rounded-lg object-cover border border-gray-100">
                                @endif
                                <div>
                                    <h4 class="font-bold text-gray-900">{{ $item->product_name }}</h4>
                                    <p class="text-gray-400">Qty: {{ $item->quantity }} × ₹{{ number_format($item->price, 2) }}</p>
                                </div>
                            </div>
                            <span class="font-bold font-mono text-gray-900">₹{{ number_format($item->total, 2) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <!-- Customer Destination -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs text-xs space-y-2">
        <h3 class="text-sm font-bold text-gray-900 mb-2">Customer & Shipping Information</h3>
        <p class="text-gray-700"><strong>Name:</strong> {{ $order->customer_name }}</p>
        <p class="text-gray-700"><strong>Email:</strong> {{ $order->customer_email }} | <strong>Phone:</strong> {{ $order->customer_phone }}</p>
        <p class="text-gray-700"><strong>Destination Address:</strong> {{ $order->shipping_address }}, {{ $order->city }} {{ $order->postal_code }}</p>
        @if($order->notes)
            <p class="p-2.5 bg-gray-50 rounded-lg text-gray-600 mt-2"><strong>Notes:</strong> {{ $order->notes }}</p>
        @endif
    </div>
</div>
@endsection
