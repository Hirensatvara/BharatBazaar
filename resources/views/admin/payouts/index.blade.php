@extends('layouts.admin')

@section('title', 'Vendor Payout Requests')
@section('header_title', 'Payout Management')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Vendor Withdrawal Requests</h2>
            <p class="text-xs text-gray-500">Review, approve, and settle vendor store earnings</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 rounded-2xl border border-gray-200 flex items-center gap-2 text-xs">
        <a href="{{ route('admin.payouts.index') }}" class="px-3.5 py-1.5 rounded-lg font-bold {{ !request('status') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            All Requests
        </a>
        <a href="{{ route('admin.payouts.index', ['status' => 'pending']) }}" class="px-3.5 py-1.5 rounded-lg font-bold {{ request('status') === 'pending' ? 'bg-amber-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            Pending Action
        </a>
        <a href="{{ route('admin.payouts.index', ['status' => 'approved']) }}" class="px-3.5 py-1.5 rounded-lg font-bold {{ request('status') === 'approved' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            Settled / Approved
        </a>
        <a href="{{ route('admin.payouts.index', ['status' => 'rejected']) }}" class="px-3.5 py-1.5 rounded-lg font-bold {{ request('status') === 'rejected' ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            Rejected
        </a>
    </div>

    <!-- Payouts Table -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
        @if($payouts->isEmpty())
            <div class="p-12 text-center text-gray-500 text-xs">
                No payout requests matching your criteria.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 text-gray-500 font-bold uppercase tracking-wider border-b border-gray-200">
                        <tr>
                            <th class="py-3.5 px-4">Request #</th>
                            <th class="py-3.5 px-4">Vendor Store</th>
                            <th class="py-3.5 px-4">Requested Date</th>
                            <th class="py-3.5 px-4">Amount</th>
                            <th class="py-3.5 px-4">Payment Method</th>
                            <th class="py-3.5 px-4">Account Details</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($payouts as $p)
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="py-3.5 px-4 font-mono font-bold text-gray-700">#{{ $p->id }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="block font-bold text-gray-900">{{ $p->vendor->store_name }}</span>
                                    <span class="block text-[10px] text-gray-400">{{ $p->vendor->user->email }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-gray-500">{{ $p->created_at->format('M d, Y') }}</td>
                                <td class="py-3.5 px-4 font-mono font-black text-emerald-600 text-sm">
                                    ₹{{ number_format($p->amount, 2) }}
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-gray-700 uppercase text-[10px]">
                                    {{ str_replace('_', ' ', $p->payout_method) }}
                                </td>
                                <td class="py-3.5 px-4 text-gray-600 max-w-xs truncate" title="{{ $p->payout_details }}">
                                    {{ $p->payout_details }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ match($p->status) {
                                        'approved' => 'bg-emerald-100 text-emerald-800',
                                        'rejected' => 'bg-red-100 text-red-800',
                                        default => 'bg-amber-100 text-amber-800',
                                    } }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    @if($p->status === 'pending')
                                        <div class="flex items-center justify-end gap-2">
                                            <!-- Approve Form -->
                                            <form action="{{ route('admin.payouts.status', $p->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="approved">
                                                <input type="hidden" name="admin_note" value="Funds wired and settled.">
                                                <button type="submit" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-[11px] font-bold shadow-xs">
                                                    Approve & Pay
                                                </button>
                                            </form>

                                            <!-- Reject Form -->
                                            <form action="{{ route('admin.payouts.status', $p->id) }}" method="POST" onsubmit="return confirm('Reject request and return balance to vendor?');">
                                                @csrf
                                                <input type="hidden" name="status" value="rejected">
                                                <input type="hidden" name="admin_note" value="Banking details unverified or returned.">
                                                <button type="submit" class="px-3 py-1 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-[11px] font-bold">
                                                    Reject
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-[11px] text-gray-400">Processed</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-100">
                {{ $payouts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
