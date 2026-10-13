@extends('layouts.vendor')

@section('title', 'Seller Center Dashboard')
@section('header_title', 'Vendor Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Store Welcome Header -->
    <div class="bg-gradient-to-r from-emerald-800 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-lg flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
            <span class="text-xs font-bold text-emerald-300 uppercase tracking-wider">Seller Center</span>
            <h2 class="text-2xl sm:text-3xl font-black mt-1">{{ $vendor->store_name }}</h2>
            <p class="text-xs sm:text-sm text-emerald-100/80 mt-1 max-w-xl">
                Here is your store's live performance, inventory status, and incoming customer fulfillment orders.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('vendor.products.create') }}" class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold rounded-xl text-xs transition shadow flex items-center gap-2">
                <i class="fa-solid fa-plus"></i>
                <span>Add Product</span>
            </a>
            <a href="{{ route('vendor.store', $vendor->slug) }}" target="_blank" class="px-5 py-2.5 bg-white/10 hover:bg-white/20 text-white font-bold rounded-xl text-xs border border-white/20 transition flex items-center gap-2">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Public Store</span>
            </a>
        </div>
    </div>

    <!-- Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Balance Card -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Available Balance</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-emerald-600 font-mono">₹{{ number_format($vendor->balance, 2) }}</div>
            <a href="{{ route('vendor.payouts.index') }}" class="text-[11px] font-bold text-emerald-700 hover:underline mt-2 inline-block">
                Request Payout &rarr;
            </a>
        </div>

        <!-- Total Sales -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Gross Sales</span>
                <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-gray-900 font-mono">₹{{ number_format($totalSales, 2) }}</div>
            <span class="text-[11px] text-gray-400 mt-2">Platform rate: {{ (int)$vendor->commission_rate }}%</span>
        </div>

        <!-- Pending Orders -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Pending Orders</span>
                <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-truck-ramp-box"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-amber-600 font-mono">{{ $pendingOrdersCount }}</div>
            <a href="{{ route('vendor.orders.index') }}?status=pending" class="text-[11px] font-bold text-amber-700 hover:underline mt-2 inline-block">
                Fulfill now &rarr;
            </a>
        </div>

        <!-- Total Products -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Total Products</span>
                <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-box"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-gray-900 font-mono">{{ $totalProductsCount }}</div>
            <a href="{{ route('vendor.products.index') }}" class="text-[11px] font-bold text-purple-700 hover:underline mt-2 inline-block">
                Manage Inventory &rarr;
            </a>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-gray-900">Recent Customer Packages</h3>
            <a href="{{ route('vendor.orders.index') }}" class="text-xs font-bold text-emerald-600 hover:underline">
                View All Orders
            </a>
        </div>

        @if($recentOrders->isEmpty())
            <div class="p-12 text-center text-gray-500 text-xs">
                <i class="fa-solid fa-inbox text-3xl text-gray-300 mb-2 block"></i>
                No customer orders received yet. Once customers purchase your items, they will show up here.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 text-gray-500 font-bold uppercase tracking-wider border-b border-gray-200">
                        <tr>
                            <th class="py-3.5 px-4">Master Order</th>
                            <th class="py-3.5 px-4">Customer</th>
                            <th class="py-3.5 px-4">Items</th>
                            <th class="py-3.5 px-4">Subtotal</th>
                            <th class="py-3.5 px-4">Net Payout</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($recentOrders as $ro)
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="py-3.5 px-4 font-mono font-bold text-indigo-600">
                                    {{ $ro->order->order_number }}
                                </td>
                                <td class="py-3.5 px-4 text-gray-700 font-medium">
                                    {{ $ro->order->customer_name }}
                                </td>
                                <td class="py-3.5 px-4 text-gray-600">
                                    {{ $ro->orderItems->sum('quantity') }} items
                                </td>
                                <td class="py-3.5 px-4 font-mono font-semibold text-gray-900">
                                    ₹{{ number_format($ro->subtotal, 2) }}
                                </td>
                                <td class="py-3.5 px-4 font-mono font-bold text-emerald-600">
                                    ₹{{ number_format($ro->vendor_earnings, 2) }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ match($ro->status) {
                                        'delivered' => 'bg-emerald-100 text-emerald-800',
                                        'shipped' => 'bg-blue-100 text-blue-800',
                                        'processing' => 'bg-indigo-100 text-indigo-800',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                        default => 'bg-amber-100 text-amber-800',
                                    } }}">
                                        {{ $ro->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('vendor.orders.show', $ro->id) }}" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white rounded-lg font-bold transition">
                                        Fulfill
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
