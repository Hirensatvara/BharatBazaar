<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\VendorOrder;
use App\Models\VendorProfile;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSales = Order::where('status', '!=', 'cancelled')->sum('total_amount');
        $totalCommissionEarned = VendorOrder::where('status', '!=', 'cancelled')->sum('commission_amount');
        $totalVendors = VendorProfile::count();
        $approvedVendors = VendorProfile::where('status', 'approved')->count();
        $pendingVendors = VendorProfile::where('status', 'pending')->count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalCustomers = User::where('role', 'customer')->count();

        $recentOrders = Order::with(['user', 'vendorOrders.vendor'])
            ->latest()
            ->take(6)
            ->get();

        $topVendors = VendorProfile::withCount('products')
            ->withSum('vendorOrders', 'subtotal')
            ->orderByDesc('vendor_orders_sum_subtotal')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalSales',
            'totalCommissionEarned',
            'totalVendors',
            'approvedVendors',
            'pendingVendors',
            'totalProducts',
            'totalOrders',
            'totalCustomers',
            'recentOrders',
            'topVendors'
        ));
    }
}
