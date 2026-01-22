@extends('layouts.admin')

@section('title', 'Dashboard - ChapChap')
@section('page_title', 'Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-zinc-900">Dashboard</h1>
            <p class="text-zinc-500 mt-1">Welcome back, {{ auth('admin')->user()?->name ?? 'Admin' }}</p>
        </div>
        <div class="text-right">
            <p class="text-sm text-zinc-600">Last updated: <span id="current-time"></span></p>
        </div>
    </div>

    <!-- Key Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Customers Card -->
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-6 border border-blue-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-blue-900">Total Customers</h3>
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 6h-6a3 3 0 00-3 3v7h12V9a3 3 0 00-3-3zm6 9h2v2h-2v-2z" />
                </svg>
            </div>
            <p class="text-4xl font-bold text-blue-900">{{ $totalCustomers }}</p>
            <p class="text-sm text-blue-700 mt-2">Active users in system</p>
        </div>

        <!-- Active Connections Card -->
        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-6 border border-green-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-green-900">Active Connections</h3>
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <p class="text-4xl font-bold text-green-900">{{ $activeConnections }}</p>
            <p class="text-sm text-green-700 mt-2">Currently online</p>
        </div>

        <!-- Total Revenue Card -->
        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-6 border border-purple-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-purple-900">Total Revenue</h3>
                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-3xl font-bold text-purple-900">TZS {{ number_format($totalRevenue, 0) }}</p>
            <p class="text-sm text-purple-700 mt-2">All transactions</p>
        </div>

        <!-- Today's Transactions Card -->
        <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-2xl p-6 border border-orange-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-orange-900">Today's Activity</h3>
                <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-4xl font-bold text-orange-900">{{ $todayTransactions }}</p>
            <p class="text-sm text-orange-700 mt-2">Transactions today</p>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Transactions - 2/3 width -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-transparent">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-zinc-900">Recent Transactions</h2>
                    <a href="{{ route('admin.transactions') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">View All →</a>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50">
                            <th class="px-6 py-4 text-left font-semibold text-zinc-700">Phone</th>
                            <th class="px-6 py-4 text-left font-semibold text-zinc-700">Package</th>
                            <th class="px-6 py-4 text-left font-semibold text-zinc-700">Amount</th>
                            <th class="px-6 py-4 text-left font-semibold text-zinc-700">Status</th>
                            <th class="px-6 py-4 text-left font-semibold text-zinc-700">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentTransactions as $transaction)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 font-medium text-zinc-900">{{ $transaction->phone ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-zinc-600">{{ $transaction->package_name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 font-semibold text-zinc-900">TZS {{ number_format($transaction->amount, 0) }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $statusColors = [
                                        'paid' => 'bg-green-100 text-green-700',
                                        'completed' => 'bg-green-100 text-green-700',
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'failed' => 'bg-red-100 text-red-700',
                                    ];
                                    $status = $transaction->status ?? 'pending';
                                    $colorClass = $statusColors[$status] ?? 'bg-slate-100 text-slate-700';
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $colorClass }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-zinc-500 text-xs">{{ $transaction->created_at?->format('M d, Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-zinc-500">No transactions yet</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- System Health Sidebar -->
        <div class="space-y-6">
            <!-- Performance Metrics -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h3 class="text-lg font-bold text-zinc-900 mb-6">System Health</h3>
                <div class="space-y-5">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-zinc-700">Uptime</span>
                            <span class="text-sm font-bold text-zinc-900">99.8%</span>
                        </div>
                        <div class="h-2 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-green-500 rounded-full" style="width: 99.8%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-zinc-700">Network Load</span>
                            <span class="text-sm font-bold text-zinc-900">64%</span>
                        </div>
                        <div class="h-2 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-500 rounded-full" style="width: 64%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-zinc-700">Server Health</span>
                            <span class="text-sm font-bold text-zinc-900">95%</span>
                        </div>
                        <div class="h-2 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-green-500 rounded-full" style="width: 95%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h3 class="text-lg font-bold text-zinc-900 mb-4">Quick Actions</h3>
                <div class="space-y-2">
                    <a href="{{ route('admin.packages.create') }}" class="block px-4 py-3 bg-indigo-600 text-white rounded-xl text-center font-semibold hover:bg-indigo-700 transition-colors">
                        + New Package
                    </a>
                    <a href="{{ route('admin.customers') }}" class="block px-4 py-3 bg-slate-100 text-zinc-900 rounded-xl text-center font-semibold hover:bg-slate-200 transition-colors">
                        View Customers
                    </a>
                    <a href="{{ route('admin.transactions') }}" class="block px-4 py-3 bg-slate-100 text-zinc-900 rounded-xl text-center font-semibold hover:bg-slate-200 transition-colors">
                        View Transactions
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Insights Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Packages Summary -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h3 class="text-lg font-bold text-zinc-900 mb-6">Packages Overview</h3>
            <div class="space-y-4">
                @php
                    $packages = \App\Models\Package::take(3)->get();
                @endphp
                @forelse($packages as $package)
                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl">
                    <div>
                        <p class="font-semibold text-zinc-900">{{ $package->name }}</p>
                        <p class="text-sm text-zinc-500">{{ $package->data_amount ?? 'Unlimited' }}GB Data</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-indigo-600">TZS {{ number_format($package->price, 0) }}</p>
                        <p class="text-xs text-zinc-500">{{ $package->validity_days }} days</p>
                    </div>
                </div>
                @empty
                <p class="text-center text-zinc-500 py-8">No packages available</p>
                @endforelse
            </div>
        </div>

        <!-- System Statistics -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h3 class="text-lg font-bold text-zinc-900 mb-6">System Statistics</h3>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4">
                    <p class="text-sm text-blue-700 font-semibold">Total Packages</p>
                    <p class="text-3xl font-bold text-blue-900 mt-2">{{ \App\Models\Package::count() }}</p>
                </div>
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-4">
                    <p class="text-sm text-purple-700 font-semibold">Total Orders</p>
                    <p class="text-3xl font-bold text-purple-900 mt-2">{{ \App\Models\Transaction::count() }}</p>
                </div>
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-4">
                    <p class="text-sm text-green-700 font-semibold">Completed</p>
                    <p class="text-3xl font-bold text-green-900 mt-2">{{ \App\Models\Transaction::where('status', 'paid')->count() }}</p>
                </div>
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-xl p-4">
                    <p class="text-sm text-orange-700 font-semibold">Pending</p>
                    <p class="text-3xl font-bold text-orange-900 mt-2">{{ \App\Models\Transaction::where('status', 'pending')->count() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Update current time
    function updateTime() {
        const now = new Date();
        document.getElementById('current-time').textContent = now.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        });
    }
    updateTime();
    setInterval(updateTime, 1000);
</script>

@endsection
