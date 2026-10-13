@extends('layouts.admin')

@section('title', 'Vendor Details - ' . $vendor->store_name)
@section('header_title', 'Vendor Management')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.vendors.index') }}" class="text-xs font-bold text-gray-500 hover:text-gray-900 flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to Vendors</span>
        </a>

        <a href="{{ route('vendor.store', $vendor->slug) }}" target="_blank" class="px-4 py-2 bg-white hover:bg-gray-50 text-indigo-700 border border-indigo-200 font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
            <span>View Public Storefront</span>
        </a>
    </div>

    <!-- Vendor Header Card -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200 shadow-xs flex flex-col sm:flex-row items-center sm:items-start justify-between gap-6">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 text-center sm:text-left">
            <div class="w-20 h-20 rounded-2xl bg-emerald-600 text-white flex items-center justify-center font-bold text-2xl overflow-hidden shrink-0 shadow-md">
                @if($vendor->logo)
                    <img src="{{ $vendor->logo }}" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr($vendor->store_name, 0, 1)) }}
                @endif
            </div>

            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <h2 class="text-xl font-bold text-gray-900">{{ $vendor->store_name }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ match($vendor->status) {
                        'approved' => 'bg-emerald-100 text-emerald-800',
                        'suspended' => 'bg-red-100 text-red-800',
                        default => 'bg-amber-100 text-amber-800',
                    } }}">
                        {{ $vendor->status }}
                    </span>
                </div>
                <p class="text-xs text-gray-500">Account Owner: <strong>{{ $vendor->user->name }}</strong> ({{ $vendor->user->email }})</p>
                <p class="text-xs text-gray-400">{{ $vendor->address ?? 'No physical address provided' }} | Phone: {{ $vendor->phone ?? 'N/A' }}</p>
            </div>
        </div>

        <div class="flex gap-4 sm:flex-col items-end">
            <div class="text-right">
                <span class="text-[11px] text-gray-400 uppercase font-bold block">Current Balance</span>
                <span class="text-2xl font-black font-mono text-emerald-600">₹{{ number_format($vendor->balance, 2) }}</span>
            </div>
        </div>
    </div>

    <!-- Settings Controls Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <!-- Commission Rate Settings Form -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs space-y-4">
            <h3 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-percent text-indigo-600"></i>
                <span>Platform Commission Rate</span>
            </h3>
            <p class="text-xs text-gray-500">Adjust the commission cut retained by the platform on this vendor's sales.</p>
            <form action="{{ route('admin.vendors.commission', $vendor->id) }}" method="POST" class="flex gap-3">
                @csrf
                <div class="relative flex-1">
                    <input type="number" step="0.5" min="0" max="100" name="commission_rate" value="{{ old('commission_rate', $vendor->commission_rate) }}" required class="w-full text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-mono font-bold">
                    <span class="absolute right-3.5 top-2.5 text-xs text-gray-400 font-bold">%</span>
                </div>
                <button type="submit" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-xs transition">
                    Save Fee
                </button>
            </form>
        </div>

        <!-- Account Status Toggle Form -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs space-y-4">
            <h3 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-shield-halved text-indigo-600"></i>
                <span>Account Approval & Status</span>
            </h3>
            <p class="text-xs text-gray-500">Change whether this store is active on the public marketplace.</p>
            <form action="{{ route('admin.vendors.status', $vendor->id) }}" method="POST" class="flex gap-3">
                @csrf
                <select name="status" class="flex-1 text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none bg-white font-bold">
                    <option value="approved" {{ $vendor->status === 'approved' ? 'selected' : '' }}>Approved & Active</option>
                    <option value="suspended" {{ $vendor->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    <option value="pending" {{ $vendor->status === 'pending' ? 'selected' : '' }}>Pending Review</option>
                </select>
                <button type="submit" class="px-4 py-2.5 bg-gray-900 hover:bg-gray-800 text-white font-bold rounded-xl text-xs shadow-xs transition">
                    Update Status
                </button>
            </form>
        </div>
    </div>

    <!-- Vendor's Products Table -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-gray-900">Products by {{ $vendor->store_name }} ({{ $vendor->products->count() }})</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 font-bold uppercase tracking-wider border-b border-gray-200">
                    <tr>
                        <th class="py-3.5 px-4">Product</th>
                        <th class="py-3.5 px-4">Category</th>
                        <th class="py-3.5 px-4">Price</th>
                        <th class="py-3.5 px-4">Stock</th>
                        <th class="py-3.5 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($vendor->products as $vp)
                        <tr class="hover:bg-gray-50/80 transition">
                            <td class="py-3.5 px-4 font-bold text-gray-900 flex items-center gap-3">
                                <img src="{{ $vp->featured_image }}" class="w-10 h-10 rounded-lg object-cover border border-gray-100">
                                <span>{{ $vp->name }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-gray-600">{{ $vp->category->name ?? '—' }}</td>
                            <td class="py-3.5 px-4 font-mono font-bold text-gray-900">₹{{ number_format($vp->price, 2) }}</td>
                            <td class="py-3.5 px-4">{{ $vp->stock }} units</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $vp->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $vp->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
