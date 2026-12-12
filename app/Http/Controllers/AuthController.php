<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\VendorProfile;
use App\Rules\NoDisposableEmail;
use App\Services\OtpMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // OTP lives 10 minutes in file cache (no database)
    private const OTP_TTL = 600;

    private function otpCacheKey(int $userId): string
    {
        return 'email_otp:' . $userId;
    }

    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if (is_null($user->email_verified_at)) {
                return redirect()->route('verification.notice');
            }
            return $this->redirectBasedOnRole($user);
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email', new NoDisposableEmail],
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->status !== 'active') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Your account is suspended or inactive. Please contact support.',
                ]);
            }

            if (is_null($user->email_verified_at)) {
                return redirect()->route('verification.notice');
            }

            return $this->redirectBasedOnRole($user);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $role = $request->input('account_type', 'customer') === 'vendor' ? 'vendor' : 'customer';

        $rules = [
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users', new NoDisposableEmail],
            'password' => 'required|string|min:8|confirmed',
            // Phone: required, exactly 10 digits, must start with 6-9 (Indian mobile)
            'phone'    => ['required', 'digits:10', 'regex:/^[6-9][0-9]{9}$/'],
        ];

        if ($role === 'vendor') {
            $rules['store_name']        = 'required|string|max:255|unique:vendor_profiles,store_name';
            $rules['store_description'] = 'nullable|string|max:1000';
            $rules['store_phone']       = 'nullable|string|max:20';
            $rules['store_address']     = 'nullable|string|max:255';
        }

        $request->validate($rules, [
            'phone.required' => 'Mobile number is required.',
            'phone.digits'   => 'Mobile number must be exactly 10 digits.',
            'phone.regex'    => 'Please enter a valid Indian mobile number (starts with 6, 7, 8, or 9).',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $role,
            'phone'    => $request->phone,
            'status'   => 'active',
        ]);

        if ($role === 'vendor') {
            VendorProfile::create([
                'user_id'         => $user->id,
                'store_name'      => $request->store_name,
                'slug'            => Str::slug($request->store_name) . '-' . rand(100, 999),
                'description'     => $request->store_description,
                'phone'           => $request->store_phone ?? $request->phone,
                'address'         => $request->store_address,
                'commission_rate' => 10.00,
                'balance'         => 0.00,
                'status'          => 'approved',
            ]);
        }

        Auth::login($user);

        // Generate OTP — stored in FILE CACHE only (zero database writes)
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        Cache::put($this->otpCacheKey($user->id), $otp, self::OTP_TTL);

        try {
            app(OtpMailService::class)->sendVerificationOtp($user, $otp);
            $message = 'Account created! A 6-digit verification code has been sent to ' . $user->email . '. Check your inbox and spam folder.';
        } catch (\Throwable $e) {
            Log::error('Registration OTP mail failed for ' . $user->email . ': ' . $e->getMessage());
            Cache::forget($this->otpCacheKey($user->id));
            $message = 'Account created! Could not send verification email automatically. Please click "Send Verification Code" below.';
        }

        return redirect()->route('verification.notice')->with('success', $message);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been successfully logged out.');
    }

    private function redirectBasedOnRole(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }
        if ($user->isVendor()) {
            return redirect()->intended(route('vendor.dashboard'));
        }
        return redirect()->intended(route('customer.dashboard'));
    }
}
