<!DOCTYPE html>
<html lang="en" class="overflow-x-hidden">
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
        :focus-visible { outline: 2px solid #4f46e5; outline-offset: 2px; }
    </style>
    <!-- Alpine.js for lightweight interactions -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen min-h-dvh w-full overflow-x-hidden">

    <!-- Top Announcement Bar -->
    <div class="bg-gray-950 text-gray-300 text-[11px] sm:text-xs py-2 px-3 sm:px-4 border-b border-gray-800">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-x-3 gap-y-1">
            <div class="flex items-center space-x-3 sm:space-x-4">
                <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-truck-fast text-amber-400" aria-hidden="true"></i> <span>Pan-India Shipping</span></span>
                <span class="hidden md:inline text-gray-600">|</span>
                <span class="hidden md:inline-flex items-center gap-1.5"><i class="fa-solid fa-shield-halved text-emerald-400" aria-hidden="true"></i> <span>Verified Sellers & Secure Checkout</span></span>
            </div>
            <div class="flex items-center space-x-3 sm:space-x-4">
                <a href="{{ route('register') }}?type=vendor" class="text-amber-400 hover:text-amber-300 font-medium whitespace-nowrap">
                    <i class="fa-solid fa-store mr-1" aria-hidden="true"></i> Sell on BharatBazaar
                </a>
                @auth
                    @if(Auth::user()->isAdmin())
                        <span class="text-gray-600">|</span>
                        <a href="{{ route('admin.dashboard') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold whitespace-nowrap"><i class="fa-solid fa-gauge mr-1" aria-hidden="true"></i> Admin Panel</a>
                    @elseif(Auth::user()->isVendor())
                        <span class="text-gray-600">|</span>
                        <a href="{{ route('vendor.dashboard') }}" class="text-emerald-400 hover:text-emerald-300 font-semibold whitespace-nowrap"><i class="fa-solid fa-store mr-1" aria-hidden="true"></i> Vendor Portal</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-40 shadow-sm w-full" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-14 sm:h-16 gap-2 sm:gap-4">
                <!-- Logo & Mobile Menu Toggle -->
                <div class="flex items-center gap-1.5 sm:gap-2 min-w-0">
                    <button type="button"
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            :aria-expanded="mobileMenuOpen.toString()"
                            aria-controls="mobile-nav-menu"
                            aria-label="Toggle navigation menu"
                            class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-xl text-gray-700 hover:bg-gray-100 transition shrink-0">
                        <i class="fa-solid text-base" :class="mobileMenuOpen ? 'fa-xmark' : 'fa-bars'" aria-hidden="true"></i>
                    </button>

                    <a href="{{ route('home') }}" class="flex items-center gap-1.5 sm:gap-2 text-base sm:text-2xl font-black tracking-tight text-gray-900 min-w-0">
                        <img src="{{ asset('images/BharatBazzar_Logo.png') }}"
                             alt="BharatBazaar Logo"
                             width="40" height="40"
                             class="h-8 w-8 sm:h-10 sm:w-10 object-contain rounded-xl bg-white p-0.5 sm:p-1 shadow-sm border border-gray-200 shrink-0"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <!-- Fallback icon if image fails -->
                        <span style="display:none" class="bg-gradient-to-r from-orange-500 to-amber-500 text-white w-8 h-8 sm:w-10 sm:h-10 rounded-xl items-center justify-center shadow-md font-black text-sm sm:text-lg shrink-0">B</span>
                        <span class="truncate">Bharat<span class="text-orange-600">Bazaar</span></span>
                    </a>
                </div>

                <!-- Global Search Form -->
                <div class="flex-1 max-w-2xl hidden md:block">
                    <form action="{{ route('products.index') }}" method="GET" class="relative">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products, brands, and verified vendors..." class="w-full pl-11 pr-24 py-2.5 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-transparent text-sm shadow-inner transition">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        </div>
                        <button type="submit" class="absolute right-1.5 top-1.5 bottom-1.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-full text-xs font-semibold tracking-wide transition">
                            Search
                        </button>
                    </form>
                </div>

                <!-- Right Nav Actions -->
                <nav aria-label="Primary" class="flex items-center space-x-2 sm:space-x-4 shrink-0">
                    <!-- Explore Catalog -->
                    <a href="{{ route('products.index') }}"
                       @if(request()->routeIs('products.*')) aria-current="page" @endif
                       class="hidden md:inline-flex items-center text-sm font-medium px-2.5 py-1.5 rounded-lg transition whitespace-nowrap {{ request()->routeIs('products.*') ? 'text-indigo-700 bg-indigo-50 font-semibold' : 'text-gray-700 hover:text-indigo-600' }}">
                        Explore
                    </a>

                    <!-- Cart Indicator -->
                    @php
                        $cartItems = session()->get('cart', []);
                        $cartCount = array_sum(array_column($cartItems, 'quantity'));
                    @endphp
                    <a href="{{ route('cart.index') }}"
                       @if(request()->routeIs('cart.*')) aria-current="page" @endif
                       aria-label="Shopping Cart ({{ $cartCount }} items)"
                       class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl text-gray-700 hover:text-indigo-600 hover:bg-gray-100 transition">
                        <i class="fa-solid fa-cart-shopping text-lg sm:text-xl" aria-hidden="true"></i>
                        @if($cartCount > 0)
                            <span class="absolute top-0.5 right-0.5 inline-flex items-center justify-center px-1.5 py-0.5 text-[11px] font-bold leading-none text-white bg-indigo-600 rounded-full shadow-sm">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    <!-- User Account / Auth Dropdown -->
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button type="button" @click="open = !open" :aria-expanded="open.toString()" class="flex items-center space-x-2 text-sm font-medium text-gray-700 hover:text-indigo-600 focus:outline-none py-1 px-1 rounded-xl">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm shrink-0">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="hidden lg:inline whitespace-nowrap">{{ Str::limit(Auth::user()->name, 14) }}</span>
                                <i class="fa-solid fa-chevron-down text-xs text-gray-400" aria-hidden="true"></i>
                            </button>

                            <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-2 w-56 max-w-[calc(100dvw-2rem)] bg-white rounded-xl shadow-xl py-2 border border-gray-100 z-50 text-sm">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="font-semibold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                                    <span class="mt-1 inline-block px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider rounded-full bg-indigo-50 text-indigo-700">
                                        {{ Auth::user()->role }}
                                    </span>
                                </div>

                                @if(Auth::user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 text-gray-700 hover:bg-gray-50"><i class="fa-solid fa-gauge mr-2 text-indigo-500" aria-hidden="true"></i> Admin Panel</a>
                                @elseif(Auth::user()->isVendor())
                                    <a href="{{ route('vendor.dashboard') }}" class="block px-4 py-2.5 text-gray-700 hover:bg-gray-50"><i class="fa-solid fa-store mr-2 text-emerald-500" aria-hidden="true"></i> Vendor Dashboard</a>
                                    <a href="{{ route('vendor.products.index') }}" class="block px-4 py-2.5 text-gray-700 hover:bg-gray-50"><i class="fa-solid fa-box mr-2 text-gray-400" aria-hidden="true"></i> My Products</a>
                                    <a href="{{ route('vendor.orders.index') }}" class="block px-4 py-2.5 text-gray-700 hover:bg-gray-50"><i class="fa-solid fa-truck-ramp-box mr-2 text-gray-400" aria-hidden="true"></i> Vendor Orders</a>
                                @endif

                                <a href="{{ route('customer.dashboard') }}" class="block px-4 py-2.5 text-gray-700 hover:bg-gray-50"><i class="fa-solid fa-receipt mr-2 text-gray-400" aria-hidden="true"></i> My Orders</a>

                                <div class="border-t border-gray-100 my-1"></div>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2.5 text-red-600 hover:bg-red-50 flex items-center">
                                        <i class="fa-solid fa-right-from-bracket mr-2" aria-hidden="true"></i> Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center space-x-1.5 sm:space-x-2">
                            <a href="{{ route('login') }}" class="hidden sm:inline-flex text-sm font-semibold text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-lg transition whitespace-nowrap">
                                Log In
                            </a>
                            <a href="{{ route('register') }}" class="text-xs sm:text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 px-3 sm:px-4 py-1.5 sm:py-2 rounded-full shadow-sm transition whitespace-nowrap">
                                Sign Up
                            </a>
                        </div>
                    @endauth
                </nav>
            </div>

            <!-- Mobile Search Bar -->
            <div class="md:hidden pb-3">
                <form action="{{ route('products.index') }}" method="GET" class="relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products, brands..." class="w-full pl-10 pr-20 py-2 rounded-full border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-magnifying-glass text-xs" aria-hidden="true"></i>
                    </div>
                    <button type="submit" class="absolute right-1 top-1 bottom-1 px-3.5 bg-indigo-600 text-white rounded-full text-xs font-semibold">
                        Go
                    </button>
                </form>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div id="mobile-nav-menu" x-show="mobileMenuOpen" x-cloak class="md:hidden border-t border-gray-100 py-3 space-y-1 text-sm">
                <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium {{ request()->routeIs('home') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fa-solid fa-house w-5 text-center" aria-hidden="true"></i> Home
                </a>
                <a href="{{ route('products.index') }}" @if(request()->routeIs('products.*')) aria-current="page" @endif class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium {{ request()->routeIs('products.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fa-solid fa-compass w-5 text-center" aria-hidden="true"></i> Explore Products
                </a>
                <a href="{{ route('cart.index') }}" @if(request()->routeIs('cart.*')) aria-current="page" @endif class="flex items-center justify-between px-3 py-2.5 rounded-xl font-medium {{ request()->routeIs('cart.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-cart-shopping w-5 text-center" aria-hidden="true"></i> Shopping Cart</span>
                    @if($cartCount > 0)
                        <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-indigo-600 text-white">{{ $cartCount }}</span>
                    @endif
                </a>
                @auth
                    <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-gray-700 hover:bg-gray-50">
                        <i class="fa-solid fa-receipt w-5 text-center" aria-hidden="true"></i> My Orders
                    </a>
                    @if(Auth::user()->isVendor())
                        <a href="{{ route('vendor.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-emerald-700 hover:bg-emerald-50">
                            <i class="fa-solid fa-store w-5 text-center" aria-hidden="true"></i> Vendor Dashboard
                        </a>
                    @elseif(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-indigo-700 hover:bg-indigo-50">
                            <i class="fa-solid fa-gauge w-5 text-center" aria-hidden="true"></i> Admin Panel
                        </a>
                    @endif
                @else
                    <div class="pt-2 border-t border-gray-100 grid grid-cols-2 gap-2 px-1">
                        <a href="{{ route('login') }}" class="text-center py-2.5 rounded-xl border border-gray-300 text-gray-700 font-semibold hover:bg-gray-50">
                            Log In
                        </a>
                        <a href="{{ route('register') }}" class="text-center py-2.5 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                            Sign Up
                        </a>
                    </div>
                @endauth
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
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Brand Info -->
                <div class="space-y-4">
                    <div class="flex items-center gap-2 text-xl font-black tracking-tight text-white">
                        <img src="{{ asset('images/BharatBazzar_Logo.png') }}"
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

            <div class="mt-12 pt-8 border-t border-gray-800 flex flex-col sm:flex-row justify-between items-center gap-3 text-center sm:text-left text-xs text-gray-500">
                <p>&copy; {{ date('Y') }} BharatBazaar Platform Build By Hiren Satvara</p>
                <div class="flex flex-wrap justify-center gap-x-6 gap-y-2">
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
