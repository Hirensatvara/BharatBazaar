<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\OrderReplacement;
use App\Models\VendorOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $vendor = Auth::user()->vendorProfile;
        $query = $vendor->vendorOrders()->with(['order', 'orderItems.product']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('vendor.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $vendor = Auth::user()->vendorProfile;
        $vendorOrder = $vendor->vendorOrders()
            ->with(['order.user', 'orderItems.product', 'replacements.orderItem'])
            ->findOrFail($id);

        return view('vendor.orders.show', compact('vendorOrder'));
    }

    public function updateStatus(Request $request, $id)
    {
        $vendor = Auth::user()->vendorProfile;
        $vendorOrder = $vendor->vendorOrders()->findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'tracking_number' => 'nullable|string|max:100',
            'shipping_carrier' => 'nullable|string|max:100',
        ]);

        $vendorOrder->update([
            'status' => $request->status,
            'tracking_number' => $request->tracking_number,
            'shipping_carrier' => $request->shipping_carrier,
        ]);

        // Check if all sub-orders of the master order are delivered
        $masterOrder = $vendorOrder->order;
        $totalSubOrders = $masterOrder->vendorOrders()->count();
        $deliveredSubOrders = $masterOrder->vendorOrders()->where('status', 'delivered')->count();

        if ($totalSubOrders === $deliveredSubOrders) {
            $masterOrder->update(['status' => 'completed']);
        } elseif ($request->status === 'shipped' && $masterOrder->status === 'pending') {
            $masterOrder->update(['status' => 'processing']);
        }

        return back()->with('success', 'Order status updated to ' . ucfirst($request->status));
    }

    public function updateReplacementStatus(Request $request, $id)
    {
        $vendor = Auth::user()->vendorProfile;
        $replacement = OrderReplacement::where('vendor_id', $vendor->id)->findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,approved,rejected,completed',
            'vendor_note' => 'nullable|string|max:1000',
        ]);

        $replacement->update([
            'status' => $request->status,
            'vendor_note' => $request->vendor_note,
        ]);

        return back()->with('success', 'Replacement request updated to ' . ucfirst($request->status));
    }
}
