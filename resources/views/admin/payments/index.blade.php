@extends('layouts.admin')

@section('title', 'Payment Gateway & Transactions')
@section('header_title', 'Payment Gateway')

@section('content')
<div class="space-y-6">
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="fa-solid fa-credit-card text-indigo-600"></i>
                Razorpay Payment Gateway & Clearance Center
            </h2>
            <p class="text-xs text-gray-500">Razorpay payment gateway monitoring, signature verification, and transaction audit trails</p>
        </div>
        <div class="flex items-center gap-2">
            @if($metrics['is_configured'])
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Razorpay Connected ({{ strtoupper($metrics['gateway_mode']) }})
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    Razorpay Sandbox ({{ strtoupper($metrics['gateway_mode']) }})
                </span>
            @endif
        </div>
    </div>

    <!-- Financial & Gateway Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Platform GMV -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl font-bold shrink-0">
                ₹
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider block">Total Volume (GMV)</span>
                <span class="text-xl font-extrabold text-gray-900">₹{{ number_format($metrics['total_volume'], 2) }}</span>
                <span class="text-[11px] text-gray-400 block mt-0.5">Online + COD transactions</span>
            </div>
        </div>

        <!-- Online Gateway Volume -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider block">Razorpay Online</span>
                <span class="text-xl font-extrabold text-emerald-600">₹{{ number_format($metrics['online_volume'], 2) }}</span>
                <span class="text-[11px] text-emerald-600/80 block mt-0.5">Razorpay verified captures</span>
            </div>
        </div>

        <!-- COD Volume -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-hand-holding-dollar"></i>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider block">Cash on Delivery</span>
                <span class="text-xl font-extrabold text-amber-600">₹{{ number_format($metrics['cod_volume'], 2) }}</span>
                <span class="text-[11px] text-amber-600/80 block mt-0.5">Collected on doorstep</span>
            </div>
        </div>

        <!-- Clearance Success Rate -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider block">Clearance Rate</span>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-xl font-extrabold text-gray-900">{{ $metrics['success_rate'] }}%</span>
                    <span class="text-xs text-gray-400">({{ $metrics['successful_count'] }}/{{ $metrics['total_transactions'] }})</span>
                </div>
                <span class="text-[11px] text-gray-400 block mt-0.5">Verified payment captures</span>
            </div>
        </div>
    </div>

    <!-- Gateway Integration Config Details -->
    <div class="bg-gradient-to-r from-gray-900 via-blue-950 to-slate-900 rounded-2xl p-6 text-white shadow-md">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-white/10 pb-4 mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-500/20 text-blue-300 border border-blue-400/30 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm tracking-wide text-white">Razorpay Payment Gateway Integration</h3>
                    <p class="text-xs text-blue-200/70">Single unified online payment processor + Cash on Delivery (COD) support</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-2.5 py-1 rounded-md bg-white/10 text-white text-xs font-mono font-bold flex items-center gap-1.5">
                    <i class="fa-solid fa-credit-card text-blue-300"></i> Razorpay Checkout JS
                </span>
                <span class="px-2.5 py-1 rounded-md bg-white/10 text-white text-xs font-mono font-bold flex items-center gap-1.5">
                    <i class="fa-solid fa-key text-emerald-300"></i> HMAC-SHA256 Signature
                </span>
                <span class="px-2.5 py-1 rounded-md bg-white/10 text-white text-xs font-mono font-bold flex items-center gap-1.5">
                    <i class="fa-solid fa-truck text-amber-300"></i> Cash on Delivery (COD)
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            <div class="bg-white/5 rounded-xl p-3 border border-white/10">
                <span class="text-gray-400 block mb-1">Active Gateway</span>
                <span class="font-bold text-white block truncate">Razorpay Orders & Checkout API</span>
            </div>
            <div class="bg-white/5 rounded-xl p-3 border border-white/10">
                <span class="text-gray-400 block mb-1">Merchant Display Name</span>
                <span class="font-mono text-blue-300 block truncate">{{ $metrics['merchant_name'] }}</span>
            </div>
            <div class="bg-white/5 rounded-xl p-3 border border-white/10">
                <span class="text-gray-400 block mb-1">Razorpay Key ID</span>
                <span class="font-mono {{ $metrics['is_configured'] ? 'text-emerald-300' : 'text-amber-300' }} block truncate">
                    {{ $metrics['key_id_masked'] ?? 'Not Set (.env RAZORPAY_KEY_ID)' }}
                </span>
            </div>
            <div class="bg-white/5 rounded-xl p-3 border border-white/10">
                <span class="text-gray-400 block mb-1">Environment / Currency</span>
                <span class="font-bold text-emerald-400 block">{{ strtoupper($metrics['gateway_mode']) }} / {{ $metrics['currency'] }}</span>
            </div>
        </div>
    </div>

    <!-- Filters and Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-gray-200 flex flex-col md:flex-row justify-between items-stretch md:items-center gap-4">
        <form action="{{ route('admin.payments.index') }}" method="GET" class="flex-1 max-w-lg relative">
            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Search by Transaction ID, Razorpay ID, Order #, buyer name, or email..."
                   class="w-full text-xs rounded-xl border border-gray-300 pl-10 pr-4 py-2.5 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-gray-400 text-xs"></i>
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            @if(request('gateway'))
                <input type="hidden" name="gateway" value="{{ request('gateway') }}">
            @endif
        </form>

        <div class="flex flex-wrap items-center gap-2 text-xs">
            <a href="{{ route('admin.payments.index') }}"
               class="px-3 py-1.5 rounded-lg font-bold transition {{ !request('status') && !request('gateway') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                All Transactions
            </a>
            <a href="{{ route('admin.payments.index', array_merge(request()->query(), ['status' => 'success'])) }}"
               class="px-3 py-1.5 rounded-lg font-bold transition {{ request('status') === 'success' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <i class="fa-solid fa-circle-check mr-1 text-[10px]"></i> Verified (Success)
            </a>
            <a href="{{ route('admin.payments.index', array_merge(request()->query(), ['status' => 'pending'])) }}"
               class="px-3 py-1.5 rounded-lg font-bold transition {{ request('status') === 'pending' ? 'bg-amber-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <i class="fa-solid fa-clock mr-1 text-[10px]"></i> Pending
            </a>
            <a href="{{ route('admin.payments.index', array_merge(request()->query(), ['gateway' => 'razorpay'])) }}"
               class="px-3 py-1.5 rounded-lg font-bold transition {{ request('gateway') === 'razorpay' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Razorpay
            </a>
            <a href="{{ route('admin.payments.index', array_merge(request()->query(), ['gateway' => 'cod'])) }}"
               class="px-3 py-1.5 rounded-lg font-bold transition {{ request('gateway') === 'cod' ? 'bg-amber-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                COD
            </a>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 font-bold uppercase tracking-wider border-b border-gray-200">
                    <tr>
                        <th class="py-3.5 px-4">Transaction ID</th>
                        <th class="py-3.5 px-4">Order Ref</th>
                        <th class="py-3.5 px-4">Payer / Customer</th>
                        <th class="py-3.5 px-4">Gateway & Method</th>
                        <th class="py-3.5 px-4">Amount</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Paid At / Date</th>
                        <th class="py-3.5 px-4 text-right">Clearance Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transactions as $txn)
                        <tr class="hover:bg-gray-50/80 transition">
                            <!-- Transaction ID & Gateway Payment ID -->
                            <td class="py-3.5 px-4">
                                <span class="font-mono font-bold text-gray-900 block">{{ $txn->transaction_id }}</span>
                                @if($txn->gateway_payment_id)
                                    <span class="font-mono text-[11px] text-gray-400 block truncate max-w-[140px]" title="{{ $txn->gateway_payment_id }}">
                                        Ref: {{ $txn->gateway_payment_id }}
                                    </span>
                                @endif
                            </td>

                            <!-- Order Link -->
                            <td class="py-3.5 px-4">
                                @if($txn->order)
                                    <a href="{{ route('admin.orders.show', $txn->order->id) }}" class="font-mono font-bold text-indigo-600 hover:underline block">
                                        {{ $txn->order->order_number }}
                                    </a>
                                    <span class="text-[11px] text-gray-400 block">{{ $txn->order->items->count() ?? 1 }} item(s)</span>
                                @else
                                    <span class="text-gray-400 italic">Order #{{ $txn->order_id }}</span>
                                @endif
                            </td>

                            <!-- Customer -->
                            <td class="py-3.5 px-4">
                                <span class="font-medium text-gray-900 block">{{ $txn->payer_name ?? ($txn->order->customer_name ?? 'N/A') }}</span>
                                <span class="text-[11px] text-gray-500 block truncate max-w-[160px]">{{ $txn->payer_email ?? ($txn->order->customer_email ?? 'N/A') }}</span>
                            </td>

                            <!-- Gateway & Method -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    @if(strtolower($txn->gateway ?? '') === 'cod')
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            COD
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                            Razorpay
                                        </span>
                                    @endif

                                    <span class="text-[11px] text-gray-600 uppercase font-mono">
                                        {{ str_replace('_', ' ', $txn->payment_method ?? 'online') }}
                                    </span>
                                </div>
                            </td>

                            <!-- Amount -->
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-gray-900 block">₹{{ number_format($txn->amount, 2) }}</span>
                                <span class="text-[10px] font-mono text-gray-400 uppercase">{{ $txn->currency ?? 'INR' }}</span>
                            </td>

                            <!-- Status -->
                            <td class="py-3.5 px-4">
                                @if($txn->status === 'success')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="fa-solid fa-check"></i> Paid & Verified
                                    </span>
                                @elseif($txn->status === 'pending')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <i class="fa-solid fa-clock animate-spin text-[8px]"></i> Awaiting Clearance
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i class="fa-solid fa-xmark"></i> {{ ucfirst($txn->status) }}
                                    </span>
                                @endif
                            </td>

                            <!-- Date / Paid At -->
                            <td class="py-3.5 px-4 text-gray-500">
                                @if($txn->paid_at)
                                    <span class="block font-medium text-gray-800">{{ \Carbon\Carbon::parse($txn->paid_at)->format('M d, Y') }}</span>
                                    <span class="block text-[11px] text-gray-400">{{ \Carbon\Carbon::parse($txn->paid_at)->format('h:i A') }}</span>
                                @else
                                    <span class="block font-medium text-gray-800">{{ $txn->created_at->format('M d, Y') }}</span>
                                    <span class="block text-[11px] text-gray-400">{{ $txn->created_at->format('h:i A') }}</span>
                                @endif
                            </td>

                            <!-- Clearance Action -->
                            <td class="py-3.5 px-4 text-right">
                                @if($txn->status === 'pending' && $txn->order)
                                    <form action="{{ route('admin.payments.verify', $txn->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Manually verify and mark Transaction #{{ $txn->transaction_id }} as paid?');">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-bold bg-indigo-600 text-white hover:bg-indigo-700 transition shadow-xs flex items-center gap-1">
                                            <i class="fa-solid fa-stamp text-[10px]"></i> Verify
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-400 flex items-center justify-end gap-1 font-medium">
                                        <i class="fa-solid fa-check-double text-emerald-500"></i> Reconciled
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-gray-400">
                                <i class="fa-solid fa-receipt text-3xl mb-2 text-gray-300 block"></i>
                                No payment transactions found matching the filter criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
