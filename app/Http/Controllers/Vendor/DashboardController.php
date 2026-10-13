<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorOrder;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $vendor = Auth::user()->vendorProfile;
        
        $totalSales = $vendor->vendorOrders()->where('status', '!=', 'cancelled')->sum('subtotal');
        $netEarnings = $vendor->balance;
        $totalOrdersCount = $vendor->vendorOrders()->count();
        $pendingOrdersCount = $vendor->vendorOrders()->where('status', 'pending')->count();
        $totalProductsCount = $vendor->products()->count();

        $recentOrders = $vendor->vendorOrders()
            ->with(['order', 'orderItems'])
            ->latest()
            ->take(5)
            ->get();

        return view('vendor.dashboard', compact(
            'vendor',
            'totalSales',
            'netEarnings',
            'totalOrdersCount',
            'pendingOrdersCount',
            'totalProductsCount',
            'recentOrders'
        ));
    }

    public function pendingApproval()
    {
        $vendor = Auth::user()->vendorProfile;
        return view('vendor.pending-approval', compact('vendor'));
    }
}
