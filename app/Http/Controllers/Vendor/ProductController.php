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

        // Auto-extract real image URL if user pasted a Google imgres URL
        if ($request->filled('image_url')) {
            $rawUrl = trim($request->image_url);
            if (str_contains($rawUrl, 'google.') && str_contains($rawUrl, 'imgurl=')) {
                $query = [];
                parse_str(parse_url($rawUrl, PHP_URL_QUERY) ?? '', $query);
                if (!empty($query['imgurl'])) {
                    $request->merge(['image_url' => urldecode($query['imgurl'])]);
                }
            }
        }

        $request->validate([
            'name'              => 'required|string|max:255',
            'category_id'       => 'required|exists:categories,id',
            'price'             => 'required|numeric|min:0.01',
            'compare_price'     => 'nullable|numeric|gt:price',
            'stock'             => 'required|integer|min:0',
            'sku'               => 'nullable|string|max:50|unique:products,sku',
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'featured_image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_url'         => [
                'nullable',
                'url',
                'max:2000',
                function ($attribute, $value, $fail) {
                    if ($value) {
                        if (str_contains($value, 'google.com/search') && !str_contains($value, 'imgurl=')) {
                            $fail('Google search result page links cannot be used. Please right-click the image → "Copy image address" to get the direct image URL.');
                            return;
                        }
                    }
                },
            ],
            'status'            => 'required|in:active,draft,inactive',
        ], [
            'image_url.max' => 'The image URL is too long (max 2000 characters). Use a shorter direct image URL.',
        ]);

        // Handle image
        $featuredImagePath = null;
        if ($request->hasFile('featured_image')) {
            $featuredImagePath = '/storage/' . $request->file('featured_image')->store('products', 'public');
        } elseif ($request->filled('image_url')) {
            $featuredImagePath = $request->image_url;
        } else {
            $featuredImagePath = 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80';
        }

        // Generate guaranteed-unique slug using microtime + random
        $slug = $this->generateUniqueSlug($request->name);

        // Generate guaranteed-unique SKU
        $sku = $request->sku ?? $this->generateUniqueSku();

        Product::create([
            'vendor_id'         => $vendor->id,
            'category_id'       => $request->category_id,
            'name'              => $request->name,
            'slug'              => $slug,
            'sku'               => $sku,
            'price'             => $request->price,
            'compare_price'     => $request->compare_price,
            'stock'             => $request->stock,
            'short_description' => $request->short_description,
            'description'       => $request->description,
            'featured_image'    => $featuredImagePath,
            'is_featured'       => $request->boolean('is_featured'),
            'status'            => $request->status,
        ]);

        return redirect()->route('vendor.products.index')
            ->with('success', 'Product "' . $request->name . '" created successfully!');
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

        // Auto-extract real image URL if user pasted a Google imgres URL
        if ($request->filled('image_url')) {
            $rawUrl = trim($request->image_url);
            if (str_contains($rawUrl, 'google.') && str_contains($rawUrl, 'imgurl=')) {
                $query = [];
                parse_str(parse_url($rawUrl, PHP_URL_QUERY) ?? '', $query);
                if (!empty($query['imgurl'])) {
                    $request->merge(['image_url' => urldecode($query['imgurl'])]);
                }
            }
        }

        $request->validate([
            'name'              => 'required|string|max:255',
            'category_id'       => 'required|exists:categories,id',
            'price'             => 'required|numeric|min:0.01',
            'compare_price'     => 'nullable|numeric|gt:price',
            'stock'             => 'required|integer|min:0',
            // Exclude current product's own SKU from unique check
            'sku'               => 'nullable|string|max:50|unique:products,sku,' . $product->id,
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'featured_image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_url'         => [
                'nullable',
                'url',
                'max:2000',
                function ($attribute, $value, $fail) {
                    if ($value) {
                        if (str_contains($value, 'google.com/search') && !str_contains($value, 'imgurl=')) {
                            $fail('Google search result page links cannot be used. Please right-click the image → "Copy image address" to get the direct image URL.');
                            return;
                        }
                    }
                },
            ],
            'status'            => 'required|in:active,draft,inactive',
        ], [
            'image_url.max' => 'The image URL is too long (max 2000 characters). Use a shorter direct image URL.',
        ]);

        $featuredImagePath = $product->featured_image;
        if ($request->hasFile('featured_image')) {
            $featuredImagePath = '/storage/' . $request->file('featured_image')->store('products', 'public');
        } elseif ($request->filled('image_url')) {
            $featuredImagePath = $request->image_url;
        }

        $product->update([
            'category_id'       => $request->category_id,
            'name'              => $request->name,
            'sku'               => $request->sku ?? $product->sku,
            'price'             => $request->price,
            'compare_price'     => $request->compare_price,
            'stock'             => $request->stock,
            'short_description' => $request->short_description,
            'description'       => $request->description,
            'featured_image'    => $featuredImagePath,
            'is_featured'       => $request->boolean('is_featured'),
            'status'            => $request->status,
        ]);

        return redirect()->route('vendor.products.index')
            ->with('success', 'Product "' . $product->name . '" updated successfully!');
    }

    public function destroy($id)
    {
        $vendor = Auth::user()->vendorProfile;
        $product = $vendor->products()->findOrFail($id);
        $name = $product->name;
        $product->delete();

        return redirect()->route('vendor.products.index')
            ->with('success', 'Product "' . $name . '" deleted successfully.');
    }

    /**
     * Generate a unique slug that is guaranteed not to exist in the products table.
     * Uses microsecond timestamp + random suffix to avoid collisions.
     */
    private function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base . '-' . substr(str_replace('.', '', microtime(true)), -6) . rand(10, 99);

        // Fallback loop — virtually never needed but ensures uniqueness
        while (Product::where('slug', $slug)->exists()) {
            $slug = $base . '-' . Str::random(8);
        }

        return $slug;
    }

    /**
     * Generate a unique SKU that does not exist in the products table.
     */
    private function generateUniqueSku(): string
    {
        do {
            $sku = 'SKU-' . strtoupper(Str::random(8));
        } while (Product::where('sku', $sku)->exists());

        return $sku;
    }
}

