@extends('layouts.vendor')

@section('title', 'Earnings & Payouts')
@section('header_title', 'Payouts & Balance')

@section('content')
<div class="space-y-6">
    <!-- Balance Header Card -->
    <div class="bg-gradient-to-br from-emerald-900 via-emerald-800 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-lg flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <span class="text-xs font-bold text-emerald-300 uppercase tracking-wider">Available Wallet Balance</span>
            <div class="text-3xl sm:text-4xl font-black font-mono mt-1 text-white">₹{{ number_format($vendor->balance, 2) }}</div>
            <p class="text-xs text-emerald-100/80 mt-2">Funds accumulated from completed and processing customer orders.</p>
        </div>

        <div class="bg-white/10 backdrop-blur p-4 rounded-2xl border border-white/10 text-xs space-y-1">
            <span class="text-emerald-200 block">Platform Commission Rate</span>
            <span class="text-lg font-black font-mono text-white">{{ (int)$vendor->commission_rate }}%</span>
            <span class="text-[11px] text-emerald-300 block">Net 90% paid automatically</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Request Payout Form (5 cols) -->
        <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-gray-200 shadow-xs space-y-4">
            <h3 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-money-bill-transfer text-emerald-600"></i>
                <span>Request Payout</span>
            </h3>

            @if($vendor->balance < 10)
                <div class="p-4 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-600">
                    <i class="fa-solid fa-circle-info text-indigo-600 mr-1.5"></i>
                    Minimum withdrawal threshold is <strong>$10.00</strong>. Your balance is currently ₹{{ number_format($vendor->balance, 2) }}.
                </div>
            @else
                <form action="{{ route('vendor.payouts.store') }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Withdrawal Amount ($) *</label>
                        <input type="number" step="0.01" name="amount" min="10" max="{{ $vendor->balance }}" value="{{ old('amount', $vendor->balance) }}" required class="w-full rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none font-mono text-sm font-bold">
                        <span class="text-[11px] text-gray-400 mt-1 block">Max eligible: ₹{{ number_format($vendor->balance, 2) }}</span>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Payout Method *</label>
                        <select name="payout_method" required class="w-full rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                            <option value="bank_transfer">Direct Bank Transfer (ACH / Wire)</option>
                            <option value="paypal">PayPal</option>
                            <option value="upi">UPI / Instant Transfer</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 uppercase tracking-wider mb-1">Account & Routing Details *</label>
                        <textarea name="payout_details" rows="3" required placeholder="Bank Name, Routing Number, Account Number OR PayPal Email..." class="w-full rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-emerald-500 focus:outline-none">{{ old('payout_details') }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow transition">
                        Submit Withdrawal Request
                    </button>
                </form>
            @endif
        </div>

        <!-- Payout History (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-base font-bold text-gray-900">Payout History</h3>
            </div>

            @if($payouts->isEmpty())
                <div class="p-12 text-center text-gray-500 text-xs">
                    <i class="fa-solid fa-clock-rotate-left text-gray-300 text-3xl mb-2 block"></i>
                    No previous payout requests.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 text-gray-500 font-bold uppercase tracking-wider border-b border-gray-200">
                            <tr>
                                <th class="py-3 px-4">Request Date</th>
                                <th class="py-3 px-4">Amount</th>
                                <th class="py-3 px-4">Method</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Admin Note</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($payouts as $p)
                                <tr class="hover:bg-gray-50/80 transition">
                                    <td class="py-3.5 px-4 text-gray-500 font-mono">{{ $p->created_at->format('M d, Y') }}</td>
                                    <td class="py-3.5 px-4 font-mono font-bold text-gray-900">₹{{ number_format($p->amount, 2) }}</td>
                                    <td class="py-3.5 px-4 uppercase text-[11px] font-semibold text-gray-600">{{ str_replace('_', ' ', $p->payout_method) }}</td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ match($p->status) {
                                            'approved' => 'bg-emerald-100 text-emerald-800',
                                            'rejected' => 'bg-red-100 text-red-800',
                                            default => 'bg-amber-100 text-amber-800',
                                        } }}">
                                            {{ $p->status }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-gray-500 max-w-xs truncate">{{ $p->admin_note ?? '—' }}</td>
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
</div>
@endsection
