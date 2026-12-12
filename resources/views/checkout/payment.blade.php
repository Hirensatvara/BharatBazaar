@extends('layouts.app')

@section('title', 'Razorpay Checkout - Order #' . $order->order_number)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="text-center mb-8 space-y-2">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold border border-blue-200">
            <i class="fa-solid fa-shield-halved"></i>
            <span>Razorpay Payment Gateway ({{ strtoupper($paymentData['mode'] ?? 'test') }} Mode)</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-black text-gray-900">Complete Your Razorpay Payment</h1>
        <p class="text-xs text-gray-500">
            Order Ref: <span class="font-mono font-bold text-gray-700">{{ $order->order_number }}</span>
            | Merchant: <strong>{{ $paymentData['merchant_name'] }}</strong>
        </p>
    </div>

    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl text-xs font-medium flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation text-red-500"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Order Summary & Razorpay Callout -->
    <div class="bg-gradient-to-r from-slate-900 via-blue-950 to-indigo-950 rounded-3xl p-6 sm:p-8 text-white shadow-xl mb-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
        <div>
            <span class="text-blue-200 text-xs font-bold uppercase tracking-wider">Total Payable via Razorpay</span>
            <div class="text-3xl sm:text-4xl font-black font-mono mt-1 text-emerald-400">
                ₹{{ number_format($order->total_amount, 2) }}
            </div>
            <p class="text-xs text-blue-200 mt-1">Includes GST & multi-vendor shipping</p>
        </div>

        <div class="bg-white/10 backdrop-blur-md px-5 py-3 rounded-2xl border border-white/20 text-xs font-mono space-y-1 shrink-0">
            <div class="text-blue-200 text-[10px] uppercase font-sans font-bold">Razorpay Order ID</div>
            <div class="font-bold text-white">{{ $paymentData['razorpay_order_id'] }}</div>
            <div class="text-[10px] text-blue-200">Ref: {{ $paymentData['transaction_id'] }}</div>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6 sm:p-8 space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs bg-slate-50 rounded-2xl p-4 border border-slate-100">
            <div>
                <span class="text-gray-400 font-bold uppercase text-[10px] block">Customer</span>
                <span class="font-bold text-gray-900">{{ $order->customer_name }}</span>
            </div>
            <div>
                <span class="text-gray-400 font-bold uppercase text-[10px] block">Email</span>
                <span class="font-medium text-gray-700">{{ $order->customer_email }}</span>
            </div>
            <div>
                <span class="text-gray-400 font-bold uppercase text-[10px] block">Phone</span>
                <span class="font-mono font-medium text-gray-700">{{ $order->customer_phone }}</span>
            </div>
        </div>

        @if($paymentData['is_configured'])
            <!-- Official Razorpay Checkout Form -->
            <form id="razorpay-verify-form" action="{{ route('checkout.payment.verify', $order->order_number) }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="razorpay_order_id" id="razorpay_order_id" value="{{ $paymentData['razorpay_order_id'] }}">
                <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                <input type="hidden" name="razorpay_signature" id="razorpay_signature">

                <button type="button" id="rzp-pay-button"
                        class="w-full py-4 px-6 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl text-sm shadow-lg shadow-blue-600/20 transition flex items-center justify-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-lock"></i>
                    <span>Pay ₹{{ number_format($order->total_amount, 2) }} with Razorpay</span>
                </button>
            </form>

            <p class="text-center text-[11px] text-gray-500">
                Supports UPI, Credit/Debit Cards, RuPay, NetBanking, and Wallets inside Razorpay Checkout.
            </p>
        @else
            <!-- Sandbox Fallback Notice when RAZORPAY_KEY_ID / RAZORPAY_KEY_SECRET are blank -->
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 text-xs text-amber-900 space-y-1">
                <div class="font-bold flex items-center gap-1.5">
                    <i class="fa-solid fa-flask text-amber-600"></i>
                    <span>Razorpay Sandbox Test Mode</span>
                </div>
                <p class="text-amber-800 leading-relaxed">
                    Add your <code class="bg-amber-100 px-1 rounded">RAZORPAY_KEY_ID</code> and <code class="bg-amber-100 px-1 rounded">RAZORPAY_KEY_SECRET</code> to <code class="bg-amber-100 px-1 rounded">.env</code> to launch the live Razorpay Checkout popup. Until keys are set, you can confirm this order using Razorpay Sandbox verification below.
                </p>
            </div>

            <form action="{{ route('checkout.payment.verify', $order->order_number) }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="razorpay_order_id" value="{{ $paymentData['razorpay_order_id'] }}">
                <input type="hidden" name="sandbox_confirm" value="1">

                <button type="submit"
                        class="w-full py-4 px-6 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl text-sm shadow-lg shadow-blue-600/20 transition flex items-center justify-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-check-double"></i>
                    <span>Complete Razorpay Sandbox Payment (₹{{ number_format($order->total_amount, 2) }})</span>
                </button>
            </form>
        @endif

        <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
            <a href="{{ route('customer.order', $order->order_number) }}" class="text-gray-600 hover:text-gray-900 font-medium">
                ← View Order Details
            </a>
            <span class="flex items-center gap-1 text-emerald-700 font-semibold">
                <i class="fa-solid fa-shield-check"></i> 256-Bit Encrypted Checkout
            </span>
        </div>
    </div>
</div>

@if($paymentData['is_configured'])
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const payButton = document.getElementById('rzp-pay-button');
        const options = {
            key: @json($paymentData['key_id']),
            amount: @json($paymentData['amount_paise']),
            currency: @json($paymentData['currency']),
            name: @json($paymentData['merchant_name']),
            description: @json($paymentData['description']),
            order_id: @json($paymentData['razorpay_order_id']),
            prefill: @json($paymentData['prefill']),
            theme: {
                color: '#2563eb'
            },
            handler: function (response) {
                document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
                document.getElementById('razorpay_signature').value = response.razorpay_signature;
                document.getElementById('razorpay-verify-form').submit();
            }
        };

        const rzp = new Razorpay(options);
        payButton.addEventListener('click', function (e) {
            e.preventDefault();
            rzp.open();
        });
    });
</script>
@endif
@endsection
