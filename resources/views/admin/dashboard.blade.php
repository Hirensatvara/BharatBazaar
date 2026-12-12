
@extends('layouts.admin')

@section('title', 'Platform Dashboard')
@section('header_title', 'Platform Management Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Platform KPIs Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Platform Revenue / Commission -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Platform Earnings</span>
                <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-indigo-600 font-mono">₹{{ number_format($totalCommissionEarned, 2) }}</div>
            <span class="text-[11px] text-gray-400 mt-2">Net platform commission retained</span>
        </div>

        <!-- Total Platform GMV -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Gross Platform GMV</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-gray-900 font-mono">₹{{ number_format($totalSales, 2) }}</div>
            <span class="text-[11px] text-gray-400 mt-2">Across all active vendors</span>
        </div>

        <!-- Active Vendors -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Marketplace Vendors</span>
                <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-store"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-gray-900 font-mono">{{ $approvedVendors }} Active</div>
            <div class="mt-2 text-[11px]">
                @if($pendingVendors > 0)
                    <a href="{{ route('admin.vendors.index') }}?status=pending" class="text-amber-600 font-bold hover:underline">
                        {{ $pendingVendors }} pending approval &rarr;
                    </a>
                @else
                    <span class="text-gray-400">0 pending review</span>
                @endif
            </div>
        </div>

        <!-- Total Orders -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Customer Orders</span>
                <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-gray-900 font-mono">{{ $totalOrders }}</div>
            <span class="text-[11px] text-gray-400 mt-2">{{ $totalCustomers }} registered shoppers</span>
        </div>
    </div>

    <!-- Tables Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Recent Orders (8 cols) -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-900">Recent Platform Transactions</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-indigo-600 hover:underline">
                    View All Orders
                </a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="p-12 text-center text-gray-500 text-xs">
                    No transactions recorded on the platform yet.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 text-gray-500 font-bold uppercase tracking-wider border-b border-gray-200">
                            <tr>
                                <th class="py-3.5 px-4">Order Number</th>
                                <th class="py-3.5 px-4">Buyer</th>
                                <th class="py-3.5 px-4">Vendors Involved</th>
                                <th class="py-3.5 px-4">Amount</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($recentOrders as $ro)
                                <tr class="hover:bg-gray-50/80 transition">
                                    <td class="py-3.5 px-4 font-mono font-bold text-indigo-600">
                                        <a href="{{ route('admin.orders.show', $ro->id) }}">{{ $ro->order_number }}</a>
                                    </td>
                                    <td class="py-3.5 px-4 text-gray-800 font-medium">
                                        {{ $ro->customer_name }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($ro->vendorOrders as $vo)
                                                <span class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded text-[10px] font-bold">
                                                    {{ $vo->vendor->store_name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 font-mono font-bold text-gray-900">
                                        ₹{{ number_format($ro->total_amount, 2) }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $ro->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $ro->status }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <a href="{{ route('admin.orders.show', $ro->id) }}" class="text-indigo-600 hover:text-indigo-900 font-bold">
                                            Review
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Top Vendors Leaderboard (4 cols) -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-900">Top Vendors</h3>
                <a href="{{ route('admin.vendors.index') }}" class="text-xs font-bold text-indigo-600 hover:underline">
                    All Vendors
                </a>
            </div>

            <div class="divide-y divide-gray-100">
                @foreach($topVendors as $tv)
                    <div class="p-4 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-xs shrink-0">
                                {{ strtoupper(substr($tv->store_name, 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-gray-900">{{ $tv->store_name }}</h4>
                                <span class="text-[10px] text-gray-400">{{ $tv->products_count }} active products</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="block text-xs font-mono font-bold text-gray-900">
                                ₹{{ number_format($tv->vendor_orders_sum_subtotal ?? 0, 2) }}
                            </span>
                            <span class="text-[10px] text-emerald-600 font-semibold">{{ (int)$tv->commission_rate }}% Fee</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
