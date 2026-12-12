@extends('layouts.vendor')

@section('title', 'Incoming Orders')
@section('header_title', 'Customer Orders')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Store Orders</h2>
            <p class="text-xs text-gray-500">Orders placed by customers for your store's items</p>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs">
        <a href="{{ route('vendor.orders.index') }}" class="px-3.5 py-2 rounded-xl font-bold {{ !request('status') ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-gray-700 hover:bg-gray-50 border border-gray-200' }}">
            All Packages
        </a>
        <a href="{{ route('vendor.orders.index', ['status' => 'pending']) }}" class="px-3.5 py-2 rounded-xl font-bold {{ request('status') === 'pending' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-gray-700 hover:bg-gray-50 border border-gray-200' }}">
            Pending
        </a>
        <a href="{{ route('vendor.orders.index', ['status' => 'processing']) }}" class="px-3.5 py-2 rounded-xl font-bold {{ request('status') === 'processing' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-gray-700 hover:bg-gray-50 border border-gray-200' }}">
            Processing
        </a>
        <a href="{{ route('vendor.orders.index', ['status' => 'shipped']) }}" class="px-3.5 py-2 rounded-xl font-bold {{ request('status') === 'shipped' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-gray-700 hover:bg-gray-50 border border-gray-200' }}">
            Shipped
        </a>
        <a href="{{ route('vendor.orders.index', ['status' => 'delivered']) }}" class="px-3.5 py-2 rounded-xl font-bold {{ request('status') === 'delivered' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-gray-700 hover:bg-gray-50 border border-gray-200' }}">
            Delivered
        </a>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
        @if($orders->isEmpty())
            <div class="p-12 text-center text-gray-500 text-xs">
                <i class="fa-solid fa-box-open text-gray-300 text-3xl mb-2 block"></i>
                No customer orders found in this category.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 text-gray-500 font-bold uppercase tracking-wider border-b border-gray-200">
                        <tr>
                            <th class="py-3.5 px-4">Order ID</th>
                            <th class="py-3.5 px-4">Date</th>
                            <th class="py-3.5 px-4">Customer</th>
                            <th class="py-3.5 px-4">Items</th>
                            <th class="py-3.5 px-4">Subtotal</th>
                            <th class="py-3.5 px-4">Platform Fee</th>
                            <th class="py-3.5 px-4">Your Payout</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Fulfillment</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($orders as $o)
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="py-3.5 px-4">
                                    <div class="font-mono font-bold text-indigo-600">
                                        {{ $o->order->order_number }}
                                    </div>
                                    <div class="text-[10px] mt-0.5">
                                        @if($o->order->payment_status === 'paid')
                                            <span class="text-emerald-700 font-bold inline-flex items-center gap-1">
                                                <i class="fa-solid fa-circle-check text-[9px]"></i> Paid ({{ strtoupper($o->order->payment_gateway ?? 'Online') }})
                                            </span>
                                        @else
                                            <span class="text-amber-700 font-medium inline-flex items-center gap-1">
                                                <i class="fa-solid fa-clock text-[9px]"></i> {{ strtoupper($o->order->payment_method) }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-gray-500">
                                    {{ $o->created_at->format('M d, Y') }}
                                </td>
                                <td class="py-3.5 px-4 font-medium text-gray-900">
                                    {{ $o->order->customer_name }}
                                </td>
                                <td class="py-3.5 px-4 text-gray-600">
                                    {{ $o->orderItems->sum('quantity') }} items
                                </td>
                                <td class="py-3.5 px-4 font-mono font-semibold text-gray-900">
                                    ₹{{ number_format($o->subtotal, 2) }}
                                </td>
                                <td class="py-3.5 px-4 font-mono text-red-500">
                                    -₹{{ number_format($o->commission_amount, 2) }} ({{ (int)$o->commission_rate }}%)
                                </td>
                                <td class="py-3.5 px-4 font-mono font-bold text-emerald-600">
                                    +₹{{ number_format($o->vendor_earnings, 2) }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ match($o->status) {
                                        'delivered' => 'bg-emerald-100 text-emerald-800',
                                        'shipped' => 'bg-blue-100 text-blue-800',
                                        'processing' => 'bg-indigo-100 text-indigo-800',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                        default => 'bg-amber-100 text-amber-800',
                                    } }}">
                                        {{ $o->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('vendor.orders.show', $o->id) }}" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white rounded-lg font-bold transition">
                                        Manage
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-100">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
