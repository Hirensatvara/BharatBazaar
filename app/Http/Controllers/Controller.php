<?php

namespace App\Http\Controllers;

use App\Models\User;

abstract class Controller
{
    /**
     * Redirect authenticated users after login or verification.
     */
    protected function redirectBasedOnRole(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }
        if ($user->isVendor()) {
            return redirect()->intended(route('vendor.dashboard'));
        }
        return redirect()->intended(route('home'));
    }
}
