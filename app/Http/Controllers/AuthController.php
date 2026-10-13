<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->status !== 'active') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account is suspended or inactive. Please contact support.']);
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
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
        ];

        if ($role === 'vendor') {
            $rules['store_name'] = 'required|string|max:255|unique:vendor_profiles,store_name';
            $rules['store_description'] = 'nullable|string|max:1000';
            $rules['store_phone'] = 'nullable|string|max:20';
            $rules['store_address'] = 'nullable|string|max:255';
        }

        $request->validate($rules);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role,
            'phone' => $request->phone,
            'status' => 'active',
        ]);

        if ($role === 'vendor') {
            VendorProfile::create([
                'user_id' => $user->id,
                'store_name' => $request->store_name,
                'slug' => Str::slug($request->store_name) . '-' . rand(100, 999),
                'description' => $request->store_description,
                'phone' => $request->store_phone ?? $request->phone,
                'address' => $request->store_address,
                'commission_rate' => 10.00,
                'balance' => 0.00,
                'status' => 'approved', // Auto-approved for seamless demo/testing
            ]);
        }

        Auth::login($user);

        return $this->redirectBasedOnRole($user);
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
