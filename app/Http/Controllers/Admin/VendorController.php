<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VendorProfile;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $query = VendorProfile::with('user')->withCount('products');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('store_name', 'like', "%{$request->q}%")
                  ->orWhereHas('user', function ($u) use ($request) {
                      $u->where('name', 'like', "%{$request->q}%")
                        ->orWhere('email', 'like', "%{$request->q}%");
                  });
            });
        }

        $vendors = $query->latest()->paginate(10)->withQueryString();

        return view('admin.vendors.index', compact('vendors'));
    }

    public function show($id)
    {
        $vendor = VendorProfile::with(['user', 'products.category', 'vendorOrders.order'])->findOrFail($id);
        return view('admin.vendors.show', compact('vendor'));
    }

    public function updateStatus(Request $request, $id)
    {
        $vendor = VendorProfile::findOrFail($id);
        $request->validate([
            'status' => 'required|in:pending,approved,suspended',
        ]);

        $vendor->update(['status' => $request->status]);

        return back()->with('success', "Vendor '{$vendor->store_name}' status updated to " . ucfirst($request->status));
    }

    public function updateCommission(Request $request, $id)
    {
        $vendor = VendorProfile::findOrFail($id);
        $request->validate([
            'commission_rate' => 'required|numeric|min:0|max:100',
        ]);

        $vendor->update(['commission_rate' => $request->commission_rate]);

        return back()->with('success', "Commission rate for '{$vendor->store_name}' updated to {$request->commission_rate}%");
    }
}
