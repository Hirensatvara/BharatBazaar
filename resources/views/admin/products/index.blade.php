@extends('layouts.admin')

@section('title', 'Product Catalog Moderation')
@section('header_title', 'All Products')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Platform Product Oversight</h2>
            <p class="text-xs text-gray-500">Monitor all vendor listings, moderate content, and feature top products</p>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="bg-white p-4 rounded-2xl border border-gray-200 flex flex-col sm:flex-row justify-between gap-4">
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex-1 max-w-md relative">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by product name or SKU..." class="w-full text-xs rounded-xl border border-gray-300 pl-10 pr-4 py-2 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-2.5 text-gray-400 text-xs"></i>
        </form>

        <div class="flex items-center gap-2 text-xs">
            <a href="{{ route('admin.products.index') }}" class="px-3 py-1.5 rounded-lg font-bold {{ !request('status') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                All Products
            </a>
            <a href="{{ route('admin.products.index', ['status' => 'active']) }}" class="px-3 py-1.5 rounded-lg font-bold {{ request('status') === 'active' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Active
            </a>
            <a href="{{ route('admin.products.index', ['status' => 'inactive']) }}" class="px-3 py-1.5 rounded-lg font-bold {{ request('status') === 'inactive' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Inactive
            </a>
        </div>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 font-bold uppercase tracking-wider border-b border-gray-200">
                    <tr>
                        <th class="py-3.5 px-4">Product</th>
                        <th class="py-3.5 px-4">Vendor Store</th>
                        <th class="py-3.5 px-4">Category</th>
                        <th class="py-3.5 px-4">Price</th>
                        <th class="py-3.5 px-4">Stock</th>
                        <th class="py-3.5 px-4">Featured</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Moderation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($products as $p)
                        <tr class="hover:bg-gray-50/80 transition">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $p->featured_image }}" referrerpolicy="no-referrer" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80';" class="w-10 h-10 rounded-lg object-cover border border-gray-100 shrink-0">
                                    <div>
                                        <h4 class="font-bold text-gray-900 hover:text-indigo-600">
                                            <a href="{{ route('products.show', $p->slug) }}" target="_blank">
                                                {{ $p->name }}
                                            </a>
                                        </h4>
                                        <span class="text-[10px] text-gray-400 font-mono">SKU: {{ $p->sku ?? '—' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($p->vendor)
                                    <a href="{{ route('admin.vendors.show', $p->vendor->id) }}" class="font-bold text-emerald-700 hover:underline">
                                        {{ $p->vendor->store_name }}
                                    </a>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-gray-600">{{ $p->category->name ?? 'Unassigned' }}</td>
                            <td class="py-3.5 px-4 font-mono font-bold text-gray-900">₹{{ number_format($p->price, 2) }}</td>
                            <td class="py-3.5 px-4">{{ $p->stock }} in stock</td>
                            <td class="py-3.5 px-4">
                                <form action="{{ route('admin.products.featured', $p->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="p-1 text-sm {{ $p->is_featured ? 'text-amber-500 hover:text-amber-600' : 'text-gray-300 hover:text-gray-400' }}" title="Toggle featured status">
                                        <i class="fa-solid fa-star"></i>
                                    </button>
                                </form>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $p->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $p->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <form action="{{ route('admin.products.status', $p->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 text-[10px] font-bold rounded-lg {{ $p->status === 'active' ? 'bg-amber-50 text-amber-700 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                            {{ $p->status === 'active' ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('WARNING: Permanently delete &quot;{{ $p->name }}&quot;?\n\nThis will immediately remove it from both the marketplace and vendor catalog.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 text-gray-400 hover:text-red-600" title="Delete">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
