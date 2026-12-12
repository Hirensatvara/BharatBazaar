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
        <a href="{{ route('order.invoice', $order->order_number) }}" target="_blank"
           class="px-3.5 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold rounded-xl text-xs transition border border-indigo-200 flex items-center gap-1.5 shadow-xs">
            <i class="fa-solid fa-file-invoice text-xs"></i>
            <span>View Official Product Bill</span>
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

    <!-- Payment Gateway & Clearance Overview -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 pb-3">
            <h3 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                <i class="fa-solid fa-credit-card text-indigo-600"></i>
                <span>Payment Gateway & Clearance Details</span>
            </h3>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.payments.index', ['q' => $order->order_number]) }}" class="text-xs text-indigo-600 hover:text-indigo-800 font-bold flex items-center gap-1">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i> View in Gateway Center
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-xs">
            <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                <span class="text-gray-400 block uppercase font-bold text-[10px] mb-1">Gateway Provider</span>
                <span class="font-bold text-gray-900 flex items-center gap-1.5">
                    @if(strtolower($order->payment_method ?? '') === 'cod' || strtolower($order->payment_gateway ?? '') === 'cod')
                        <i class="fa-solid fa-truck text-amber-600"></i> Cash on Delivery (COD)
                    @else
                        <i class="fa-solid fa-shield-halved text-blue-600"></i> Razorpay Payment Gateway
                    @endif
                </span>
            </div>

            <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                <span class="text-gray-400 block uppercase font-bold text-[10px] mb-1">Gateway Payment ID</span>
                <span class="font-mono font-bold text-gray-800 block truncate" title="{{ $order->payment_id ?? 'None' }}">
                    {{ $order->payment_id ?: 'Pending / Unassigned' }}
                </span>
            </div>

            <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                <span class="text-gray-400 block uppercase font-bold text-[10px] mb-1">Payment Status</span>
                @if($order->payment_status === 'paid')
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">
                        <i class="fa-solid fa-circle-check"></i> Paid & Verified
                    </span>
                @elseif($order->payment_status === 'pending')
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">
                        <i class="fa-solid fa-clock"></i> Awaiting Payment
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800">
                        <i class="fa-solid fa-circle-xmark"></i> {{ ucfirst($order->payment_status) }}
                    </span>
                @endif
            </div>

            <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                <span class="text-gray-400 block uppercase font-bold text-[10px] mb-1">Clearance Timestamp</span>
                <span class="font-medium text-gray-800">
                    {{ $order->paid_at ? \Carbon\Carbon::parse($order->paid_at)->format('M d, Y h:i A') : 'Not yet captured' }}
                </span>
            </div>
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

    <!-- 7-Day Replacement Requests & Oversight (Admin) -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                <i class="fa-solid fa-rotate-left text-indigo-600"></i>
                <span>7-Day Return & Replacement Requests (Admin Oversight)</span>
            </h3>
            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $order->isEligibleForReplacement() ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                {{ $order->isEligibleForReplacement() ? '7-Day Window Open (' . $order->replacementDaysRemaining() . ' days left)' : 'Replacement Window Expired (> 7 Days)' }}
            </span>
        </div>

        @if($order->replacements->isEmpty())
            <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 text-xs text-gray-500 flex items-center justify-between">
                <span>No replacement requests submitted by customer for this order.</span>
                <span class="text-[11px] font-semibold text-gray-400">7-Day Strict Policy</span>
            </div>
        @else
            <div class="space-y-4">
                @foreach($order->replacements as $rep)
                    <div class="p-4 rounded-xl border border-gray-200 bg-slate-50 space-y-3 text-xs">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-200/60 pb-2">
                            <div>
                                <span class="font-bold text-gray-900 text-sm">{{ $rep->orderItem->product_name ?? 'Ordered Product' }}</span>
                                <span class="text-gray-400 block text-[11px]">Seller: <strong>{{ $rep->vendor->store_name ?? 'Vendor' }}</strong> | Requested: {{ $rep->created_at->format('M d, Y - h:i A') }}</span>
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

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <span class="font-bold text-gray-700">Reason:</span>
                                <span class="text-gray-800">{{ $rep->reason }}</span>
                            </div>
                            @if($rep->vendor_note)
                                <div>
                                    <span class="font-bold text-emerald-800">Seller Note:</span>
                                    <span class="text-emerald-700">{{ $rep->vendor_note }}</span>
                                </div>
                            @endif
                        </div>

                        <div>
                            <span class="font-bold text-gray-700">Customer Explanation:</span>
                            <p class="text-gray-600 italic bg-white p-2.5 rounded-lg border border-gray-200 mt-1">"{{ $rep->details }}"</p>
                        </div>

                        <!-- Admin Status Override Form -->
                        <form action="{{ route('admin.replacements.status', $rep->id) }}" method="POST" class="pt-2 border-t border-gray-200 space-y-2">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Admin Status Action</label>
                                    <select name="status" class="w-full text-xs rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 bg-white font-bold">
                                        <option value="pending" {{ $rep->status === 'pending' ? 'selected' : '' }}>Pending Review</option>
                                        <option value="approved" {{ $rep->status === 'approved' ? 'selected' : '' }}>Approve Replacement</option>
                                        <option value="completed" {{ $rep->status === 'completed' ? 'selected' : '' }}>Complete Replacement</option>
                                        <option value="rejected" {{ $rep->status === 'rejected' ? 'selected' : '' }}>Reject Request</option>
                                    </select>
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Admin Internal / Customer Note</label>
                                    <input type="text" name="admin_note" value="{{ old('admin_note', $rep->admin_note) }}" placeholder="Admin remarks..." class="w-full text-xs rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600">
                                </div>
                            </div>
                            <div class="flex justify-end pt-1">
                                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-xs transition">
                                    Update Replacement (Admin)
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
