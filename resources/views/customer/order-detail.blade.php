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
        <div class="flex items-center gap-3">
            <a href="{{ route('order.invoice', $order->order_number) }}" target="_blank"
               class="px-3.5 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold rounded-xl text-xs transition border border-indigo-200 flex items-center gap-1.5 shadow-xs">
                <i class="fa-solid fa-file-invoice text-xs"></i>
                <span>Tax Invoice / Bill</span>
            </a>
            <a href="{{ route('customer.dashboard') }}" class="text-xs font-bold text-indigo-600 hover:underline">
                &larr; Back to Orders
            </a>
        </div>
    </div>

    <!-- Master Details Bar -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 mb-6 shadow-xs grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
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
            <div class="flex items-center gap-2 flex-wrap">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    <i class="fa-solid {{ $order->payment_status === 'paid' ? 'fa-circle-check text-emerald-600' : 'fa-clock text-amber-600' }}"></i>
                    {{ $order->payment_status === 'paid' ? 'Paid & Cleared' : 'Payment ' . ucfirst($order->payment_status) }} ({{ strtoupper($order->payment_gateway ?: $order->payment_method) }})
                </span>
                @if($order->payment_id)
                    <span class="text-[10px] text-gray-500 font-mono">ID: {{ Str::limit($order->payment_id, 14) }}</span>
                @endif
            </div>
            @if($order->payment_status !== 'paid' && $order->payment_method !== 'cod')
                <div class="mt-1.5">
                    <a href="{{ route('checkout.payment', $order->order_number) }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-[11px] shadow-xs transition">
                        <i class="fa-solid fa-lock text-[10px]"></i> Complete Online Payment
                    </a>
                </div>
            @endif
        </div>
        <div>
            <span class="text-gray-400 block font-semibold uppercase">Total Amount</span>
            <span class="font-mono font-black text-indigo-600 text-sm">₹{{ number_format($order->total_amount, 2) }}</span>
        </div>
    </div>

    <!-- 7-Day Replacement Policy Banner -->
    <div class="mb-8 p-5 rounded-2xl border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 {{ $order->isEligibleForReplacement() ? 'bg-emerald-50/70 border-emerald-200 text-emerald-900' : 'bg-slate-50 border-gray-200 text-gray-700' }}">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-xl {{ $order->isEligibleForReplacement() ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-200 text-gray-500' }} flex items-center justify-center shrink-0 text-base">
                <i class="fa-solid fa-rotate-left"></i>
            </div>
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider {{ $order->isEligibleForReplacement() ? 'text-emerald-900' : 'text-gray-900' }}">
                    BharatBazaar 7-Day Replacement Guarantee
                </h3>
                @if($order->isEligibleForReplacement())
                    <p class="text-xs text-emerald-800 mt-0.5 leading-relaxed">
                        This order is eligible for replacement until <strong>{{ $order->replacementDeadline()->format('M d, Y') }}</strong> ({{ $order->replacementDaysRemaining() }} day(s) remaining). If you received a defective, damaged, or incorrect item, click "Request Replacement" next to the product below.
                    </p>
                @else
                    <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">
                        The <strong>7-day replacement window</strong> for this order closed on <strong>{{ $order->replacementDeadline()->format('M d, Y') }}</strong>. Under marketplace policy, products cannot be replaced or returned after 7 days from order date.
                    </p>
                @endif
            </div>
        </div>
        <span class="px-3 py-1.5 rounded-xl text-xs font-bold shrink-0 {{ $order->isEligibleForReplacement() ? 'bg-emerald-600 text-white shadow-sm' : 'bg-gray-200 text-gray-600' }}">
            {{ $order->isEligibleForReplacement() ? 'Replacement Window Active' : 'Replacement Period Expired' }}
        </span>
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

                <div class="divide-y divide-gray-100 p-4 sm:p-6 space-y-4" x-data="{ replacementModal: false, selectedItem: null, selectedName: '' }">
                    @foreach($vo->orderItems as $item)
                        @php
                            $activeReplacement = $item->replacements->first();
                        @endphp
                        <div class="pt-4 first:pt-0">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-center gap-4">
                                    @if($item->product_image)
                                        <img src="{{ $item->product_image }}" referrerpolicy="no-referrer" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80';" class="w-14 h-14 rounded-xl object-cover border border-gray-100 shrink-0">
                                    @endif
                                    <div>
                                        <h4 class="text-xs sm:text-sm font-bold text-gray-900">{{ $item->product_name }}</h4>
                                        <p class="text-[11px] text-gray-500 font-mono">Qty: {{ $item->quantity }} × ₹{{ number_format($item->price, 2) }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between sm:justify-end gap-4">
                                    <span class="text-xs sm:text-sm font-bold font-mono text-gray-900">₹{{ number_format($item->total, 2) }}</span>

                                    <!-- Replacement Actions / Status -->
                                    <div>
                                        @if($activeReplacement)
                                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold uppercase tracking-wider {{ match($activeReplacement->status) {
                                                'approved' => 'bg-emerald-100 text-emerald-800',
                                                'completed' => 'bg-blue-100 text-blue-800',
                                                'rejected' => 'bg-red-100 text-red-800',
                                                default => 'bg-amber-100 text-amber-800',
                                            } }}">
                                                <i class="fa-solid fa-rotate-left mr-1"></i> Replacement: {{ ucfirst($activeReplacement->status) }}
                                            </span>
                                        @elseif($order->isEligibleForReplacement())
                                            <button type="button" @click="selectedItem = {{ $item->id }}; selectedName = '{{ addslashes($item->product_name) }}'; replacementModal = true" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-300 hover:border-emerald-600 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                                                <i class="fa-solid fa-rotate-left text-[11px]"></i>
                                                <span>Request 7-Day Replacement</span>
                                            </button>
                                        @else
                                            <span class="text-[11px] text-gray-400 font-medium flex items-center gap-1">
                                                <i class="fa-solid fa-lock text-[10px]"></i>
                                                <span>Replacement Closed (> 7 Days)</span>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if($activeReplacement)
                                <div class="mt-2.5 p-3 rounded-xl bg-gray-50 border border-gray-100 text-xs text-gray-600 space-y-1">
                                    <div class="flex items-center justify-between">
                                        <span class="font-bold text-gray-800">Reason: {{ $activeReplacement->reason }}</span>
                                        <span class="text-[11px] text-gray-400">{{ $activeReplacement->created_at->format('M d, Y') }}</span>
                                    </div>
                                    <p class="text-gray-600 italic">"{{ $activeReplacement->details }}"</p>
                                    @if($activeReplacement->vendor_note)
                                        <div class="pt-1 text-emerald-700 font-medium">
                                            <strong>Seller Response:</strong> {{ $activeReplacement->vendor_note }}
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach

                    <!-- Replacement Request Modal -->
                    <div x-show="replacementModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs" style="display: none;">
                        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-gray-200" @click.away="replacementModal = false">
                            <div class="flex items-center justify-between border-b border-gray-100 pb-3 mb-4">
                                <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                                    <i class="fa-solid fa-rotate-left text-emerald-600"></i>
                                    <span>Request 7-Day Replacement</span>
                                </h3>
                                <button type="button" @click="replacementModal = false" class="text-gray-400 hover:text-gray-600">
                                    <i class="fa-solid fa-xmark text-lg"></i>
                                </button>
                            </div>

                            <form action="{{ route('customer.order.replacement', $order->order_number) }}" method="POST">
                                @csrf
                                <input type="hidden" name="order_item_id" :value="selectedItem">

                                <div class="space-y-4">
                                    <div class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-200 text-xs text-emerald-900">
                                        <p class="font-bold mb-1">Product: <span x-text="selectedName" class="text-emerald-950"></span></p>
                                        <p class="text-[11px] text-emerald-800">
                                            Eligible for free replacement within 7 days. Replacements are processed directly by the verified store vendor.
                                        </p>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Reason for Replacement *</label>
                                        <select name="reason" required class="w-full text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                                            <option value="">Select a reason...</option>
                                            <option value="Damaged during transit">📦 Damaged during transit / Broken on arrival</option>
                                            <option value="Defective / Not working">⚙️ Defective / Not functioning properly</option>
                                            <option value="Wrong item received">🔄 Wrong item or color received</option>
                                            <option value="Missing accessories / parts">🧩 Missing accessories or parts</option>
                                            <option value="Quality not as expected">⚠️ Quality not as expected / Inconsistent</option>
                                            <option value="Other">📝 Other reason</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Detailed Explanation *</label>
                                        <textarea name="details" rows="3" required placeholder="Please describe the defect or issue in detail..." class="w-full text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
                                    </div>
                                </div>

                                <div class="mt-6 flex justify-end gap-3 pt-3 border-t border-gray-100">
                                    <button type="button" @click="replacementModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition">
                                        Cancel
                                    </button>
                                    <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-md transition flex items-center gap-1.5">
                                        <i class="fa-solid fa-paper-plane"></i>
                                        <span>Submit Replacement Request</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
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
