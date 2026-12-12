<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        // Automatically purge any products that were deleted by admin or vendor
        if (!empty($cart)) {
            $existingProductIds = Product::whereIn('id', array_keys($cart))->pluck('id')->toArray();
            $filteredCart = array_intersect_key($cart, array_flip($existingProductIds));
            if (count($filteredCart) !== count($cart)) {
                $cart = $filteredCart;
                session()->put('cart', $cart);
            }
        }
        
        // Group items by vendor
        $vendorGroups = [];
        $subtotal = 0;

        foreach ($cart as $id => $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $vendorId = $item['vendor_id'];
            
            if (!isset($vendorGroups[$vendorId])) {
                $vendorGroups[$vendorId] = [
                    'vendor_name' => $item['vendor_name'],
                    'vendor_slug' => $item['vendor_slug'],
                    'items' => [],
                    'subtotal' => 0,
                ];
            }

            $vendorGroups[$vendorId]['items'][$id] = $item;
            $vendorGroups[$vendorId]['subtotal'] += $item['price'] * $item['quantity'];
        }

        $shippingFee = count($vendorGroups) > 0 ? ($subtotal >= 499 ? 0.00 : 49.00) : 0.00;
        $total = $subtotal + $shippingFee;

        return view('cart.index', compact('cart', 'vendorGroups', 'subtotal', 'shippingFee', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $product = Product::with('vendor')->findOrFail($request->product_id);
        $quantity = (int) $request->input('quantity', 1);

        if ($product->stock < $quantity) {
            return back()->with('error', 'Sorry, only ' . $product->stock . ' units are currently in stock.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $newQty = $cart[$product->id]['quantity'] + $quantity;
            if ($newQty > $product->stock) {
                return back()->with('error', 'Cannot add more units than available stock.');
            }
            $cart[$product->id]['quantity'] = $newQty;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => (float) $product->price,
                'image' => $product->featured_image,
                'quantity' => $quantity,
                'stock' => $product->stock,
                'vendor_id' => $product->vendor_id,
                'vendor_name' => $product->vendor->store_name ?? 'MarketHub Partner',
                'vendor_slug' => $product->vendor->slug ?? '#',
            ];
        }

        session()->put('cart', $cart);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Item added to cart!',
                'cartCount' => array_sum(array_column($cart, 'quantity')),
            ]);
        }

        return redirect()->back()->with('success', 'Item successfully added to cart!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $cart = session()->get('cart', []);

        if (isset($cart[$request->product_id])) {
            if ($request->quantity > $product->stock) {
                return back()->with('error', 'Maximum available stock is ' . $product->stock);
            }
            $cart[$request->product_id]['quantity'] = (int) $request->quantity;
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully.');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->product_id])) {
            unset($cart[$request->product_id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Cart cleared successfully.');
    }
}
