<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="referrer" content="no-referrer">
    <title>@yield('title', 'Admin Panel') - BharatBazaar Platform Management</title>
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
                        admin: {
                            50: '#f5f3ff',
                            100: '#ede9fe',
                            500: '#8b5cf6',
                            600: '#7c3aed',
                            700: '#6d28d9',
                            800: '#5b21b6',
                            900: '#4c1d95',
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
    <div class="flex min-h-screen min-h-dvh lg:h-dvh lg:overflow-hidden" x-data="{ sidebarOpen: false }">
        <!-- Sidebar Backdrop for mobile -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak class="fixed inset-0 z-30 bg-black/50 lg:hidden"></div>

        <!-- Admin Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 w-64 max-w-[85dvw] bg-gray-900 text-gray-300 transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 flex flex-col justify-between overflow-y-auto shrink-0">
            <div>
                <!-- Brand -->
                <div class="h-16 flex items-center px-6 bg-gray-950 border-b border-gray-800 justify-between sticky top-0 z-10 shrink-0">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 text-white font-bold text-lg whitespace-nowrap">
                        <img src="{{ asset('images/BharatBazzar_Logo.png') }}"
                             alt="BharatBazaar"
                             width="32" height="32"
                             class="w-8 h-8 rounded-lg object-contain bg-white p-0.5 shrink-0"
                             onerror="this.style.display='none';">
                        <span>Admin<span class="text-indigo-400">Control</span></span>
                    </a>
                    <button type="button" @click="sidebarOpen = false" aria-label="Close sidebar" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="p-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Platform Management</span>
                </div>

                <!-- Navigation Links -->
                <nav class="px-3 space-y-1 text-sm font-medium">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition">
                        <i class="fa-solid fa-chart-line w-5 text-center"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.vendors.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.vendors.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition">
                        <i class="fa-solid fa-users-gear w-5 text-center"></i>
                        <span>Vendors & Stores</span>
                    </a>

                    <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition">
                        <i class="fa-solid fa-layer-group w-5 text-center"></i>
                        <span>Categories</span>
                    </a>

                    <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition">
                        <i class="fa-solid fa-box-open w-5 text-center"></i>
                        <span>Products Moderation</span>
                    </a>

                    <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition">
                        <i class="fa-solid fa-boxes-packing w-5 text-center"></i>
                        <span>Platform Orders</span>
                    </a>

                    <a href="{{ route('admin.payouts.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.payouts.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition">
                        <i class="fa-solid fa-indian-rupee-sign w-5 text-center"></i>
                        <span>Payout Requests</span>
                    </a>

                    <a href="{{ route('admin.payments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.payments.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition">
                        <i class="fa-solid fa-credit-card w-5 text-center"></i>
                        <span>Payment Gateway</span>
                    </a>
                </nav>
            </div>

            <!-- Bottom Actions -->
            <div class="p-3 border-t border-gray-800 space-y-1 text-sm">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition">
                    <i class="fa-solid fa-store w-5 text-center"></i>
                    <span>Visit Storefront</span>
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
                    <h1 class="text-base sm:text-lg font-bold text-gray-900 truncate">@yield('header_title', 'Platform Overview')</h1>
                </div>

                <div class="flex items-center gap-2 sm:gap-4 shrink-0">
                    <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200 whitespace-nowrap">
                        <span class="w-2 h-2 mr-1.5 rounded-full bg-indigo-600"></span> Super Admin
                    </span>

                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold text-sm shadow">
                            A
                        </div>
                        <div class="hidden md:block text-left">
                            <p class="text-xs font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-gray-500">{{ Auth::user()->email }}</p>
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

                @if(isset($errors) && $errors->any())
                    <div class="p-4 mb-4 text-sm text-red-800 rounded-xl bg-red-50 border border-red-200">
                        <div class="flex items-center mb-1 font-bold">
                            <i class="fa-solid fa-triangle-exclamation text-red-600 mr-2 text-lg"></i>
                            <span>Please resolve the following issues:</span>
                        </div>
                        <ul class="list-disc list-inside text-xs space-y-1 ml-6 text-red-700">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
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
