@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<div class="max-w-md mx-auto my-12 px-4">
    <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100">

        <!-- Logo -->
        <div class="flex justify-center items-center mb-6">
            <a href="{{ route('home') }}" class="flex items-center justify-center" aria-label="BharatBazaar Home">
                <img src="{{ asset('build/assets/images/BharatBazzar_Logo.png') }}"
                     alt="BharatBazaar Logo"
                     class="w-20 h-20 object-contain object-center">
            </a>
        </div>

        <div class="text-center mb-6">
            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-3 text-xl">
                <i class="fa-solid fa-key"></i>
            </div>
            <h2 class="text-2xl font-black text-gray-900">Forgot Password?</h2>
            <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">
                Enter your registered email address and we'll send you a 6-digit One-Time Password (OTP) to securely reset your password.
            </p>
        </div>

        @if(session('success'))
            <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-800 flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-emerald-600 shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Email Address Input -->
            <div>
                <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                    Registered Email Address <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           placeholder="name@example.com"
                           class="w-full px-4 py-2.5 rounded-xl border @error('email') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm focus:ring-2 focus:ring-indigo-600 focus:outline-none transition">
                    <i class="fa-solid fa-envelope absolute right-3.5 top-3 text-gray-400 text-sm"></i>
                </div>
                @error('email')
                    <p class="text-xs text-red-500 mt-1 flex items-center gap-1 font-medium">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit"
                    class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-sm shadow-md shadow-indigo-200 transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-paper-plane text-xs"></i>
                <span>Send 6-Digit OTP</span>
            </button>
        </form>

        <!-- Back to Sign In Link -->
        <div class="mt-6 pt-5 border-t border-gray-100 text-center text-xs text-gray-500">
            Remember your password?
            <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline ml-1 inline-flex items-center gap-1">
                <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Sign In
            </a>
        </div>
    </div>
</div>
@endsection
