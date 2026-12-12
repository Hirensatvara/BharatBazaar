@extends('layouts.app')

@section('title', 'Create an Account')

@section('content')
<div class="max-w-xl mx-auto my-6 sm:my-12 px-4" x-data="{ accountType: '{{ request('type') === 'vendor' ? 'vendor' : 'customer' }}' }">
    <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-xl border border-gray-100">

        <!-- Logo -->
        <div class="flex justify-center items-center mb-6">
            <a href="{{ route('home') }}" class="flex items-center justify-center" aria-label="BharatBazzar Home">
                <img src="{{ asset('images/BharatBazzar_Logo.png') }}"
                     alt="BharatBazzar Logo"
                     class="w-20 h-20 object-contain object-center">
            </a>
        </div>

        <div class="text-center mb-8">
            <h2 class="text-2xl font-black text-gray-900">Create Your Account</h2>
            <p class="text-sm text-gray-500 mt-1">Join BharatBazaar as a shopper or open your own vendor store</p>
        </div>

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Account Type Toggle -->
        <div class="grid grid-cols-2 gap-3 p-1.5 bg-gray-100 rounded-xl mb-6 text-sm font-semibold">
            <button type="button"
                    @click="accountType = 'customer'"
                    :class="accountType === 'customer' ? 'bg-white text-indigo-600 shadow-sm' : 'text-gray-600 hover:text-gray-900'"
                    class="py-2.5 rounded-lg transition text-center flex items-center justify-center gap-2">
                <i class="fa-solid fa-user"></i>
                <span>Customer</span>
            </button>
            <button type="button"
                    @click="accountType = 'vendor'"
                    :class="accountType === 'vendor' ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:text-gray-900'"
                    class="py-2.5 rounded-lg transition text-center flex items-center justify-center gap-2">
                <i class="fa-solid fa-store"></i>
                <span>Store Vendor</span>
            </button>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-4" id="registerForm">
            @csrf
            <input type="hidden" name="account_type" :value="accountType">

            <!-- Name + Phone -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Full Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border @error('name') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm focus:ring-2 focus:ring-indigo-600 focus:outline-none transition">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                        Mobile Number <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm font-semibold select-none">+91</span>
                        <input type="tel" name="phone" id="phone"
                               value="{{ old('phone') }}"
                               required
                               maxlength="10"
                               pattern="[6-9][0-9]{9}"
                               inputmode="numeric"
                               placeholder="10-digit mobile no."
                               class="w-full pl-11 pr-4 py-2.5 rounded-xl border @error('phone') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm focus:ring-2 focus:ring-indigo-600 focus:outline-none transition">
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Must be exactly 10 digits (starts with 6, 7, 8, or 9)</p>
                    @error('phone')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                    Email Address <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                           placeholder="yourname@gmail.com"
                           class="w-full px-4 py-2.5 rounded-xl border @error('email') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm focus:ring-2 focus:ring-indigo-600 focus:outline-none transition">
                    <i class="fa-solid fa-envelope absolute right-3.5 top-3 text-gray-400 text-sm"></i>
                </div>
                <p class="text-xs text-gray-400 mt-1">Use a real email — disposable/temporary emails are not allowed</p>
                @error('email')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Passwords -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Password</label>
                    <input type="password" name="password" id="password" required
                           class="w-full px-4 py-2.5 rounded-xl border @error('password') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm focus:ring-2 focus:ring-indigo-600 focus:outline-none transition">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-indigo-600 focus:outline-none transition">
                </div>
            </div>

            <!-- Vendor Fields -->
            <div x-show="accountType === 'vendor'" x-cloak class="mt-6 pt-6 border-t border-gray-200 space-y-4">
                <div class="flex items-center gap-2 text-emerald-700 font-bold text-sm">
                    <i class="fa-solid fa-shop"></i>
                    <span>Store Profile Details</span>
                </div>

                <div>
                    <label for="store_name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Store / Brand Name *</label>
                    <input type="text" name="store_name" id="store_name" value="{{ old('store_name') }}"
                           :required="accountType === 'vendor'"
                           placeholder="e.g. Apex Audio Gear"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">
                </div>

                <div>
                    <label for="store_description" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Store Bio / Description</label>
                    <textarea name="store_description" id="store_description" rows="3"
                              placeholder="Tell shoppers what your store specializes in..."
                              class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">{{ old('store_description') }}</textarea>
                </div>

                <div>
                    <label for="store_address" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Business Address / City</label>
                    <input type="text" name="store_address" id="store_address" value="{{ old('store_address') }}"
                           placeholder="Street address or city"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit"
                        :class="accountType === 'vendor' ? 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-200' : 'bg-indigo-600 hover:bg-indigo-700 shadow-indigo-200'"
                        class="w-full py-3 px-4 text-white font-bold rounded-xl text-sm shadow-md transition">
                    <span x-text="accountType === 'vendor' ? 'Launch My Vendor Store' : 'Create Customer Account'"></span>
                </button>
            </div>
        </form>

        <div class="mt-6 text-center text-xs text-gray-500">
            Already have an account?
            <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline">Sign in here</a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const phoneInput = document.getElementById('phone');

    // Allow only numeric keys
    phoneInput.addEventListener('keypress', function (e) {
        if (!/[0-9]/.test(e.key)) {
            e.preventDefault();
        }
    });

    // Strip non-digits on paste
    phoneInput.addEventListener('paste', function (e) {
        e.preventDefault();
        const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
        this.value = pasted.substring(0, 10);
    });

    // Enforce max 10 digits on input
    phoneInput.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').substring(0, 10);
    });
});
</script>
@endsection
