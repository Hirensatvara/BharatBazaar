@extends('layouts.app')

@section('title', 'Vendor Application Under Review')

@section('content')
<div class="max-w-md mx-auto my-16 px-4">
    <div class="bg-white p-8 rounded-3xl border border-gray-200 shadow-sm text-center">
        <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto text-2xl mb-4">
            <i class="fa-solid fa-hourglass-half"></i>
        </div>
        <h2 class="text-xl font-bold text-gray-900 mb-2">Application Under Review</h2>
        <p class="text-xs text-gray-600 leading-relaxed mb-6">
            Thank you for applying to sell on BharatBazaar! Your store application for <strong>{{ $vendor->store_name ?? 'your shop' }}</strong> is currently being reviewed by our platform administrators.
        </p>
        <div class="p-3.5 bg-gray-50 rounded-xl text-xs text-gray-500 mb-6 font-mono">
            Status: <strong class="text-amber-600 uppercase">Pending Approval</strong>
        </div>
        <a href="{{ route('home') }}" class="inline-block px-5 py-2.5 bg-indigo-600 text-white text-xs font-bold rounded-xl shadow-sm hover:bg-indigo-700 transition">
            Return to Marketplace
        </a>
    </div>
</div>
@endsection
