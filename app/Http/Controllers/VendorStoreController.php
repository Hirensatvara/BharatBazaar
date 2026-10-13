<?php

namespace App\Http\Controllers;

use App\Models\VendorProfile;
use App\Models\Category;
use Illuminate\Http\Request;

class VendorStoreController extends Controller
{
    public function show(Request $request, $slug)
    {
        $vendor = VendorProfile::where('slug', $slug)
            ->where('status', 'approved')
            ->with(['user'])
            ->firstOrFail();

        $query = $vendor->products()->where('status', 'active')->with('category');

        if ($request->filled('q')) {
            $query->where('name', 'like', "%{$request->q}%");
        }

        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        $sort = $request->input('sort', 'newest');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $vendorCategories = Category::whereIn('id', $vendor->products()->pluck('category_id')->unique())->get();

        return view('vendor.store', compact('vendor', 'products', 'vendorCategories'));
    }
}
