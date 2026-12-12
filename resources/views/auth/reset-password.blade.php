@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div class="max-w-md mx-auto my-12 px-4" x-data="{ showPass: false, showConfirm: false, resendCooldown: 60, timer: null }"
     x-init="timer = setInterval(() => { if (resendCooldown > 0) resendCooldown--; else clearInterval(timer); }, 1000)">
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
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-3 text-xl">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <h2 class="text-2xl font-black text-gray-900">Set New Password</h2>
            <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">
                Enter the 6-digit verification code sent to your email, followed by your new password.
            </p>

            <!-- Target Email Chip -->
            <div class="inline-flex items-center gap-2 mt-3 px-3 py-1 bg-gray-50 border border-gray-200 rounded-full text-xs text-gray-700">
                <i class="fa-solid fa-envelope text-indigo-500 text-[11px]"></i>
                <span class="font-bold">{{ $email }}</span>
                <a href="{{ route('password.request') }}" class="text-indigo-600 hover:underline text-[11px] font-semibold ml-1">
                    (Change)
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-800 flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-emerald-600 shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(isset($errors) && $errors->has('resend'))
            <div class="mb-5 p-3.5 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-800 flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-amber-600 shrink-0"></i>
                <span>{{ $errors->first('resend') }}</span>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">

            <!-- 6-Digit OTP Input -->
            <div>
                <label for="otp" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                    6-Digit Verification Code (OTP) <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="text"
                           name="otp"
                           id="otp"
                           inputmode="numeric"
                           pattern="[0-9]*"
                           maxlength="6"
                           value="{{ old('otp') }}"
                           required
                           autofocus
                           placeholder="••••••"
                           class="w-full text-center tracking-[12px] font-mono text-xl font-black py-3 px-4 rounded-xl border @error('otp') border-red-400 bg-red-50 @else border-gray-300 @enderror focus:ring-2 focus:ring-indigo-600 focus:outline-none transition">
                </div>
                <div class="flex items-center justify-between mt-1 text-[11px] text-gray-500">
                    <span>Valid for 15 minutes</span>
                    <span class="text-indigo-600 font-semibold">Check inbox & spam</span>
                </div>
                @error('otp')
                    <p class="text-xs text-red-500 mt-1 flex items-center gap-1 font-medium">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- New Password -->
            <div>
                <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                    New Password <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input :type="showPass ? 'text' : 'password'"
                           name="password"
                           id="password"
                           required
                           placeholder="At least 8 characters"
                           class="w-full px-4 py-2.5 rounded-xl border @error('password') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm focus:ring-2 focus:ring-indigo-600 focus:outline-none transition pr-10">
                    <button type="button" @click="showPass = !showPass" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
                        <i class="fa-solid" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                    </button>
                </div>
                @error('password')
                    <p class="text-xs text-red-500 mt-1 flex items-center gap-1 font-medium">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Confirm New Password -->
            <div>
                <label for="password_confirmation" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                    Confirm New Password <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input :type="showConfirm ? 'text' : 'password'"
                           name="password_confirmation"
                           id="password_confirmation"
                           required
                           placeholder="Re-enter your new password"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-indigo-600 focus:outline-none transition pr-10">
                    <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
                        <i class="fa-solid" :class="showConfirm ? 'fa-eye-slash' : 'fa-eye'"></i>
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                    class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-sm shadow-md shadow-indigo-200 transition flex items-center justify-center gap-2 mt-2">
                <i class="fa-solid fa-lock text-xs"></i>
                <span>Reset Password & Sign In</span>
            </button>
        </form>

        <!-- Resend OTP Action -->
        <div class="mt-6 pt-5 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between text-xs gap-3">
            <span class="text-gray-500">Didn't receive the OTP?</span>
            <form action="{{ route('password.resend') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <button type="submit"
                        :disabled="resendCooldown > 0"
                        class="text-indigo-600 font-bold hover:underline disabled:text-gray-400 disabled:no-underline inline-flex items-center gap-1">
                    <i class="fa-solid fa-rotate-right text-[10px]"></i>
                    <span x-text="resendCooldown > 0 ? `Resend in ${resendCooldown}s` : 'Resend Code'">Resend Code</span>
                </button>
            </form>
        </div>

        <!-- Back to Login -->
        <div class="mt-4 text-center text-xs text-gray-500">
            <a href="{{ route('login') }}" class="text-gray-500 hover:text-gray-800 font-medium inline-flex items-center gap-1">
                <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Sign In
            </a>
        </div>
    </div>
</div>
@endsection
