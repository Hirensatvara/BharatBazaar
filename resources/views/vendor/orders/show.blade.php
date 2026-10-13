@extends('layouts.vendor')

@section('title', 'Order #' . $vendorOrder->order->order_number)
@section('header_title', 'Fulfillment Management')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('vendor.orders.index') }}" class="text-xs font-bold text-gray-500 hover:text-gray-900 flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to Orders</span>
        </a>

        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ match($vendorOrder->status) {
            'delivered' => 'bg-emerald-100 text-emerald-800',
            'shipped' => 'bg-blue-100 text-blue-800',
            'processing' => 'bg-indigo-100 text-indigo-800',
            'cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-amber-100 text-amber-800',
        } }}">
            Current Status: {{ ucfirst($vendorOrder->status) }}
        </span>
    </div>

    <!-- Fulfillment Status Update Card -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs">
        <h3 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-truck-fast text-emerald-600"></i>
            <span>Update Fulfillment & Tracking</span>
        </h3>

        <form action="{{ route('vendor.orders.status', $vendorOrder->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Package Status</label>
                <select name="status" class="w-full text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white font-bold">
                    <option value="pending" {{ $vendorOrder->status === 'pending' ? 'selected' : '' }}>Pending Acceptance</option>
                    <option value="processing" {{ $vendorOrder->status === 'processing' ? 'selected' : '' }}>Processing / Packing</option>
                    <option value="shipped" {{ $vendorOrder->status === 'shipped' ? 'selected' : '' }}>Shipped / Dispatched</option>
                    <option value="delivered" {{ $vendorOrder->status === 'delivered' ? 'selected' : '' }}>Delivered to Buyer</option>
                    <option value="cancelled" {{ $vendorOrder->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Shipping Carrier</label>
                <input type="text" name="shipping_carrier" value="{{ old('shipping_carrier', $vendorOrder->shipping_carrier) }}" placeholder="e.g. FedEx, DHL, USPS" class="w-full text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Tracking Number</label>
                <input type="text" name="tracking_number" value="{{ old('tracking_number', $vendorOrder->tracking_number) }}" placeholder="Tracking # or barcode" class="w-full text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none font-mono">
            </div>

            <div class="sm:col-span-3 pt-2">
                <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow transition">
                    Save Fulfillment Update
                </button>
            </div>
        </form>
    </div>

    <!-- Package Items Card -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-900">Ordered Items (This Package)</h3>
        </div>

        <div class="divide-y divide-gray-100">
            @foreach($vendorOrder->orderItems as $item)
                <div class="p-6 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        @if($item->product_image)
                            <img src="{{ $item->product_image }}" class="w-16 h-16 rounded-xl object-cover border border-gray-100 shrink-0">
                        @endif
                        <div>
                            <h4 class="text-sm font-bold text-gray-900">{{ $item->product_name }}</h4>
                            <p class="text-xs text-gray-500 font-mono">SKU: {{ $item->product_sku ?? '—' }}</p>
                            <p class="text-xs text-gray-600 mt-1">Price: ₹{{ number_format($item->price, 2) }} × {{ $item->quantity }} unit(s)</p>
                        </div>
                    </div>
                    <div class="text-base font-black text-gray-900 font-mono">
                        ₹{{ number_format($item->total, 2) }}
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Package Financials Breakdown -->
        <div class="p-6 bg-slate-50 border-t border-gray-200 space-y-2 text-xs">
            <div class="flex justify-between text-gray-600">
                <span>Items Subtotal</span>
                <span class="font-bold font-mono text-gray-900">₹{{ number_format($vendorOrder->subtotal, 2) }}</span>
            </div>
            <div class="flex justify-between text-red-600">
                <span>Platform Commission ({{ (int)$vendorOrder->commission_rate }}%)</span>
                <span class="font-bold font-mono">-₹{{ number_format($vendorOrder->commission_amount, 2) }}</span>
            </div>
            <div class="pt-2 border-t border-gray-200 flex justify-between items-baseline text-sm">
                <span class="font-bold text-emerald-800">Your Net Store Payout</span>
                <span class="text-lg font-black text-emerald-600 font-mono">+₹{{ number_format($vendorOrder->vendor_earnings, 2) }}</span>
            </div>
        </div>
    </div>

    <!-- Customer Shipping Info -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs">
        <h3 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3 mb-4">Customer Delivery Destination</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
                <span class="text-gray-400 block uppercase font-bold mb-0.5">Buyer Name</span>
                <span class="font-bold text-gray-900 text-sm">{{ $vendorOrder->order->customer_name }}</span>
            </div>
            <div>
                <span class="text-gray-400 block uppercase font-bold mb-0.5">Contact</span>
                <span class="text-gray-800">{{ $vendorOrder->order->customer_phone }} | {{ $vendorOrder->order->customer_email }}</span>
            </div>
            <div class="sm:col-span-2">
                <span class="text-gray-400 block uppercase font-bold mb-0.5">Shipping Address</span>
                <span class="text-gray-800 leading-relaxed">
                    {{ $vendorOrder->order->shipping_address }}, {{ $vendorOrder->order->city }} {{ $vendorOrder->order->postal_code }}
                </span>
            </div>
            @if($vendorOrder->order->notes)
                <div class="sm:col-span-2 p-3 bg-amber-50 rounded-xl border border-amber-200 text-amber-800">
                    <strong>Delivery Note:</strong> {{ $vendorOrder->order->notes }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
