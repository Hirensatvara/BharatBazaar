<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VendorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to access the vendor portal.');
        }

        $user = Auth::user();

        if (!$user->isVendor()) {
            abort(403, 'Unauthorized. Vendor access only.');
        }

        $profile = $user->vendorProfile;
        if (!$profile) {
            return redirect()->route('home')->with('error', 'Vendor profile not found. Please contact support.');
        }

        if ($profile->status === 'pending') {
            return redirect()->route('vendor.pending-approval');
        }

        if ($profile->status === 'suspended') {
            return redirect()->route('home')->with('error', 'Your vendor account is suspended. Please contact platform support.');
        }

        return $next($request);
    }
}
