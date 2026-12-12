@extends('layouts.app')

@section('title', 'My Account')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-black text-gray-900">Customer Account</h1>
        <p class="text-xs text-gray-500 mt-1">Manage your order history, track deliveries, and update profile settings</p>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">Total Purchases</span>
            <div class="text-2xl font-black text-gray-900 font-mono">₹{{ number_format($totalSpent, 2) }}</div>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">Total Orders</span>
            <div class="text-2xl font-black text-gray-900 font-mono">{{ $orders->total() }}</div>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">Delivered Orders</span>
            <div class="text-2xl font-black text-emerald-600 font-mono">{{ $completedOrdersCount }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Orders History Table (8 cols) -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-base font-bold text-gray-900">Order History</h2>
                <span class="text-xs text-gray-400">{{ $orders->total() }} total</span>
            </div>

            @if($orders->isEmpty())
                <div class="p-12 text-center">
                    <i class="fa-solid fa-receipt text-gray-300 text-3xl mb-3"></i>
                    <h3 class="text-sm font-bold text-gray-900">No orders placed yet</h3>
                    <p class="text-xs text-gray-500 mt-1 mb-4">When you place an order, it will appear here with package tracking.</p>
                    <a href="{{ route('products.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold shadow-xs">
                        Start Shopping
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 text-gray-500 font-bold uppercase tracking-wider border-b border-gray-200">
                            <tr>
                                <th class="py-3.5 px-4">Order ID</th>
                                <th class="py-3.5 px-4">Date</th>
                                <th class="py-3.5 px-4">Vendors</th>
                                <th class="py-3.5 px-4">Amount</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($orders as $o)
                                <tr class="hover:bg-gray-50/80 transition">
                                    <td class="py-3.5 px-4 font-mono font-bold text-indigo-600">
                                        <a href="{{ route('customer.order', $o->order_number) }}">{{ $o->order_number }}</a>
                                    </td>
                                    <td class="py-3.5 px-4 text-gray-500">
                                        {{ $o->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($o->vendorOrders as $vo)
                                                <span class="bg-gray-100 text-gray-700 px-2 py-0.5 rounded text-[10px] font-medium">
                                                    {{ $vo->vendor->store_name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 font-mono font-bold text-gray-900">
                                        ₹{{ number_format($o->total_amount, 2) }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="space-y-1">
                                            <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $o->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                                {{ $o->status }}
                                            </span>
                                            @if($o->isEligibleForReplacement())
                                                <div>
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200">
                                                        <i class="fa-solid fa-rotate-left text-[9px]"></i> 7D Replace ({{ $o->replacementDaysRemaining() }}d left)
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <a href="{{ route('customer.order', $o->order_number) }}" class="text-indigo-600 hover:text-indigo-900 font-bold">
                                            Details & Tracking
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

        <!-- Profile Settings (4 cols) -->
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-gray-200 shadow-xs space-y-4">
            <h2 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3">Delivery Profile</h2>

            <form action="{{ route('customer.profile.update') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                </div>

                <div>
                    <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Email Address (Read-only)</label>
                    <input type="email" value="{{ $user->email }}" disabled class="w-full rounded-xl border border-gray-200 bg-gray-50 py-2 px-3 text-gray-500">
                </div>

                <div>
                    <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Contact Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="10" placeholder="10-digit mobile number" class="w-full rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                </div>

                <div>
                    <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Default Shipping Address</label>
                    <textarea name="address" rows="3" placeholder="Apartment, Street, City, ZIP" class="w-full rounded-xl border border-gray-300 py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">{{ old('address', $user->address) }}</textarea>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-xs transition">
                    Save Delivery Details
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
