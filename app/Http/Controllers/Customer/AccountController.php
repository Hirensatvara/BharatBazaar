<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderReplacement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $orders = Order::where('user_id', $user->id)
            ->with(['vendorOrders.vendor', 'orderItems', 'replacements'])
            ->latest()
            ->paginate(10);

        $totalSpent = Order::where('user_id', $user->id)
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        $completedOrdersCount = Order::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        return view('customer.dashboard', compact('user', 'orders', 'totalSpent', 'completedOrdersCount'));
    }

    public function orderDetail($orderNumber)
    {
        $user = Auth::user();
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', $user->id)
            ->with(['vendorOrders.vendor', 'vendorOrders.orderItems.replacements', 'replacements.vendor', 'replacements.orderItem'])
            ->firstOrFail();

        return view('customer.order-detail', compact('order'));
    }

    public function requestReplacement(Request $request, $orderNumber)
    {
        $user = Auth::user();
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Enforce 7-Day Replacement Policy strictly
        if (!$order->isEligibleForReplacement()) {
            return back()->with('error', 'The 7-day replacement window for this order has expired. Products can only be replaced within 7 days of order placement / delivery.');
        }

        $request->validate([
            'order_item_id' => 'required|exists:order_items,id',
            'reason'        => 'required|string|in:Damaged during transit,Defective / Not working,Wrong item received,Missing accessories / parts,Quality not as expected,Other',
            'details'       => 'required|string|max:1000',
        ]);

        $orderItem = $order->orderItems()->findOrFail($request->order_item_id);

        // Check if an open replacement request already exists
        $existing = OrderReplacement::where('order_item_id', $orderItem->id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existing) {
            return back()->with('error', 'A replacement request is already active for this product (Status: ' . ucfirst($existing->status) . ').');
        }

        OrderReplacement::create([
            'order_id'        => $order->id,
            'vendor_order_id' => $orderItem->vendor_order_id,
            'order_item_id'   => $orderItem->id,
            'user_id'         => $user->id,
            'vendor_id'       => $orderItem->vendor_id,
            'reason'          => $request->reason,
            'details'         => $request->details,
            'status'          => 'pending',
        ]);

        return back()->with('success', 'Your 7-day replacement request for "' . $orderItem->product_name . '" has been submitted successfully. The vendor will process your replacement.');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $user->update($request->only('name', 'phone', 'address'));

        return back()->with('success', 'Profile updated successfully.');
    }
}
