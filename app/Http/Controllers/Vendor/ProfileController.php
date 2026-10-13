<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $vendor = Auth::user()->vendorProfile;
        return view('vendor.profile.edit', compact('vendor'));
    }

    public function update(Request $request)
    {
        $vendor = Auth::user()->vendorProfile;

        $request->validate([
            'store_name' => 'required|string|max:255|unique:vendor_profiles,store_name,' . $vendor->id,
            'description' => 'nullable|string|max:1000',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'logo_url' => 'nullable|url',
            'banner_url' => 'nullable|url',
        ]);

        $logoPath = $vendor->logo;
        if ($request->hasFile('logo')) {
            $logoPath = '/storage/' . $request->file('logo')->store('vendors', 'public');
        } elseif ($request->filled('logo_url')) {
            $logoPath = $request->logo_url;
        }

        $bannerPath = $vendor->banner;
        if ($request->hasFile('banner')) {
            $bannerPath = '/storage/' . $request->file('banner')->store('vendors', 'public');
        } elseif ($request->filled('banner_url')) {
            $bannerPath = $request->banner_url;
        }

        $vendor->update([
            'store_name' => $request->store_name,
            'description' => $request->description,
            'phone' => $request->phone,
            'address' => $request->address,
            'logo' => $logoPath,
            'banner' => $bannerPath,
        ]);

        return back()->with('success', 'Shop settings updated successfully!');
    }
}
