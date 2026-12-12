<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="referrer" content="no-referrer">
    <title>@yield('title', 'Vendor Center') - BharatBazaar Seller Portal</title>
    <!-- Favicon / Brand Logo for Browser Tab -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v={{ time() }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v={{ time() }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v={{ time() }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v={{ time() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        vendor: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>[x-cloak] { display: none !important; }</style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-800 overflow-x-hidden">
    @php
        $vendor = Auth::user()->vendorProfile;
    @endphp

    <div class="flex min-h-screen min-h-dvh lg:h-dvh lg:overflow-hidden" x-data="{ sidebarOpen: false }">
        <!-- Sidebar Backdrop for mobile -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak class="fixed inset-0 z-30 bg-black/50 lg:hidden"></div>

        <!-- Vendor Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 w-64 max-w-[85dvw] bg-slate-900 text-slate-300 transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 flex flex-col justify-between overflow-y-auto shrink-0">
            <div>
                <!-- Brand / Store Info -->
                <div class="h-16 flex items-center px-6 bg-slate-950 border-b border-slate-800 justify-between sticky top-0 z-10 shrink-0">
                    <a href="{{ route('vendor.dashboard') }}" class="flex items-center gap-2 text-white font-bold text-lg whitespace-nowrap">
                        <img src="{{ asset('images/BharatBazzar_Logo.png') }}"
                             alt="BharatBazaar"
                             width="32" height="32"
                             class="w-8 h-8 rounded-lg object-contain bg-white p-0.5 shrink-0"
                             onerror="this.style.display='none';">
                        <span>Seller<span class="text-emerald-400">Portal</span></span>
                    </a>
                    <button type="button" @click="sidebarOpen = false" aria-label="Close sidebar" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <!-- Active Vendor Store Card -->
                @if($vendor)
                    <div class="p-4 mx-3 my-4 bg-slate-800/80 rounded-xl border border-slate-700/60">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-emerald-700 text-white flex items-center justify-center font-bold text-sm shrink-0">
                                {{ strtoupper(substr($vendor->store_name, 0, 1)) }}
                            </div>
                            <div class="truncate">
                                <h4 class="text-sm font-semibold text-white truncate">{{ $vendor->store_name }}</h4>
                                <span class="text-[11px] text-emerald-400 font-mono">Commission: {{ (int)$vendor->commission_rate }}%</span>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-t border-slate-700/60 flex justify-between items-center text-xs">
                            <span class="text-slate-400">Balance:</span>
                            <span class="text-white font-bold font-mono text-sm">₹{{ number_format($vendor->balance, 2) }}</span>
                        </div>
                    </div>
                @endif

                <!-- Navigation Links -->
                <nav class="px-3 space-y-1 text-sm font-medium">
                    <a href="{{ route('vendor.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('vendor.dashboard') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                        <i class="fa-solid fa-gauge-high w-5 text-center"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('vendor.products.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('vendor.products.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                        <i class="fa-solid fa-box-archive w-5 text-center"></i>
                        <span>My Products</span>
                    </a>

                    <a href="{{ route('vendor.orders.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('vendor.orders.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                        <i class="fa-solid fa-dolly w-5 text-center"></i>
                        <span>Incoming Orders</span>
                    </a>

                    <a href="{{ route('vendor.payouts.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('vendor.payouts.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                        <i class="fa-solid fa-money-bill-transfer w-5 text-center"></i>
                        <span>Payouts & Earnings</span>
                    </a>

                    <a href="{{ route('vendor.profile.edit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('vendor.profile.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                        <i class="fa-solid fa-shop w-5 text-center"></i>
                        <span>Shop Settings</span>
                    </a>
                </nav>
            </div>

            <!-- Bottom Actions -->
            <div class="p-3 border-t border-slate-800 space-y-1 text-sm">
                @if($vendor)
                    <a href="{{ route('vendor.store', $vendor->slug) }}" target="_blank" class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition">
                        <i class="fa-solid fa-arrow-up-right-from-square w-5 text-center"></i>
                        <span>View Public Store</span>
                    </a>
                @endif

                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition">
                    <i class="fa-solid fa-bag-shopping w-5 text-center"></i>
                    <span>Marketplace Home</span>
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-red-400 hover:text-red-300 hover:bg-red-900/20 transition">
                        <i class="fa-solid fa-right-from-bracket w-5 text-center"></i>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 overflow-x-hidden lg:overflow-y-auto">
            <!-- Top Navbar -->
            <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between gap-3 px-4 sm:px-6 z-20 sticky top-0 shadow-sm shrink-0">
                <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true" aria-label="Open sidebar" class="lg:hidden inline-flex items-center justify-center w-10 h-10 -ml-2 rounded-xl text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:outline-none shrink-0">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-gray-900 truncate">@yield('header_title', 'Vendor Dashboard')</h1>
                </div>

                <div class="flex items-center gap-2 sm:gap-4 shrink-0">
                    @if($vendor)
                        <div class="hidden sm:flex items-center gap-2 bg-emerald-50 text-emerald-800 px-3 py-1.5 rounded-full border border-emerald-200 text-xs font-semibold">
                            <i class="fa-solid fa-wallet text-emerald-600"></i>
                            <span>Available Balance: <strong class="font-mono text-sm">₹{{ number_format($vendor->balance, 2) }}</strong></span>
                        </div>
                    @endif

                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="hidden md:block text-left">
                            <p class="text-xs font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-gray-500">Store Owner</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Alerts Banner -->
            <div class="p-4 sm:p-6 pb-0">
                @if(session('success'))
                    <div class="p-4 mb-4 text-sm text-emerald-800 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between">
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
                    <div class="p-4 mb-4 text-sm text-red-800 rounded-xl bg-red-50 border border-red-200 flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fa-solid fa-circle-exclamation text-red-600 mr-2 text-lg"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-800">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif
            </div>

            <!-- Page Body -->
            <main class="p-4 sm:p-6 flex-1">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
