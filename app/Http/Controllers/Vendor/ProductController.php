<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $vendor = Auth::user()->vendorProfile;
        $query = $vendor->products()->with('category');

        if ($request->filled('q')) {
            $query->where('name', 'like', "%{$request->q}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        return view('vendor.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::active()->whereNull('parent_id')->with('children')->get();
        return view('vendor.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $vendor = Auth::user()->vendorProfile;

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0.01',
            'compare_price' => 'nullable|numeric|gt:price',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|max:50|unique:products,sku',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_url' => 'nullable|url',
            'status' => 'required|in:active,draft,inactive',
        ]);

        $featuredImagePath = null;
        if ($request->hasFile('featured_image')) {
            $featuredImagePath = $request->file('featured_image')->store('products', 'public');
            $featuredImagePath = '/storage/' . $featuredImagePath;
        } elseif ($request->filled('image_url')) {
            $featuredImagePath = $request->image_url;
        } else {
            $featuredImagePath = 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80';
        }

        $slug = Str::slug($request->name) . '-' . rand(100, 999);

        Product::create([
            'vendor_id' => $vendor->id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => $slug,
            'sku' => $request->sku ?? ('SKU-' . strtoupper(Str::random(6))),
            'price' => $request->price,
            'compare_price' => $request->compare_price,
            'stock' => $request->stock,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'featured_image' => $featuredImagePath,
            'is_featured' => $request->boolean('is_featured'),
            'status' => $request->status,
        ]);

        return redirect()->route('vendor.products.index')->with('success', 'Product created successfully!');
    }

    public function edit($id)
    {
        $vendor = Auth::user()->vendorProfile;
        $product = $vendor->products()->findOrFail($id);
        $categories = Category::active()->whereNull('parent_id')->with('children')->get();

        return view('vendor.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $vendor = Auth::user()->vendorProfile;
        $product = $vendor->products()->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0.01',
            'compare_price' => 'nullable|numeric|gt:price',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|max:50|unique:products,sku,' . $product->id,
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_url' => 'nullable|url',
            'status' => 'required|in:active,draft,inactive',
        ]);

        $featuredImagePath = $product->featured_image;
        if ($request->hasFile('featured_image')) {
            $featuredImagePath = '/storage/' . $request->file('featured_image')->store('products', 'public');
        } elseif ($request->filled('image_url')) {
            $featuredImagePath = $request->image_url;
        }

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'sku' => $request->sku ?? $product->sku,
            'price' => $request->price,
            'compare_price' => $request->compare_price,
            'stock' => $request->stock,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'featured_image' => $featuredImagePath,
            'is_featured' => $request->boolean('is_featured'),
            'status' => $request->status,
        ]);

        return redirect()->route('vendor.products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $vendor = Auth::user()->vendorProfile;
        $product = $vendor->products()->findOrFail($id);
        $product->delete();

        return redirect()->route('vendor.products.index')->with('success', 'Product deleted successfully.');
    }
}
