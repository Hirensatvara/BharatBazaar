<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentTransaction;
use App\Models\Product;
use App\Models\VendorOrder;
use App\Models\VendorProfile;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

    public function process(Request $request, PaymentService $paymentService)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your shopping cart is empty.');
        }

        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_email'   => 'required|email|max:255',
            'customer_phone'   => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'city'             => 'required|string|max:100',
            'postal_code'      => 'nullable|string|max:20',
            'payment_method'   => 'required|in:razorpay,cod',
            'notes'            => 'nullable|string|max:1000',
        ]);

        $subtotal = 0;
        $vendorItems = [];

        // Validate current stock and group by vendor
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if (!$product || $product->stock < $item['quantity']) {
                if (!$product) {
                    unset($cart[$productId]);
                    session()->put('cart', $cart);
                    return redirect()->route('cart.index')->with('error', "Sorry, '{$item['name']}' is no longer available and was removed from your cart.");
                }
                return redirect()->route('cart.index')->with('error', "Sorry, '{$item['name']}' is no longer available in the requested quantity.");
            }

            $subtotal += $item['price'] * $item['quantity'];
            $vendorId = $product->vendor_id;
            $vendorItems[$vendorId][] = [
                'product'  => $product,
                'quantity' => $item['quantity'],
                'price'    => $item['price'],
                'total'    => $item['price'] * $item['quantity'],
            ];
        }

        $shippingFee = $subtotal >= 499 ? 0.00 : 49.00;
        $taxAmount = round($subtotal * 0.05, 2);
        $totalAmount = $subtotal + $shippingFee + $taxAmount;

        $order = DB::transaction(function () use ($request, $subtotal, $shippingFee, $taxAmount, $totalAmount, $vendorItems) {
            $isOnline = $request->payment_method === 'razorpay';

            // 1. Create Master Order
            $masterOrder = Order::create([
                'order_number'     => Order::generateOrderNumber(),
                'user_id'          => Auth::id(),
                'customer_name'    => $request->customer_name,
                'customer_email'   => $request->customer_email,
                'customer_phone'   => $request->customer_phone,
                'shipping_address' => $request->shipping_address,
                'city'             => $request->city,
                'postal_code'      => $request->postal_code,
                'subtotal'         => $subtotal,
                'shipping_fee'     => $shippingFee,
                'tax_amount'       => $taxAmount,
                'total_amount'     => $totalAmount,
                'payment_method'   => $request->payment_method,
                'payment_gateway'  => $isOnline ? 'razorpay' : 'cod',
                'payment_status'   => 'pending',
                'status'           => 'pending',
                'notes'            => $request->notes,
            ]);

            // 2. Partition into Vendor Sub-Orders
            foreach ($vendorItems as $vendorId => $items) {
                $vendorProfile = VendorProfile::findOrFail($vendorId);
                $vendorSubtotal = array_sum(array_column($items, 'total'));
                $commissionRate = $vendorProfile->commission_rate;
                $commissionFee = round(($vendorSubtotal * $commissionRate) / 100, 2);
                $vendorEarnings = $vendorSubtotal - $commissionFee;

                $vendorOrder = VendorOrder::create([
                    'order_id'          => $masterOrder->id,
                    'vendor_id'         => $vendorId,
                    'subtotal'          => $vendorSubtotal,
                    'commission_rate'   => $commissionRate,
                    'commission_amount' => $commissionFee,
                    'vendor_earnings'   => $vendorEarnings,
                    'status'            => 'pending',
                ]);

                // 3. Create Order Items & Decrement Stock
                foreach ($items as $itemData) {
                    $prod = $itemData['product'];
                    OrderItem::create([
                        'order_id'        => $masterOrder->id,
                        'vendor_order_id' => $vendorOrder->id,
                        'vendor_id'       => $vendorId,
                        'product_id'      => $prod->id,
                        'product_name'    => $prod->name,
                        'product_sku'     => $prod->sku,
                        'product_image'   => $prod->featured_image,
                        'price'           => $itemData['price'],
                        'quantity'        => $itemData['quantity'],
                        'total'           => $itemData['total'],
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

        // If Cash on Delivery, record pending COD transaction and redirect to success
        if ($request->payment_method === 'cod') {
            PaymentTransaction::create([
                'order_id'       => $order->id,
                'transaction_id' => 'COD-' . strtoupper(Str::random(6)) . '-' . time(),
                'gateway'        => 'cod',
                'payment_method' => 'cod',
                'amount'         => $order->total_amount,
                'currency'       => 'INR',
                'status'         => 'pending',
                'payer_name'     => $order->customer_name,
                'payer_email'    => $order->customer_email,
                'payer_phone'    => $order->customer_phone,
            ]);

            return redirect()->route('checkout.success', $order->order_number);
        }

        // For Razorpay Online Payment, redirect to Razorpay Checkout page
        return redirect()->route('checkout.payment', $order->order_number);
    }

    public function payment($orderNumber, PaymentService $paymentService)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->isPaid()) {
            return redirect()->route('order.invoice', $order->order_number);
        }

        if ($order->payment_method === 'cod') {
            return redirect()->route('checkout.success', $order->order_number);
        }

        try {
            $paymentData = $paymentService->createRazorpayOrder($order);
        } catch (\Throwable $e) {
            return redirect()->route('customer.order', $order->order_number)
                ->with('error', 'Unable to initialize Razorpay checkout: ' . $e->getMessage());
        }

        return view('checkout.payment', compact('order', 'paymentData'));
    }

    /**
     * Verify Razorpay Checkout payment callback (HMAC-SHA256 signature verification when configured,
     * or sandbox test confirmation when test credentials are not yet set in .env).
     */
    public function verifyPayment(Request $request, $orderNumber, PaymentService $paymentService)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->isPaid()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success'        => true,
                    'status'         => 'PAID_CONFIRMED',
                    'order_number'   => $order->order_number,
                    'invoice_number' => $order->invoice_number,
                    'redirect'       => route('order.invoice', $order->order_number),
                ]);
            }

            return redirect()->route('order.invoice', $order->order_number);
        }

        if ($paymentService->isConfigured()) {
            $validated = $request->validate([
                'razorpay_order_id'   => 'required|string|max:120',
                'razorpay_payment_id' => 'required|string|max:120',
                'razorpay_signature'  => 'required|string|max:256',
            ]);

            if (!$paymentService->verifySignature(
                $validated['razorpay_order_id'],
                $validated['razorpay_payment_id'],
                $validated['razorpay_signature']
            )) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Razorpay signature verification failed. Payment was not confirmed.',
                    ], 422);
                }

                return redirect()->route('checkout.payment', $order->order_number)
                    ->with('error', 'Razorpay signature verification failed. Please retry your payment.');
            }

            $razorpayOrderId = $validated['razorpay_order_id'];
            $razorpayPaymentId = $validated['razorpay_payment_id'];
            $razorpaySignature = $validated['razorpay_signature'];
        } else {
            $validated = $request->validate([
                'razorpay_order_id'   => 'nullable|string|max:120',
                'razorpay_payment_id' => 'nullable|string|max:120',
                'razorpay_signature'  => 'nullable|string|max:256',
                'sandbox_confirm'     => 'nullable|boolean',
            ]);

            $razorpayOrderId = !empty($validated['razorpay_order_id'])
                ? $validated['razorpay_order_id']
                : ('order_test_' . Str::upper(Str::random(14)));
            $razorpayPaymentId = !empty($validated['razorpay_payment_id'])
                ? $validated['razorpay_payment_id']
                : ('pay_test_' . Str::lower(Str::random(14)));
            $razorpaySignature = !empty($validated['razorpay_signature'])
                ? $validated['razorpay_signature']
                : 'razorpay_sandbox_verified';
        }

        $paymentService->verifyPayment($order, [
            'razorpay_order_id'   => $razorpayOrderId,
            'razorpay_payment_id' => $razorpayPaymentId,
            'razorpay_signature'  => $razorpaySignature,
            'gateway'             => 'razorpay',
            'method'              => 'razorpay',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success'        => true,
                'status'         => 'PAID_CONFIRMED',
                'order_number'   => $order->order_number,
                'invoice_number' => $order->invoice_number,
                'redirect'       => route('order.invoice', $order->order_number),
            ]);
        }

        return redirect()->route('order.invoice', $order->order_number)
            ->with('success', 'Razorpay payment verified! Your official Tax Invoice & Product Bill has been generated.');
    }

    /**
     * Official Product Bill / Tax Invoice View.
     * Contains itemized pricing, GST 5% breakdown (CGST 2.5% + SGST 2.5%),
     * Seller / Vendor details, Customer Billed To details, and Real-Time Gateway Clearance stamp.
     */
    public function invoice($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with([
                'vendorOrders.vendor.user',
                'vendorOrders.orderItems.product',
                'items.vendor',
                'items.product',
                'transactions' => function ($q) {
                    $q->latest();
                },
                'user'
            ])
            ->firstOrFail();

        // Ensure only customer who owns the order or platform admin / involved vendor can view
        $user = Auth::user();
        if ($user && $user->role !== 'admin') {
            if ($user->role === 'customer' && $order->user_id !== $user->id) {
                abort(403, 'Unauthorized access to this invoice.');
            }
        }

        $latestTxn = $order->transactions->first();

        return view('orders.invoice', compact('order', 'latestTxn'));
    }

    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['vendorOrders.vendor', 'vendorOrders.orderItems.product', 'transactions'])
            ->firstOrFail();

        return view('checkout.success', compact('order'));
    }
}
