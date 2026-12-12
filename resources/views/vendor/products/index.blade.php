@extends('layouts.vendor')

@section('title', 'My Products')
@section('header_title', 'Product Inventory')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Products Catalog</h2>
            <p class="text-xs text-gray-500">Manage your product offerings, inventory, and pricing</p>
        </div>
        <a href="{{ route('vendor.products.create') }}" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow transition flex items-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span>Add New Product</span>
        </a>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-gray-200 flex flex-col sm:flex-row justify-between gap-4">
        <form action="{{ route('vendor.products.index') }}" method="GET" class="flex-1 max-w-md relative">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by product name..." class="w-full text-xs rounded-xl border border-gray-300 pl-10 pr-4 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-2.5 text-gray-400 text-xs"></i>
        </form>

        <div class="flex items-center gap-2 text-xs">
            <a href="{{ route('vendor.products.index') }}" class="px-3 py-1.5 rounded-lg font-bold {{ !request('status') ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                All
            </a>
            <a href="{{ route('vendor.products.index', ['status' => 'active']) }}" class="px-3 py-1.5 rounded-lg font-bold {{ request('status') === 'active' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Active
            </a>
            <a href="{{ route('vendor.products.index', ['status' => 'draft']) }}" class="px-3 py-1.5 rounded-lg font-bold {{ request('status') === 'draft' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Draft
            </a>
        </div>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
        @if($products->isEmpty())
            <div class="p-12 text-center text-gray-500 text-xs">
                <i class="fa-solid fa-box-open text-gray-300 text-3xl mb-2 block"></i>
                No products found in your inventory.
                <div class="mt-4">
                    <a href="{{ route('vendor.products.create') }}" class="px-4 py-2 bg-emerald-600 text-white font-bold rounded-xl text-xs">
                        Add Your First Product
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 text-gray-500 font-bold uppercase tracking-wider border-b border-gray-200">
                        <tr>
                            <th class="py-3.5 px-4">Product</th>
                            <th class="py-3.5 px-4">SKU</th>
                            <th class="py-3.5 px-4">Category</th>
                            <th class="py-3.5 px-4">Price</th>
                            <th class="py-3.5 px-4">Stock</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($products as $p)
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $p->featured_image }}" referrerpolicy="no-referrer" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80';" class="w-12 h-12 rounded-xl object-cover border border-gray-100 shrink-0">
                                        <div>
                                            <h4 class="font-bold text-gray-900 hover:text-emerald-600">
                                                <a href="{{ route('products.show', $p->slug) }}" target="_blank">
                                                    {{ $p->name }}
                                                </a>
                                            </h4>
                                            @if($p->is_featured)
                                                <span class="text-[10px] font-bold text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded">Featured</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-gray-500">{{ $p->sku ?? '—' }}</td>
                                <td class="py-3.5 px-4 text-gray-600">{{ $p->category->name ?? 'Unassigned' }}</td>
                                <td class="py-3.5 px-4 font-mono font-bold text-gray-900">₹{{ number_format($p->price, 2) }}</td>
                                <td class="py-3.5 px-4">
                                    @if($p->stock > 10)
                                        <span class="text-emerald-700 font-bold">{{ $p->stock }} in stock</span>
                                    @elseif($p->stock > 0)
                                        <span class="text-amber-700 font-bold">{{ $p->stock }} low stock</span>
                                    @else
                                        <span class="text-red-600 font-bold">Sold Out</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $p->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('vendor.products.edit', $p->id) }}" class="p-1.5 text-gray-500 hover:text-emerald-600" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('vendor.products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600" title="Delete">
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
        @endif
    </div>
</div>
@endsection
