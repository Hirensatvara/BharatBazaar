<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\VendorProfile;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCategories = Category::active()
            ->featured()
            ->withCount('products')
            ->take(6)
            ->get();

        $featuredProducts = Product::active()
            ->featured()
            ->with(['vendor', 'category'])
            ->latest()
            ->take(8)
            ->get();

        $latestProducts = Product::active()
            ->with(['vendor', 'category'])
            ->latest()
            ->take(8)
            ->get();

        $featuredVendors = VendorProfile::where('status', 'approved')
            ->withCount('products')
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact(
            'featuredCategories',
            'featuredProducts',
            'latestProducts',
            'featuredVendors'
        ));
    }
}
