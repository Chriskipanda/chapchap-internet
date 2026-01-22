<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gray-100 font-sans">

    <div x-data="{ sidebarOpen: true }">
        <!-- Sidebar -->
        <div class="fixed inset-y-0 left-0 w-64 bg-gray-800 text-white p-6 space-y-6 transform transition-transform duration-300 ease-in-out z-30"
             :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}">
            <a href="#" class="text-2xl font-bold text-white">ChapChap Admin</a>
            <nav class="space-y-2 pt-6">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-md bg-gray-900 text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.transactions') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                    <span>Transactions</span>
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col transition-all duration-300 ease-in-out" :class="{'md:ml-64': sidebarOpen}">
            <header class="bg-white shadow-sm p-4 flex justify-between items-center">
                <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none">
                   <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                </button>
                <div class="flex items-center space-x-4">
                    <span class="font-semibold text-gray-700">{{ Auth::user()->name }}</span>
                     <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="text-gray-500 hover:text-red-600">
                           <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </a>
                    </form>
                </div>
            </header>

            <main class="p-6 lg:p-8">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-lg flex items-center justify-between">
                        <div>
                            <div class="text-sm font-medium text-gray-500">Total Revenue</div>
                            <div class="text-3xl font-bold text-gray-800">{{ number_format($totalRevenue, 0) }} <span class="text-lg font-normal">TZS</span></div>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full"><svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01"></path></svg></div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-lg flex items-center justify-between">
                        <div>
                            <div class="text-sm font-medium text-gray-500">Transactions</div>
                            <div class="text-3xl font-bold text-gray-800">{{ $totalTransactions }}</div>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full"><svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg></div>
                    </div>
                     <div class="bg-white p-6 rounded-xl shadow-lg flex items-center justify-between">
                        <div>
                            <div class="text-sm font-medium text-gray-500">Revenue Today</div>
                            <div class="text-3xl font-bold text-gray-800">{{ number_format($todayRevenue, 0) }} <span class="text-lg font-normal">TZS</span></div>
                        </div>
                        <div class="bg-yellow-100 p-3 rounded-full"><svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
                    </div>
                     <div class="bg-white p-6 rounded-xl shadow-lg flex items-center justify-between">
                        <div>
                            <div class="text-sm font-medium text-gray-500">Active Sessions</div>
                            <div class="text-3xl font-bold text-gray-800">{{ $activeSessions }}</div>
                        </div>
                        <div class="bg-indigo-100 p-3 rounded-full"><svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg></div>
                    </div>
                </div>

                <!-- Charts and Tables -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-lg">
                        <h2 class="text-xl font-semibold mb-4 text-gray-700">Weekly Revenue</h2>
                        <canvas id="revenueChart"></canvas>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-lg">
                        <h2 class="text-xl font-semibold mb-4 text-gray-700">Recent Transactions</h2>
                        <ul class="space-y-4">
                           @forelse ($recentTransactions as $transaction)
                                <li class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="p-2 rounded-full {{ $transaction->status == 'paid' ? 'bg-green-100' : 'bg-yellow-100' }}">
                                            <svg class="w-5 h-5 {{ $transaction->status == 'paid' ? 'text-green-500' : 'text-yellow-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        </div>
                                        <div>
                                            <div class="font-semibold">{{ $transaction->phone }}</div>
                                            <div class="text-sm text-gray-500">{{ $transaction->created_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                    <div class="font-bold text-gray-800">+{{ number_format($transaction->amount, 0) }}</div>
                                </li>
                            @empty
                                <li class="text-center text-gray-500 py-4">No recent transactions.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </main>
        </div>
    </div>

<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    const revenueChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartData['labels'] ?? []),
            datasets: [{
                label: 'Revenue (TZS)',
                data: @json($chartData['data'] ?? []),
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 3,
                tension: 0.4,
                pointBackgroundColor: 'rgba(59, 130, 246, 1)'
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: function(value) { return value + ' TZS'; } }
                }
            },
            plugins: { legend: { display: false } }
        }
    });
</script>
</body>
</html>
