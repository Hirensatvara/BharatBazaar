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

        <div class="flex items-center gap-3">
            <a href="{{ route('order.invoice', $vendorOrder->order->order_number) }}" target="_blank"
               class="px-3.5 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold rounded-xl text-xs transition border border-emerald-200 flex items-center gap-1.5 shadow-xs">
                <i class="fa-solid fa-file-invoice text-xs"></i>
                <span>Customer Tax Invoice / Bill</span>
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

    <!-- Payment Gateway & Settlement Status -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs space-y-3">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                <i class="fa-solid fa-credit-card text-emerald-600"></i>
                <span>Payment Gateway Settlement Details</span>
            </h3>
            <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $vendorOrder->order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                {{ $vendorOrder->order->payment_status === 'paid' ? 'Paid & Escrowed' : 'Cash On Delivery / Pending' }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
            <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                <span class="text-gray-400 block font-bold uppercase text-[10px] mb-1">Gateway & Method</span>
                <span class="font-bold text-gray-800 flex items-center gap-1.5">
                    @if(strtolower($vendorOrder->order->payment_method ?? '') === 'cod' || strtolower($vendorOrder->order->payment_gateway ?? '') === 'cod')
                        <i class="fa-solid fa-truck text-amber-600"></i> Cash on Delivery (COD)
                    @else
                        <i class="fa-solid fa-shield-halved text-blue-600"></i> Razorpay Payment Gateway
                    @endif
                </span>
            </div>

            <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                <span class="text-gray-400 block font-bold uppercase text-[10px] mb-1">Gateway Reference</span>
                <span class="font-mono font-bold text-gray-800 block truncate" title="{{ $vendorOrder->order->payment_id }}">
                    {{ $vendorOrder->order->payment_id ?: 'Pending Clearance' }}
                </span>
            </div>

            <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                <span class="text-gray-400 block font-bold uppercase text-[10px] mb-1">Payout Clearance</span>
                <span class="font-medium text-gray-700 block">
                    @if($vendorOrder->order->payment_status === 'paid')
                        <span class="text-emerald-700 font-bold flex items-center gap-1">
                            <i class="fa-solid fa-shield-check"></i> Funds Secured by Platform
                        </span>
                    @else
                        <span class="text-amber-700 font-bold flex items-center gap-1">
                            <i class="fa-solid fa-triangle-exclamation"></i> Collect on Delivery
                        </span>
                    @endif
                </span>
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

    <!-- 7-Day Replacement Requests & Policy Section -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                <i class="fa-solid fa-rotate-left text-emerald-600"></i>
                <span>7-Day Replacement Management</span>
            </h3>
            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $vendorOrder->isEligibleForReplacement() ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                {{ $vendorOrder->isEligibleForReplacement() ? 'Window Open (' . $vendorOrder->replacementDaysRemaining() . ' days left)' : 'Window Expired (> 7 Days)' }}
            </span>
        </div>

        @if($vendorOrder->replacements->isEmpty())
            <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 text-xs text-gray-500 flex items-center justify-between">
                <span>No replacement requests have been submitted for this order.</span>
                <span class="text-[11px] font-semibold text-gray-400">Policy: 7 Days Max</span>
            </div>
        @else
            <div class="space-y-4">
                @foreach($vendorOrder->replacements as $rep)
                    <div class="p-4 rounded-xl border border-gray-200 bg-slate-50 space-y-3 text-xs">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-200/60 pb-2">
                            <div>
                                <span class="font-bold text-gray-900 text-sm">{{ $rep->orderItem->product_name ?? 'Ordered Product' }}</span>
                                <span class="text-gray-400 block text-[11px]">Requested on {{ $rep->created_at->format('M d, Y - h:i A') }}</span>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold uppercase {{ match($rep->status) {
                                'approved' => 'bg-emerald-100 text-emerald-800',
                                'completed' => 'bg-blue-100 text-blue-800',
                                'rejected' => 'bg-red-100 text-red-800',
                                default => 'bg-amber-100 text-amber-800',
                            } }}">
                                Status: {{ ucfirst($rep->status) }}
                            </span>
                        </div>

                        <div>
                            <span class="font-bold text-gray-700">Reason:</span>
                            <span class="text-gray-800">{{ $rep->reason }}</span>
                        </div>

                        <div>
                            <span class="font-bold text-gray-700">Customer Explanation:</span>
                            <p class="text-gray-600 italic bg-white p-2.5 rounded-lg border border-gray-200 mt-1">"{{ $rep->details }}"</p>
                        </div>

                        <!-- Vendor Update Replacement Form -->
                        <form action="{{ route('vendor.replacements.status', $rep->id) }}" method="POST" class="pt-2 border-t border-gray-200 space-y-2">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Update Status</label>
                                    <select name="status" class="w-full text-xs rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-emerald-500 bg-white font-bold">
                                        <option value="pending" {{ $rep->status === 'pending' ? 'selected' : '' }}>⏳ Pending Review</option>
                                        <option value="approved" {{ $rep->status === 'approved' ? 'selected' : '' }}>✅ Approve Replacement</option>
                                        <option value="completed" {{ $rep->status === 'completed' ? 'selected' : '' }}>🎉 Replacement Shipped & Completed</option>
                                        <option value="rejected" {{ $rep->status === 'rejected' ? 'selected' : '' }}>❌ Reject Request</option>
                                    </select>
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Seller Response / Notes for Buyer</label>
                                    <input type="text" name="vendor_note" value="{{ old('vendor_note', $rep->vendor_note) }}" placeholder="e.g. Approved. We will ship a new replacement unit via BlueDart..." class="w-full text-xs rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-emerald-500">
                                </div>
                            </div>
                            <div class="flex justify-end pt-1">
                                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-xs transition">
                                    Save Replacement Status
                                </button>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
