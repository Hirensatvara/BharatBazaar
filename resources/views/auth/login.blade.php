@extends('layouts.app')

@section('title', 'Sign In')

@section('content')
<div class="max-w-md mx-auto my-6 sm:my-12 px-4">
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
            <h2 class="text-2xl font-black text-gray-900">Welcome Back</h2>
            <p class="text-sm text-gray-500 mt-1">Sign in to your BharatBazaar account</p>
        </div>

        @if(session('success'))
            <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-800 flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-emerald-600 shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" id="loginForm" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Email Address</label>
                <div class="relative">
                    <input type="email" name="email" id="email"
                           value="{{ old('email') }}"
                           required autofocus
                           placeholder="yourname@gmail.com"
                           class="w-full px-4 py-2.5 rounded-xl border @error('email') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm focus:ring-2 focus:ring-indigo-600 focus:outline-none transition">
                    <i class="fa-solid fa-envelope absolute right-3.5 top-3 text-gray-400 text-sm"></i>
                </div>
                @error('email')
                    <p class="text-xs text-red-500 mt-1 flex items-center gap-1">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required
                           class="w-full px-4 py-2.5 rounded-xl border @error('password') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm focus:ring-2 focus:ring-indigo-600 focus:outline-none transition">
                    <i class="fa-solid fa-lock absolute right-3.5 top-3 text-gray-400 text-sm"></i>
                </div>
                @error('password')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center text-gray-600">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 mr-2">
                    Remember me
                </label>
                <a href="{{ route('password.request') }}" class="text-indigo-600 hover:underline">Forgot password?</a>
            </div>

            <button type="submit" class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-sm shadow-md shadow-indigo-200 transition">
                Sign In
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-gray-500">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-indigo-600 font-bold hover:underline">Sign up now</a>
        </div>
    </div>
</div>
@endsection
