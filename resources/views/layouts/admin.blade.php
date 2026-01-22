<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ChapChap - Hotspot Management')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        accent: '#6366f1',
                    }
                }
            }
        }
    </script>
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-white text-zinc-900">
    <div class="flex h-screen overflow-hidden">
        <!-- Desktop Sidebar -->
        <div class="hidden md:flex md:w-80 md:flex-col md:fixed md:inset-y-0 md:bg-white md:border-r md:border-slate-200">
            <!-- Logo -->
            <div class="flex items-center justify-between px-6 py-6 border-b border-slate-200">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-accent flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.251a.999.999 0 001.414 0l7.07-7.07a1 1 0 00-1.414-1.414L9.172 13.96a1 1 0 01-1.414-1.414l7.07-7.07a1 1 0 10-1.414-1.414l-7.07 7.07a1 1 0 000 1.414l7.07 7.07z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold tracking-tight">ChapChap</h1>
                        <p class="text-xs text-zinc-500">WiFi Management</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-slate-50 text-accent font-semibold' : 'text-zinc-600 hover:bg-slate-50' }} transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 16l4-4m0 0l4 4m-4-4V5" />
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.customers') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.customers*') ? 'bg-slate-50 text-accent font-semibold' : 'text-zinc-600 hover:bg-slate-50' }} transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2zm0 0h6v-2a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>Customers</span>
                </a>
                <a href="{{ route('admin.packages') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.packages*') ? 'bg-slate-50 text-accent font-semibold' : 'text-zinc-600 hover:bg-slate-50' }} transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4m0 0L4 7m16 0l-8 4m0 0l8 4m-8-4v8m0 0l-8-4m0 0v8l8 4m0-12L4 7m0 0v8l8 4" />
                    </svg>
                    <span>Packages</span>
                </a>
                <a href="{{ route('admin.transactions') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.transactions') ? 'bg-slate-50 text-accent font-semibold' : 'text-zinc-600 hover:bg-slate-50' }} transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Transactions</span>
                </a>
                <a href="{{ route('admin.hotspot') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.hotspot*') ? 'bg-slate-50 text-accent font-semibold' : 'text-zinc-600 hover:bg-slate-50' }} transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.251a.999.999 0 001.414 0l7.07-7.07a1 1 0 00-1.414-1.414L9.172 13.96a1 1 0 01-1.414-1.414l7.07-7.07a1 1 0 10-1.414-1.414l-7.07 7.07a1 1 0 000 1.414l7.07 7.07z" />
                    </svg>
                    <span>Live</span>
                </a>
                <a href="{{ route('admin.devices.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.devices*') ? 'bg-slate-50 text-accent font-semibold' : 'text-zinc-600 hover:bg-slate-50' }} transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <span>Devices</span>
                </a>
            </nav>

            <!-- Footer -->
            <div class="px-4 py-6 border-t border-slate-200">
                <form method="POST" action="{{ route('admin.logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 rounded-xl text-zinc-600 hover:bg-slate-50 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 md:ml-80 flex flex-col overflow-hidden">
            <!-- Desktop Header -->
            <div class="hidden md:block h-16 border-b border-slate-200 bg-white px-8">
                <div class="h-full flex items-center justify-between">
                    <h1 class="text-xl font-semibold tracking-tight">@yield('page_title', 'Dashboard')</h1>
                    <div class="flex items-center gap-4">
                        <span class="text-sm text-zinc-600">{{ auth('admin')->user()?->name ?? auth('web')->user()?->name ?? 'Admin' }}</span>
                    </div>
                </div>
            </div>

            <!-- Mobile Header -->
            <div class="md:hidden flex items-center justify-between h-14 border-b border-slate-200 bg-white px-4 sticky top-0 z-40">
                <h1 class="text-lg font-semibold tracking-tight">@yield('page_title', 'ChapChap')</h1>
                <button class="p-2 hover:bg-slate-50 rounded-lg" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <!-- Mobile Slide Menu -->
            <div id="mobile-menu" class="hidden absolute inset-0 z-30 md:hidden bg-white pt-16">
                <nav class="px-4 py-4 space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-slate-50 text-accent font-semibold' : 'text-zinc-600' }}">Dashboard</a>
                    <a href="{{ route('admin.customers') }}" class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.customers*') ? 'bg-slate-50 text-accent font-semibold' : 'text-zinc-600' }}">Customers</a>
                    <a href="{{ route('admin.packages') }}" class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.packages*') ? 'bg-slate-50 text-accent font-semibold' : 'text-zinc-600' }}">Packages</a>
                    <a href="{{ route('admin.transactions') }}" class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.transactions') ? 'bg-slate-50 text-accent font-semibold' : 'text-zinc-600' }}">Transactions</a>
                    <a href="{{ route('admin.hotspot') }}" class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.hotspot*') ? 'bg-slate-50 text-accent font-semibold' : 'text-zinc-600' }}">Live</a>
                    <a href="{{ route('admin.devices.index') }}" class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.devices*') ? 'bg-slate-50 text-accent font-semibold' : 'text-zinc-600' }}">Devices</a>
                    <hr class="my-4">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-3 rounded-lg text-zinc-600">Logout</button>
                    </form>
                </nav>
            </div>

            <!-- Content Area -->
            <main class="flex-1 overflow-auto bg-white">
                <div class="md:p-8 p-4">
                    @yield('content')
                </div>
            </main>

            <!-- Mobile Bottom Navigation -->
            <div class="md:hidden fixed bottom-0 left-0 right-0 border-t border-slate-200 bg-white px-4 py-2 flex justify-around">
                <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center gap-1 py-2 px-4 {{ request()->routeIs('admin.dashboard') ? 'text-accent' : 'text-zinc-600' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 16l4-4m0 0l4 4m-4-4V5" />
                    </svg>
                    <span class="text-xs font-semibold">Home</span>
                </a>
                <a href="{{ route('admin.customers') }}" class="flex flex-col items-center gap-1 py-2 px-4 {{ request()->routeIs('admin.customers*') ? 'text-accent' : 'text-zinc-600' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2zm0 0h6v-2a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span class="text-xs font-semibold">Users</span>
                </a>
                <a href="{{ route('admin.packages') }}" class="flex flex-col items-center gap-1 py-2 px-4 {{ request()->routeIs('admin.packages*') ? 'text-accent' : 'text-zinc-600' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4m0 0L4 7m16 0l-8 4m0 0l8 4m-8-4v8m0 0l-8-4m0 0v8l8 4m0-12L4 7m0 0v8l8 4" />
                    </svg>
                    <span class="text-xs font-semibold">Packages</span>
                </a>
                <a href="{{ route('admin.transactions') }}" class="flex flex-col items-center gap-1 py-2 px-4 {{ request()->routeIs('admin.transactions') ? 'text-accent' : 'text-zinc-600' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-xs font-semibold">Money</span>
                </a>
            </div>

            <!-- Spacer for Mobile Bottom Nav -->
            <div class="md:hidden h-16"></div>
        </div>
    </div>

    @yield('scripts')
</body>
</html>
