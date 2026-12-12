@extends('layouts.app')

@section('title', 'Verify Your Email')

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

        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-100 mb-4">
                <i class="fa-solid fa-envelope-open-text text-indigo-600 text-2xl"></i>
            </div>
            <h2 class="text-2xl font-black text-gray-900">Verify Your Email</h2>
            <p class="text-sm text-gray-500 mt-2">
                We need to verify <strong class="text-gray-700">{{ Auth::user()->email }}</strong>
            </p>
        </div>

        <!-- Success / Info Messages -->
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700 text-center">
                <i class="fa-solid fa-check-circle mr-1"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Errors -->
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700 text-center">
                <i class="fa-solid fa-triangle-exclamation mr-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <!-- Step 1: Send OTP -->
        <div class="mb-6">
            <form action="{{ route('verification.send') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-sm shadow-md shadow-indigo-200 transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i>
                    Send Verification Code
                </button>
            </form>
        </div>

        <!-- Divider -->
        <div class="relative mb-6">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-200"></div>
            </div>
            <div class="relative flex justify-center">
                <span class="bg-white px-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Enter Code</span>
            </div>
        </div>

        <!-- Step 2: Enter OTP -->
        <form action="{{ route('verification.verify') }}" method="POST" id="otpForm">
            @csrf
            <div class="mb-4">
                <label for="otp" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2 text-center">6-Digit Verification Code</label>
                <div class="flex justify-center gap-2" id="otpInputContainer">
                    <input type="text" maxlength="1" class="otp-input w-12 h-14 text-center text-xl font-bold rounded-xl border-2 border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" data-index="0" autofocus>
                    <input type="text" maxlength="1" class="otp-input w-12 h-14 text-center text-xl font-bold rounded-xl border-2 border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" data-index="1">
                    <input type="text" maxlength="1" class="otp-input w-12 h-14 text-center text-xl font-bold rounded-xl border-2 border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" data-index="2">
                    <input type="text" maxlength="1" class="otp-input w-12 h-14 text-center text-xl font-bold rounded-xl border-2 border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" data-index="3">
                    <input type="text" maxlength="1" class="otp-input w-12 h-14 text-center text-xl font-bold rounded-xl border-2 border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" data-index="4">
                    <input type="text" maxlength="1" class="otp-input w-12 h-14 text-center text-xl font-bold rounded-xl border-2 border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" data-index="5">
                </div>
                <input type="hidden" name="otp" id="otpHidden">
            </div>

            <button type="submit" class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm shadow-md shadow-emerald-200 transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-shield-check"></i>
                Verify Email
            </button>
        </form>

        <!-- Resend Info -->
        <div class="mt-6 text-center text-xs text-gray-500">
            <p>Didn't receive the code? Check your spam folder or click "Send Verification Code" above.</p>
        </div>

        <!-- Logout Option -->
        <div class="mt-4 text-center">
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-xs text-gray-400 hover:text-red-500 transition">
                    <i class="fa-solid fa-right-from-bracket mr-1"></i> Sign out and use a different account
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputs = document.querySelectorAll('.otp-input');
        const hiddenInput = document.getElementById('otpHidden');
        const form = document.getElementById('otpForm');

        function updateHidden() {
            let otp = '';
            inputs.forEach(input => otp += input.value);
            hiddenInput.value = otp;
        }

        inputs.forEach((input, index) => {
            input.addEventListener('input', function (e) {
                this.value = this.value.replace(/[^0-9]/g, '');
                if (this.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
                updateHidden();

                // Auto-submit when all 6 digits are entered
                if (hiddenInput.value.length === 6) {
                    form.submit();
                }
            });

            input.addEventListener('keydown', function (e) {
                if (e.key === 'Backspace' && this.value === '' && index > 0) {
                    inputs[index - 1].focus();
                    inputs[index - 1].value = '';
                    updateHidden();
                }
            });

            // Handle paste
            input.addEventListener('paste', function (e) {
                e.preventDefault();
                const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '').substring(0, 6);
                for (let i = 0; i < pasted.length && i < inputs.length; i++) {
                    inputs[i].value = pasted[i];
                }
                updateHidden();
                if (pasted.length >= 6) {
                    form.submit();
                } else if (pasted.length > 0) {
                    inputs[Math.min(pasted.length, inputs.length - 1)].focus();
                }
            });
        });
    });
</script>
@endsection
