<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['vendor', 'category']);

        if ($request->filled('q')) {
            $query->where('name', 'like', "%{$request->q}%")
                  ->orWhere('sku', 'like', "%{$request->q}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $products = $query->latest()->paginate(15)->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function toggleFeatured($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['is_featured' => !$product->is_featured]);

        return back()->with('success', "Product '{$product->name}' featured status updated.");
    }

    public function toggleStatus($id)
    {
        $product = Product::findOrFail($id);
        $newStatus = $product->status === 'active' ? 'inactive' : 'active';
        $product->update(['status' => $newStatus]);

        return back()->with('success', "Product '{$product->name}' status updated to {$newStatus}.");
    }

    public function destroy($id)
    {
        $product = Product::with('vendor')->findOrFail($id);
        $name = $product->name;
        $vendorName = $product->vendor->store_name ?? 'Vendor';

        $product->delete();

        return back()->with('success', "Product '{$name}' (from {$vendorName}) was permanently deleted from the marketplace and vendor catalog.");
    }
}
