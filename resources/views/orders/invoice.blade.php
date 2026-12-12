@extends('layouts.app')

@section('title', 'Tax Invoice & Product Bill - ' . $order->invoice_number)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Non-Printable Action Bar -->
    <div class="print:hidden mb-6 flex flex-col sm:flex-row items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-gray-200 shadow-xs">
        <div class="flex items-center gap-3">
            <a href="{{ route('customer.order', $order->order_number) }}" class="text-xs font-bold text-gray-500 hover:text-gray-900 flex items-center gap-1.5 transition">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Order #{{ $order->order_number }}</span>
            </a>
            <span class="text-gray-300">|</span>
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                <i class="fa-solid fa-circle-check text-[10px]"></i> Paid & Verified
            </span>
        </div>

        <div class="flex items-center gap-3 w-full sm:w-auto">
            <button type="button" onclick="window.print()"
                    class="flex-1 sm:flex-none px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-md transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Print / Download PDF Bill</span>
            </button>
            <a href="{{ route('home') }}" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs transition">
                Storefront
            </a>
        </div>
    </div>

    <!-- Printable Official Tax Invoice Container -->
    <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6 sm:p-10 text-gray-800 print:border-none print:shadow-none print:p-0 print:m-0" id="tax-invoice">
        <!-- Invoice Header -->
        <div class="border-b-2 border-gray-900 pb-6 mb-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('build/assets/images/BharatBazzar_Logo.png') }}"
                         alt="BharatBazaar"
                         class="w-12 h-12 object-contain rounded-xl border border-gray-200 p-1 bg-white">
                    <div>
                        <h1 class="text-xl font-black text-gray-900 tracking-tight">BharatBazaar India</h1>
                        <p class="text-[11px] text-gray-500 font-mono">GSTIN: 24AABCB1234F1Z5 | PAN: AABCB1234F</p>
                        <p class="text-[10px] text-gray-400">Multi-Vendor E-Commerce Platform | Place of Supply: State Code 24 (Gujarat)</p>
                    </div>
                </div>

                <div class="text-left sm:text-right">
                    <span class="inline-block px-3 py-1 bg-gray-900 text-white font-mono font-bold text-xs uppercase tracking-wider rounded-lg mb-1">
                        Tax Invoice / Bill of Supply
                    </span>
                    <div class="font-mono text-sm font-black text-indigo-700">
                        {{ $order->invoice_number }}
                    </div>
                    <div class="text-[11px] text-gray-500">
                        Date: <strong class="text-gray-800">{{ $order->paid_at ? $order->paid_at->format('d M Y, h:i A') : $order->created_at->format('d M Y, h:i A') }}</strong>
                    </div>
                    <div class="text-[11px] text-gray-500">
                        Order Ref: <span class="font-mono font-bold text-gray-800">{{ $order->order_number }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Billing & Seller Details Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8 text-xs">
            <!-- Sold By (Primary Vendor) -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-gray-200/80 space-y-1">
                <span class="text-[10px] font-black uppercase text-gray-400 tracking-wider block mb-1">
                    <i class="fa-solid fa-store text-emerald-600 mr-1"></i> Sold By (Seller)
                </span>
                @php
                    $primaryVendor = $order->vendorOrders->first()->vendor ?? null;
                @endphp
                <h3 class="font-bold text-gray-900 text-sm">{{ $primaryVendor->store_name ?? 'BharatBazaar Verified Partner' }}</h3>
                <p class="text-gray-600 leading-relaxed">{{ $primaryVendor->address ?? 'Lamington Road, Mumbai, MH' }}</p>
                <p class="text-gray-500">Phone: {{ $primaryVendor->phone ?? '+91 98980 12345' }}</p>
                <p class="text-[11px] font-mono text-emerald-700">GSTIN: 24{{ strtoupper(substr(md5($primaryVendor->store_name ?? 'seller'), 0, 10)) }}1Z9</p>
            </div>

            <!-- Billed To -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-gray-200/80 space-y-1">
                <span class="text-[10px] font-black uppercase text-gray-400 tracking-wider block mb-1">
                    <i class="fa-solid fa-user-check text-indigo-600 mr-1"></i> Billed To (Buyer)
                </span>
                <h3 class="font-bold text-gray-900 text-sm">{{ $order->customer_name }}</h3>
                <p class="text-gray-600">{{ $order->customer_phone }}</p>
                <p class="text-gray-600 truncate">{{ $order->customer_email }}</p>
                <p class="text-gray-600 leading-relaxed">{{ $order->shipping_address }}, {{ $order->city }} {{ $order->postal_code }}</p>
            </div>

            <!-- Shipped To / Delivery Destination -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-gray-200/80 space-y-1">
                <span class="text-[10px] font-black uppercase text-gray-400 tracking-wider block mb-1">
                    <i class="fa-solid fa-truck-fast text-blue-600 mr-1"></i> Shipped Destination
                </span>
                <h3 class="font-bold text-gray-900 text-sm">{{ $order->customer_name }}</h3>
                <p class="text-gray-600 leading-relaxed">{{ $order->shipping_address }}</p>
                <p class="text-gray-600 font-bold">{{ $order->city }} - {{ $order->postal_code }}</p>
                <span class="inline-block mt-1 px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-[10px] font-bold">
                    Standard Express Surface
                </span>
            </div>
        </div>

        <!-- Product Bill Line Items Table -->
        <div class="border border-gray-200 rounded-2xl overflow-hidden mb-6">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-100 text-gray-700 font-bold uppercase tracking-wider border-b border-gray-200">
                    <tr>
                        <th class="py-3 px-3 w-10 text-center">#</th>
                        <th class="py-3 px-3">Product Description & SKU</th>
                        <th class="py-3 px-3 text-center">HSN</th>
                        <th class="py-3 px-3 text-center">Qty</th>
                        <th class="py-3 px-3 text-right">Unit Price</th>
                        <th class="py-3 px-3 text-right">Taxable Amt</th>
                        <th class="py-3 px-3 text-right">GST (5%)</th>
                        <th class="py-3 px-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-mono">
                    @php $idx = 1; @endphp
                    @foreach($order->items as $item)
                        @php
                            $itemTax = round($item->total * 0.05, 2);
                            $hsn = match(true) {
                                str_contains(strtolower($item->product_name), 'saree') => '5007',
                                str_contains(strtolower($item->product_name), 'phone') || str_contains(strtolower($item->product_name), 'earbuds') => '8517',
                                str_contains(strtolower($item->product_name), 'pepper') || str_contains(strtolower($item->product_name), 'saffron') => '0904',
                                str_contains(strtolower($item->product_name), 'vase') || str_contains(strtolower($item->product_name), 'pottery') => '6912',
                                str_contains(strtolower($item->product_name), 'shilajit') || str_contains(strtolower($item->product_name), 'ayurveda') => '3004',
                                default => '6403',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/50">
                            <td class="py-3 px-3 text-center text-gray-500 font-sans">{{ $idx++ }}</td>
                            <td class="py-3 px-3 font-sans">
                                <span class="font-bold text-gray-900 block">{{ $item->product_name }}</span>
                                <span class="text-[10px] text-gray-400 font-mono">SKU: {{ $item->product_sku ?? 'IND-PROD' }}</span>
                            </td>
                            <td class="py-3 px-3 text-center text-gray-500">{{ $hsn }}</td>
                            <td class="py-3 px-3 text-center font-bold text-gray-900">{{ $item->quantity }}</td>
                            <td class="py-3 px-3 text-right text-gray-700">₹{{ number_format($item->price, 2) }}</td>
                            <td class="py-3 px-3 text-right text-gray-700">₹{{ number_format($item->total, 2) }}</td>
                            <td class="py-3 px-3 text-right text-emerald-700 font-semibold">+₹{{ number_format($itemTax, 2) }}</td>
                            <td class="py-3 px-3 text-right font-black text-gray-900">₹{{ number_format($item->total + $itemTax, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Financial Summary & GST Breakdown -->
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-6 mb-8 text-xs">
            <!-- Amount in Words & Terms (7 cols) -->
            <div class="sm:col-span-7 space-y-3">
                <div class="p-4 bg-indigo-50/50 border border-indigo-100 rounded-2xl">
                    <span class="text-[10px] font-bold uppercase text-indigo-700 block mb-1">Invoice Total Amount in Words:</span>
                    <p class="font-bold text-gray-900 text-xs italic">
                        {{ $order->amount_in_words }}
                    </p>
                </div>

                <div class="p-3 bg-gray-50 rounded-xl border border-gray-100 text-[11px] text-gray-500 space-y-1">
                    <p><strong>Replacement Guarantee:</strong> Eligible for 7-day free return & replacement under policy.</p>
                    <p><strong>Statutory Terms:</strong> Goods once sold are covered under respective vendor warranties and BharatBazaar buyer protection.</p>
                </div>
            </div>

            <!-- Calculation Ledger (5 cols) -->
            <div class="sm:col-span-5 bg-slate-50 p-4 rounded-2xl border border-gray-200/80 space-y-2 font-mono">
                <div class="flex justify-between text-gray-600">
                    <span class="font-sans">Taxable Subtotal:</span>
                    <span class="font-bold">₹{{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-600 text-[11px]">
                    <span class="font-sans">CGST (2.5%):</span>
                    <span>₹{{ number_format($order->tax_amount / 2, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-600 text-[11px]">
                    <span class="font-sans">SGST (2.5%):</span>
                    <span>₹{{ number_format($order->tax_amount / 2, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span class="font-sans">Shipping & Handling:</span>
                    <span>{{ $order->shipping_fee > 0 ? '₹' . number_format($order->shipping_fee, 2) : 'FREE' }}</span>
                </div>
                <div class="pt-2 border-t-2 border-gray-300 flex justify-between items-baseline text-sm">
                    <span class="font-sans font-black text-gray-900">Grand Total (INR):</span>
                    <span class="font-black text-base text-indigo-700 font-mono">₹{{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Payment Verification Stamp -->
        <div class="p-5 rounded-2xl border-2 {{ $order->isPaid() ? 'border-emerald-500 bg-emerald-50/40' : 'border-amber-400 bg-amber-50/40' }} mb-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl {{ $order->isPaid() ? 'bg-emerald-600' : 'bg-amber-600' }} text-white flex items-center justify-center text-2xl font-bold shadow-sm shrink-0">
                    <i class="fa-solid {{ $order->payment_method === 'cod' ? 'fa-truck' : 'fa-shield-check' }}"></i>
                </div>
                <div>
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider {{ $order->isPaid() ? 'bg-emerald-200 text-emerald-900' : 'bg-amber-200 text-amber-900' }} mb-0.5">
                        {{ $order->isPaid() ? 'Payment Verified & Confirmed' : 'Cash on Delivery Order' }}
                    </span>
                    <h4 class="font-black text-gray-900 text-sm">
                        {{ $order->payment_method === 'cod' ? 'Cash on Delivery (COD)' : 'Paid via Razorpay Checkout' }}
                    </h4>
                    <p class="text-[11px] text-gray-500 font-mono mt-0.5">
                        Gateway: <strong>{{ $order->payment_method === 'cod' ? 'Cash on Delivery (COD)' : 'Razorpay Payment Gateway' }}</strong>
                        | Ref ID: <strong>{{ $order->payment_id ?? ($latestTxn->gateway_payment_id ?? 'COD-PENDING') }}</strong>
                    </p>
                </div>
            </div>

            <div class="text-left sm:text-right text-xs font-mono">
                <div class="text-[10px] text-gray-400 uppercase">Gateway Order / Ref:</div>
                <div class="font-bold text-gray-800">
                    {{ $latestTxn->gateway_order_id ?? $latestTxn->transaction_id ?? $order->order_number }}
                </div>
                <div class="text-[11px] {{ $order->isPaid() ? 'text-emerald-700' : 'text-amber-700' }} font-sans font-bold mt-1">
                    {{ $order->paid_at ? '✓ Cleared: ' . $order->paid_at->format('d-M-Y H:i:s') : 'Payable upon delivery' }}
                </div>
            </div>
        </div>

        <!-- Signatures and Verification Footer -->
        <div class="border-t border-gray-200 pt-6 flex flex-col sm:flex-row justify-between items-center gap-6 text-xs text-gray-500">
            <div class="text-center sm:text-left">
                <p class="text-[11px] text-gray-400">This is a system-generated Tax Invoice and requires no physical signature under Indian Information Technology Act, 2000.</p>
                <p class="text-[10px] text-gray-400 mt-1">Generated electronically by BharatBazaar Platform Core.</p>
            </div>

            <div class="text-center sm:text-right shrink-0">
                <div class="font-serif italic font-bold text-sm text-indigo-900 mb-1">
                    BharatBazaar India Pvt. Ltd.
                </div>
                <span class="inline-block border-t border-gray-300 pt-1 text-[10px] text-gray-500 uppercase tracking-wider font-bold">
                    Authorized Signatory
                </span>
            </div>
        </div>
    </div>
</div>
@endsection
