<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\VendorOrder;
use App\Models\VendorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty. Please add items before checking out.');
        }

        $subtotal = 0;
        $vendorGroups = [];

        foreach ($cart as $id => $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $vendorId = $item['vendor_id'];
            if (!isset($vendorGroups[$vendorId])) {
                $vendorGroups[$vendorId] = [
                    'vendor_name' => $item['vendor_name'],
                    'items' => [],
                    'subtotal' => 0,
                ];
            }
            $vendorGroups[$vendorId]['items'][] = $item;
            $vendorGroups[$vendorId]['subtotal'] += $item['price'] * $item['quantity'];
        }

        $shippingFee = $subtotal >= 499 ? 0.00 : 49.00;
        $taxAmount = round($subtotal * 0.05, 2); // 5% GST (2.5% CGST + 2.5% SGST)
        $total = $subtotal + $shippingFee + $taxAmount;

        $user = Auth::user();

        return view('checkout.index', compact('cart', 'vendorGroups', 'subtotal', 'shippingFee', 'taxAmount', 'total', 'user'));
    }

    public function process(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your shopping cart is empty.');
        }

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'payment_method' => 'required|in:cod,card,bank_transfer,upi,netbanking',
            'notes' => 'nullable|string|max:1000',
        ]);

        $subtotal = 0;
        $vendorItems = [];

        // Validate current stock and group by vendor
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if (!$product || $product->stock < $item['quantity']) {
                return redirect()->route('cart.index')->with('error', "Sorry, '{$item['name']}' is no longer available in the requested quantity.");
            }

            $subtotal += $item['price'] * $item['quantity'];
            $vendorId = $product->vendor_id;
            $vendorItems[$vendorId][] = [
                'product' => $product,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'total' => $item['price'] * $item['quantity'],
            ];
        }

        $shippingFee = $subtotal >= 499 ? 0.00 : 49.00;
        $taxAmount = round($subtotal * 0.05, 2);
        $totalAmount = $subtotal + $shippingFee + $taxAmount;

        $order = DB::transaction(function () use ($request, $subtotal, $shippingFee, $taxAmount, $totalAmount, $vendorItems) {
            // 1. Create Master Order
            $masterOrder = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => Auth::id(),
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'shipping_address' => $request->shipping_address,
                'city' => $request->city,
                'postal_code' => $request->postal_code,
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'paid',
                'status' => 'processing',
                'notes' => $request->notes,
            ]);

            // 2. Partition into Vendor Sub-Orders
            foreach ($vendorItems as $vendorId => $items) {
                $vendorProfile = VendorProfile::findOrFail($vendorId);
                $vendorSubtotal = array_sum(array_column($items, 'total'));
                $commissionRate = $vendorProfile->commission_rate;
                $commissionFee = round(($vendorSubtotal * $commissionRate) / 100, 2);
                $vendorEarnings = $vendorSubtotal - $commissionFee;

                $vendorOrder = VendorOrder::create([
                    'order_id' => $masterOrder->id,
                    'vendor_id' => $vendorId,
                    'subtotal' => $vendorSubtotal,
                    'commission_rate' => $commissionRate,
                    'commission_amount' => $commissionFee,
                    'vendor_earnings' => $vendorEarnings,
                    'status' => 'pending',
                ]);

                // 3. Create Order Items & Decrement Stock
                foreach ($items as $itemData) {
                    $prod = $itemData['product'];
                    OrderItem::create([
                        'order_id' => $masterOrder->id,
                        'vendor_order_id' => $vendorOrder->id,
                        'vendor_id' => $vendorId,
                        'product_id' => $prod->id,
                        'product_name' => $prod->name,
                        'product_sku' => $prod->sku,
                        'product_image' => $prod->featured_image,
                        'price' => $itemData['price'],
                        'quantity' => $itemData['quantity'],
                        'total' => $itemData['total'],
                    ]);

                    // Decrement stock
                    $prod->decrement('stock', $itemData['quantity']);
                }

                // Credit Vendor Balance
                $vendorProfile->increment('balance', $vendorEarnings);
            }

            return $masterOrder;
        });

        // Clear cart
        session()->forget('cart');

        return redirect()->route('checkout.success', $order->order_number);
    }

    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['vendorOrders.vendor', 'vendorOrders.orderItems.product'])
            ->firstOrFail();

        return view('checkout.success', compact('order'));
    }
}
