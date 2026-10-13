@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-black text-gray-900">Checkout & Order Placement</h1>
        <p class="text-xs text-gray-500 mt-1">Provide your delivery address and choose payment method</p>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left Form (7 cols) -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Shipping Address Card -->
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs space-y-4">
                    <h2 class="text-base font-bold text-gray-900 flex items-center gap-2 border-b border-gray-100 pb-3">
                        <i class="fa-solid fa-truck-ramp-box text-indigo-600"></i>
                        <span>1. Shipping & Delivery Address</span>
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Full Name *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', $user->name ?? '') }}" required class="w-full text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Phone Number *</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone', $user->phone ?? '') }}" required class="w-full text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Email Address (for order receipts) *</label>
                        <input type="email" name="customer_email" value="{{ old('customer_email', $user->email ?? '') }}" required class="w-full text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Street Address *</label>
                        <input type="text" name="shipping_address" value="{{ old('shipping_address', $user->address ?? '') }}" required placeholder="Apartment, suite, unit, building, floor, etc." class="w-full text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">City *</label>
                            <input type="text" name="city" value="{{ old('city', 'New York') }}" required class="w-full text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Pincode (6 Digits)</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code', '411045') }}" placeholder="e.g. 411045" class="w-full text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-orange-500 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Delivery Instructions / Landmark (Optional)</label>
                        <textarea name="notes" rows="2" placeholder="e.g. Near Shivalik Residency gate, ring bell twice" class="w-full text-xs rounded-xl border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-orange-500 focus:outline-none">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <!-- Payment Method Card -->
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs space-y-4" x-data="{ paymentMethod: 'upi' }">
                    <h2 class="text-base font-bold text-gray-900 flex items-center gap-2 border-b border-gray-100 pb-3">
                        <i class="fa-solid fa-credit-card text-orange-600"></i>
                        <span>2. Choose Payment Mode</span>
                    </h2>

                    <div class="space-y-3">
                        <!-- UPI -->
                        <label class="flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition" :class="paymentMethod === 'upi' ? 'border-orange-500 bg-orange-50/40 shadow-xs' : 'border-gray-200 hover:border-gray-300'">
                            <input type="radio" name="payment_method" value="upi" x-model="paymentMethod" class="text-orange-600 focus:ring-orange-500">
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="block text-xs font-bold text-gray-900 flex items-center gap-1.5">
                                        <i class="fa-solid fa-qrcode text-orange-600"></i> Instant UPI / QR (Google Pay, PhonePe, Paytm, BHIM)
                                    </span>
                                    <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded-full">Instant 0% Fee</span>
                                </div>
                                <span class="block text-[11px] text-gray-500 mt-0.5">Pay seamlessly from any Indian UPI app via simulated instant clearance.</span>
                            </div>
                        </label>

                        <!-- Cards -->
                        <label class="flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition" :class="paymentMethod === 'card' ? 'border-orange-500 bg-orange-50/40 shadow-xs' : 'border-gray-200 hover:border-gray-300'">
                            <input type="radio" name="payment_method" value="card" x-model="paymentMethod" class="text-orange-600 focus:ring-orange-500">
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="block text-xs font-bold text-gray-900 flex items-center gap-1.5">
                                        <i class="fa-solid fa-credit-card text-indigo-600"></i> Credit / Debit Cards & RuPay
                                    </span>
                                    <span class="bg-indigo-100 text-indigo-800 text-[10px] font-bold px-2 py-0.5 rounded-full">Secure 256-Bit</span>
                                </div>
                                <span class="block text-[11px] text-gray-500 mt-0.5">Visa, MasterCard, RuPay, Maestro processed via secure payment tokenization.</span>
                            </div>
                        </label>

                        <!-- Net Banking -->
                        <label class="flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition" :class="paymentMethod === 'netbanking' ? 'border-orange-500 bg-orange-50/40 shadow-xs' : 'border-gray-200 hover:border-gray-300'">
                            <input type="radio" name="payment_method" value="netbanking" x-model="paymentMethod" class="text-orange-600 focus:ring-orange-500">
                            <div class="flex-1">
                                <span class="block text-xs font-bold text-gray-900 flex items-center gap-1.5">
                                    <i class="fa-solid fa-building-columns text-teal-600"></i> Net Banking (SBI, HDFC, ICICI, Axis & 50+ Banks)
                                </span>
                                <span class="block text-[11px] text-gray-500 mt-0.5">Direct institutional clearance from your bank account.</span>
                            </div>
                        </label>

                        <!-- COD -->
                        <label class="flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition" :class="paymentMethod === 'cod' ? 'border-orange-500 bg-orange-50/40 shadow-xs' : 'border-gray-200 hover:border-gray-300'">
                            <input type="radio" name="payment_method" value="cod" x-model="paymentMethod" class="text-orange-600 focus:ring-orange-500">
                            <div class="flex-1">
                                <span class="block text-xs font-bold text-gray-900 flex items-center gap-1.5">
                                    <i class="fa-solid fa-hand-holding-dollar text-emerald-600"></i> Cash on Delivery (COD)
                                </span>
                                <span class="block text-[11px] text-gray-500 mt-0.5">Pay in cash or digital UPI upon doorstep delivery.</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Right Order Breakdown (5 cols) -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs space-y-5">
                    <h2 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3">Multi-Vendor Summary</h2>

                    <!-- Items grouped by vendor -->
                    <div class="space-y-4 max-h-72 overflow-y-auto pr-1">
                        @foreach($vendorGroups as $vId => $vGroup)
                            <div class="p-3.5 bg-gray-50 rounded-xl border border-gray-200/80">
                                <div class="flex items-center justify-between text-xs font-bold text-gray-900 mb-2">
                                    <span class="flex items-center gap-1.5 text-emerald-700">
                                        <i class="fa-solid fa-store"></i> {{ $vGroup['vendor_name'] }}
                                    </span>
                                    <span class="font-mono text-gray-600">₹{{ number_format($vGroup['subtotal'], 2) }}</span>
                                </div>
                                <div class="space-y-2">
                                    @foreach($vGroup['items'] as $it)
                                        <div class="flex items-center justify-between text-xs text-gray-600">
                                            <span class="truncate max-w-[180px]">{{ $it['name'] }} <span class="text-gray-400">× {{ $it['quantity'] }}</span></span>
                                            <span class="font-mono font-semibold">₹{{ number_format($it['price'] * $it['quantity'], 2) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Totals calculation -->
                    <div class="border-t border-gray-100 pt-4 space-y-2.5 text-xs text-gray-600">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span class="font-bold text-gray-900 font-mono">₹{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Pan-India Shipping</span>
                            <span class="font-bold text-gray-900 font-mono">
                                @if($shippingFee == 0)
                                    <span class="text-emerald-600 font-bold uppercase text-[10px] bg-emerald-50 px-2 py-0.5 rounded">FREE</span>
                                @else
                                    ₹{{ number_format($shippingFee, 2) }}
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span>GST (2.5% CGST + 2.5% SGST)</span>
                            <span class="font-bold text-gray-900 font-mono">₹{{ number_format($taxAmount, 2) }}</span>
                        </div>
                        <div class="pt-3 border-t border-gray-100 flex justify-between items-baseline">
                            <span class="text-sm font-bold text-gray-900">Total Payable</span>
                            <span class="text-2xl font-black text-orange-600 font-mono">₹{{ number_format($total, 2) }}</span>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 px-4 bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 text-white font-bold rounded-xl text-sm shadow-md shadow-orange-200 transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-lock"></i>
                        <span>Confirm & Place Order</span>
                    </button>
                    
                    <p class="text-[11px] text-gray-400 text-center">
                        <i class="fa-solid fa-shield-halved mr-1 text-emerald-500"></i> Encrypted with 256-bit SSL marketplace protection
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
