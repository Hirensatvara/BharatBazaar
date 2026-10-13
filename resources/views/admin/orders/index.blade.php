@extends('layouts.admin')

@section('title', 'Platform Orders')
@section('header_title', 'All Orders')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Platform Orders & Routing</h2>
            <p class="text-xs text-gray-500">Monitor all customer orders across multiple vendors</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 rounded-2xl border border-gray-200 flex flex-col sm:flex-row justify-between gap-4">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex-1 max-w-md relative">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by order number, buyer name, or email..." class="w-full text-xs rounded-xl border border-gray-300 pl-10 pr-4 py-2 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-2.5 text-gray-400 text-xs"></i>
        </form>

        <div class="flex items-center gap-2 text-xs">
            <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 rounded-lg font-bold {{ !request('status') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                All Orders
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="px-3 py-1.5 rounded-lg font-bold {{ request('status') === 'processing' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Processing
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'completed']) }}" class="px-3 py-1.5 rounded-lg font-bold {{ request('status') === 'completed' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Completed
            </a>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 font-bold uppercase tracking-wider border-b border-gray-200">
                    <tr>
                        <th class="py-3.5 px-4">Order Number</th>
                        <th class="py-3.5 px-4">Date</th>
                        <th class="py-3.5 px-4">Buyer</th>
                        <th class="py-3.5 px-4">Vendors Involved</th>
                        <th class="py-3.5 px-4">Total Amount</th>
                        <th class="py-3.5 px-4">Payment</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($orders as $o)
                        <tr class="hover:bg-gray-50/80 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-indigo-600">
                                <a href="{{ route('admin.orders.show', $o->id) }}">{{ $o->order_number }}</a>
                            </td>
                            <td class="py-3.5 px-4 text-gray-500">{{ $o->created_at->format('M d, Y') }}</td>
                            <td class="py-3.5 px-4">
                                <span class="block font-medium text-gray-900">{{ $o->customer_name }}</span>
                                <span class="block text-[11px] text-gray-500">{{ $o->city }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($o->vendorOrders as $vo)
                                        <span class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded text-[10px] font-bold">
                                            {{ $vo->vendor->store_name }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-mono font-black text-gray-900">
                                ₹{{ number_format($o->total_amount, 2) }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $o->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $o->payment_status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ match($o->status) {
                                    'completed' => 'bg-emerald-100 text-emerald-800',
                                    'processing' => 'bg-indigo-100 text-indigo-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                    default => 'bg-amber-100 text-amber-800',
                                } }}">
                                    {{ $o->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('admin.orders.show', $o->id) }}" class="text-indigo-600 hover:text-indigo-900 font-bold">
                                    View Split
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
    </div>
</div>
@endsection
