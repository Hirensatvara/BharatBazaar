<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="referrer" content="no-referrer">
    <title>@yield('title', 'BharatBazaar') - India's Multi-Vendor Marketplace</title>
    <!-- Favicon / Brand Logo for Browser Tab -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v={{ time() }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v={{ time() }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v={{ time() }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v={{ time() }}">
    <!-- Tailwind CSS CDN for instant rendering -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#fff7ed',
                            100: '#ffedd5',
                            500: '#f97316',
                            600: '#ea580c',
                            700: '#c2410c',
                            800: '#9a3412',
                            900: '#7c2d12',
                        }
                 }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        [x-cloak] { display: none !important; }
    </style>
    <!-- Alpine.js for lightweight interactions -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <!-- Top Announcement Bar -->
    <div class="bg-gray-950 text-gray-300 text-xs py-2 px-4 border-b border-gray-800">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center space-x-4">
                <span><i class="fa-solid fa-truck-fast mr-1 text-amber-400"></i></span>
                <span class="hidden md:inline text-gray-600">|</span>
                <span class="hidden md:inline"><i class="fa-solid fa-shield-halved mr-1 text-emerald-400"></i></span>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('register') }}?type=vendor" class="text-amber-400 hover:text-amber-300 font-medium">
                    <i class="fa-solid fa-store mr-1"></i> Sell on BharatBazaar
                </a>
                <span class="text-gray-600">|</span>
                @auth
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold"><i class="fa-solid fa-gauge mr-1"></i> Admin Panel</a>
                    @elseif(Auth::user()->isVendor())
                        <a href="{{ route('vendor.dashboard') }}" class="text-emerald-400 hover:text-emerald-300 font-semibold"><i class="fa-solid fa-store mr-1"></i> Vendor Portal</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-40 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <!-- Logo -->
                <div class="flex items-center shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 text-2xl font-black tracking-tight text-gray-900">
                        <img src="{{ asset('build/assets/images/BharatBazzar_Logo.png') }}"
                             alt="BharatBazaar Logo"
                             class="h-10 w-10 object-contain rounded-xl bg-white p-1 shadow-sm border border-gray-200"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <!-- Fallback icon if image fails -->
                        <span style="display:none" class="bg-gradient-to-r from-orange-500 to-amber-500 text-white w-10 h-10 rounded-xl items-center justify-center shadow-md font-black text-lg">B</span>
                        <span>Bharat<span class="text-orange-600">Bazaar</span></span>
                    </a>
                </div>

                <!-- Global Search Form -->
                <div class="flex-1 max-w-2xl hidden md:block">
                    <form action="{{ route('products.index') }}" method="GET" class="relative">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products, brands, and verified vendors..." class="w-full pl-11 pr-24 py-2.5 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-transparent text-sm shadow-inner transition">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <button type="submit" class="absolute right-1.5 top-1.5 bottom-1.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-full text-xs font-semibold tracking-wide transition">
                            Search
                        </button>
                    </form>
                </div>

                <!-- Right Nav Actions -->
                <div class="flex items-center space-x-3 sm:space-x-4">
                    <!-- Explore Catalog -->
                    <a href="{{ route('products.index') }}" class="hidden sm:inline-flex items-center text-sm font-medium text-gray-700 hover:text-indigo-600 transition">
                        Explore
                    </a>

                    <!-- Cart Indicator -->
                    @php
                        $cartItems = session()->get('cart', []);
                        $cartCount = array_sum(array_column($cartItems, 'quantity'));
                    @endphp
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-700 hover:text-indigo-600 transition">
                        <i class="fa-solid fa-cart-shopping text-xl"></i>
                        @if($cartCount > 0)
                            <span class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-white bg-indigo-600 rounded-full shadow-sm">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    <!-- User Account / Auth Dropdown -->
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 text-sm font-medium text-gray-700 hover:text-indigo-600 focus:outline-none">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="hidden md:inline">{{ Str::limit(Auth::user()->name, 14) }}</span>
                                <i class="fa-solid fa-chevron-down text-xs text-gray-400"></i>
                            </button>

                            <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl py-2 border border-gray-100 z-50 text-sm">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                                    <span class="mt-1 inline-block px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider rounded-full bg-indigo-50 text-indigo-700">
                                        {{ Auth::user()->role }}
                                    </span>
                                </div>

                                @if(Auth::user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-50"><i class="fa-solid fa-gauge mr-2 text-indigo-500"></i> Admin Panel</a>
                                @elseif(Auth::user()->isVendor())
                                    <a href="{{ route('vendor.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-50"><i class="fa-solid fa-store mr-2 text-emerald-500"></i> Vendor Dashboard</a>
                                    <a href="{{ route('vendor.products.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-50"><i class="fa-solid fa-box mr-2 text-gray-400"></i> My Products</a>
                                    <a href="{{ route('vendor.orders.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-50"><i class="fa-solid fa-truck-ramp-box mr-2 text-gray-400"></i> Vendor Orders</a>
                                @endif

                                <a href="{{ route('customer.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-50"><i class="fa-solid fa-receipt mr-2 text-gray-400"></i> My Orders</a>

                                <div class="border-t border-gray-100 my-1"></div>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 flex items-center">
                                        <i class="fa-solid fa-right-from-bracket mr-2"></i> Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-lg transition">
                                Log In
                            </a>
                            <a href="{{ route('register') }}" class="text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 px-4 py-2 rounded-full shadow-sm transition">
                                Sign Up
                            </a>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Mobile Search Bar -->
            <div class="md:hidden pb-3">
                <form action="{{ route('products.index') }}" method="GET" class="relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products..." class="w-full pl-10 pr-20 py-2 rounded-full border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </div>
                    <button type="submit" class="absolute right-1 top-1 bottom-1 px-3 bg-indigo-600 text-white rounded-full text-xs font-semibold">
                        Go
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Global Toast / Flash Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
        @if(session('success'))
            <div class="p-4 mb-4 text-sm text-emerald-800 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between" role="alert">
                <div class="flex items-center">
                    <i class="fa-solid fa-circle-check text-emerald-600 mr-2 text-lg"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 mb-4 text-sm text-red-800 rounded-xl bg-red-50 border border-red-200 flex items-center justify-between" role="alert">
                <div class="flex items-center">
                    <i class="fa-solid fa-circle-exclamation text-red-600 mr-2 text-lg"></i>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-800">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="p-4 mb-4 text-sm text-red-800 rounded-xl bg-red-50 border border-red-200" role="alert">
                <div class="flex items-center font-semibold mb-1">
                    <i class="fa-solid fa-triangle-exclamation text-red-600 mr-2"></i>
                    Please resolve the following errors:
                </div>
                <ul class="list-disc list-inside text-xs space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Marketplace Footer -->
    <footer class="bg-gray-900 text-gray-400 mt-16 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Brand Info -->
                <div class="space-y-4">
                    <div class="flex items-center gap-2 text-xl font-black tracking-tight text-white">
                        <img src="{{ asset('build/assets/images/BharatBazzar_Logo.png') }}"
                             alt="BharatBazaar Logo"
                             class="w-8 h-8 rounded-lg object-contain bg-white p-0.5">
                        <span>Bharat<span class="text-orange-400">Bazaar</span></span>
                    </div>
                    <p class="text-sm leading-relaxed text-gray-400">
                        India's premier multi-vendor commerce platform connecting heritage artisans, organic farms, and innovative tech brands directly with shoppers nationwide.
                    </p>
                    <div class="flex space-x-4 text-gray-400">
                        <a href="#" class="hover:text-white transition"><i class="fa-brands fa-twitter text-lg"></i></a>
                        <a href="#" class="hover:text-white transition"><i class="fa-brands fa-facebook text-lg"></i></a>
                        <a href="#" class="hover:text-white transition"><i class="fa-brands fa-instagram text-lg"></i></a>
                        <a href="#" class="hover:text-white transition"><i class="fa-brands fa-github text-lg"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-white mb-4">Shop & Discover</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('products.index') }}" class="hover:text-white transition">All Products</a></li>
                        <li><a href="{{ route('products.index') }}?sort=newest" class="hover:text-white transition">New Arrivals</a></li>
                        <li><a href="{{ route('cart.index') }}" class="hover:text-white transition">View Cart</a></li>
                    </ul>
                </div>

                <!-- Sell With Us -->
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-white mb-4">Sell on BharatBazaar</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('register') }}?type=vendor" class="text-amber-400 hover:text-amber-300 font-medium">Vendor Registration</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Vendor Portal Login</a></li>
                        <li><a href="#" class="hover:text-white transition">Commission & Policies</a></li>
                    </ul>
                </div>

                <!-- Trust & Security -->
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-white mb-4">100% Safe Payments</h3>
                    <p class="text-sm text-gray-400 mb-3">256-bit encrypted transactions, buyer purchase protection, and verified Indian vendor quality checks.</p>
                    <div class="flex items-center space-x-3 text-2xl text-gray-400">
                        <i class="fa-brands fa-google-pay hover:text-white" title="UPI Google Pay"></i>
                        <i class="fa-brands fa-cc-visa hover:text-white" title="Visa"></i>
                        <i class="fa-brands fa-cc-mastercard hover:text-white" title="MasterCard"></i>
                        <i class="fa-solid fa-qrcode hover:text-white" title="BHIM UPI"></i>
                        <i class="fa-solid fa-truck hover:text-white" title="Cash on Delivery"></i>
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-gray-800 flex flex-col sm:flex-row justify-between items-center text-xs text-gray-500">
                <p>&copy; {{ date('Y') }} BharatBazaar Platform. Proudly built with PHP Laravel & MySQL.</p>
                <div class="flex space-x-6 mt-4 sm:mt-0">
                    <a href="#" class="hover:text-gray-400">Privacy Policy</a>
                    <a href="#" class="hover:text-gray-400">Terms of Service</a>
                    <a href="#" class="hover:text-gray-400">Vendor Agreement</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
