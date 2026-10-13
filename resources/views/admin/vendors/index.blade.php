@extends('layouts.admin')

@section('title', 'Vendors Management')
@section('header_title', 'Marketplace Vendors')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Vendors & Storefronts</h2>
            <p class="text-xs text-gray-500">Approve new sellers, configure commission fees, and monitor stores</p>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="bg-white p-4 rounded-2xl border border-gray-200 flex flex-col sm:flex-row justify-between gap-4">
        <form action="{{ route('admin.vendors.index') }}" method="GET" class="flex-1 max-w-md relative">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by store name, owner, or email..." class="w-full text-xs rounded-xl border border-gray-300 pl-10 pr-4 py-2 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-2.5 text-gray-400 text-xs"></i>
        </form>

        <div class="flex items-center gap-2 text-xs">
            <a href="{{ route('admin.vendors.index') }}" class="px-3 py-1.5 rounded-lg font-bold {{ !request('status') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                All Vendors
            </a>
            <a href="{{ route('admin.vendors.index', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-lg font-bold {{ request('status') === 'pending' ? 'bg-amber-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Pending Review
            </a>
            <a href="{{ route('admin.vendors.index', ['status' => 'approved']) }}" class="px-3 py-1.5 rounded-lg font-bold {{ request('status') === 'approved' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Approved
            </a>
            <a href="{{ route('admin.vendors.index', ['status' => 'suspended']) }}" class="px-3 py-1.5 rounded-lg font-bold {{ request('status') === 'suspended' ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Suspended
            </a>
        </div>
    </div>

    <!-- Vendors Table -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 font-bold uppercase tracking-wider border-b border-gray-200">
                    <tr>
                        <th class="py-3.5 px-4">Store</th>
                        <th class="py-3.5 px-4">Owner / Account</th>
                        <th class="py-3.5 px-4">Products</th>
                        <th class="py-3.5 px-4">Commission</th>
                        <th class="py-3.5 px-4">Wallet Balance</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Moderation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($vendors as $v)
                        <tr class="hover:bg-gray-50/80 transition">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ strtoupper(substr($v->store_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900 hover:text-indigo-600">
                                            <a href="{{ route('admin.vendors.show', $v->id) }}">{{ $v->store_name }}</a>
                                        </h4>
                                        <a href="{{ route('vendor.store', $v->slug) }}" target="_blank" class="text-[10px] text-gray-400 hover:text-gray-600 flex items-center gap-1">
                                            <span>/shop/{{ $v->slug }}</span>
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[8px]"></i>
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="block font-medium text-gray-900">{{ $v->user->name ?? 'N/A' }}</span>
                                <span class="block text-[11px] text-gray-500">{{ $v->user->email ?? 'N/A' }}</span>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-gray-700">
                                {{ $v->products_count }} items
                            </td>
                            <td class="py-3.5 px-4 font-mono font-bold text-indigo-600">
                                {{ (int)$v->commission_rate }}%
                            </td>
                            <td class="py-3.5 px-4 font-mono font-bold text-emerald-600">
                                ₹{{ number_format($v->balance, 2) }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ match($v->status) {
                                    'approved' => 'bg-emerald-100 text-emerald-800',
                                    'suspended' => 'bg-red-100 text-red-800',
                                    default => 'bg-amber-100 text-amber-800',
                                } }}">
                                    {{ $v->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($v->status === 'pending')
                                        <form action="{{ route('admin.vendors.status', $v->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="px-2.5 py-1 bg-emerald-600 text-white rounded-lg text-[11px] font-bold hover:bg-emerald-700">
                                                Approve
                                            </button>
                                        </form>
                                    @elseif($v->status === 'approved')
                                        <form action="{{ route('admin.vendors.status', $v->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="suspended">
                                            <button type="submit" class="px-2.5 py-1 bg-red-50 text-red-600 rounded-lg text-[11px] font-bold hover:bg-red-100">
                                                Suspend
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.vendors.status', $v->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[11px] font-bold hover:bg-emerald-100">
                                                Reactivate
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.vendors.show', $v->id) }}" class="p-1.5 text-gray-400 hover:text-indigo-600">
                                        <i class="fa-solid fa-gear"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $vendors->links() }}
        </div>
    </div>
</div>
@endsection
