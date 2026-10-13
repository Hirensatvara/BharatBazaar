@extends('layouts.app')

@section('title', 'Sign In')

@section('content')
<div class="max-w-md mx-auto my-12 px-4">
    <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
<!-- Centered BharatBazzar Logo -->
<div class="flex justify-center items-center mb-6">
    <a href="{{ route('home') }}"
       class="flex items-center justify-center"
       aria-label="BharatBazzar Home">

        <img
            src="{{ asset('build/assets/images/BharatBazzar_Logo.png') }}"
            alt="BharatBazzar Logo"
            class="w-20 h-20 object-contain object-center"
        >

    </a>
</div>
        <div class="text-center mb-8">
            <h2 class="text-2xl font-black text-gray-900">Welcome Back</h2>
            <p class="text-sm text-gray-500 mt-1">Sign in to your BharatBazaar account</p>
        </div>

        <form action="{{ route('login') }}" method="POST" id="loginForm" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Email Address</label>
                <div class="relative">
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-indigo-600 focus:outline-none transition">
                    <i class="fa-solid fa-envelope absolute right-3.5 top-3 text-gray-400 text-sm"></i>
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-indigo-600 focus:outline-none transition">
                    <i class="fa-solid fa-lock absolute right-3.5 top-3 text-gray-400 text-sm"></i>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center text-gray-600">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 mr-2">
                    Remember me
                </label>
                <a href="#" class="text-indigo-600 hover:underline">Forgot password?</a>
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

<script>
    function quickFill(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
        document.getElementById('loginForm').submit();
    }
</script>
@endsection
