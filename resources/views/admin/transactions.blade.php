@extends('layouts.admin')

@section('title', 'Transactions - ChapChap')
@section('page_title', 'Transactions')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div>
        <h2 class="text-2xl font-bold tracking-tight">Transaction History</h2>
        <p class="text-zinc-500 mt-1">View and manage all customer payments</p>
    </div>

    <!-- Transaction Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-slate-50 rounded-xl p-6 border border-slate-200">
            <p class="text-sm font-semibold text-zinc-600 mb-2">Total Revenue</p>
            <p class="text-3xl font-bold text-zinc-900">TZS {{ number_format($transactions->sum('amount'), 2) }}</p>
            <p class="text-xs text-green-600 font-semibold mt-3">↑ From all transactions</p>
        </div>
        <div class="bg-slate-50 rounded-xl p-6 border border-slate-200">
            <p class="text-sm font-semibold text-zinc-600 mb-2">Completed</p>
            <p class="text-3xl font-bold text-zinc-900">{{ $transactions->where('status', 'paid')->count() }}</p>
            <p class="text-xs text-green-600 font-semibold mt-3">Successful transactions</p>
        </div>
        <div class="bg-slate-50 rounded-xl p-6 border border-slate-200">
            <p class="text-sm font-semibold text-zinc-600 mb-2">Pending</p>
            <p class="text-3xl font-bold text-zinc-900">{{ $transactions->where('status', 'pending')->count() }}</p>
            <p class="text-xs text-yellow-600 font-semibold mt-3">Awaiting confirmation</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="flex flex-col md:flex-row gap-4 items-start md:items-center">
        <div class="flex-1 relative">
            <svg class="absolute left-3 top-3 w-5 h-5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text" placeholder="Search by customer or transaction ID..." class="w-full pl-10 pr-4 py-3 rounded-lg border border-slate-200 bg-white text-zinc-900 placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent" />
        </div>
        <select class="px-4 py-3 rounded-lg border border-slate-200 bg-white text-zinc-900 focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent min-w-[150px]">
            <option value="">All Status</option>
            <option value="completed">Completed</option>
            <option value="pending">Pending</option>
            <option value="failed">Failed</option>
            <option value="refunded">Refunded</option>
        </select>
        <select class="px-4 py-3 rounded-lg border border-slate-200 bg-white text-zinc-900 focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent min-w-[150px]">
            <option value="">All Time</option>
            <option value="today">Today</option>
            <option value="week">This Week</option>
            <option value="month">This Month</option>
            <option value="year">This Year</option>
        </select>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/50">
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Transaction ID</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Customer</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Amount</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Package</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Method</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Status</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Date</th>
                        <th class="px-6 py-4 text-right font-semibold text-zinc-700">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($transactions as $transaction)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 font-mono font-semibold text-accent text-xs">{{ substr($transaction->external_reference ?? $transaction->id, 0, 12) }}...</td>
                        <td class="px-6 py-4 font-medium text-zinc-900">{{ $transaction->phone ?? 'N/A' }}</td>
                        <td class="px-6 py-4 font-bold text-zinc-900">TZS {{ number_format($transaction->amount, 2) }}</td>
                        <td class="px-6 py-4 text-zinc-600">{{ $transaction->package_name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-zinc-600">{{ ucfirst($transaction->payment_method ?? 'Unknown') }}</td>
                        <td class="px-6 py-4">
                            @php
                                $status = $transaction->status ?? 'pending';
                                $badgeColor = match($status) {
                                    'paid' => 'bg-green-100 text-green-700',
                                    'completed' => 'bg-green-100 text-green-700',
                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                    'failed' => 'bg-red-100 text-red-700',
                                    default => 'bg-slate-100 text-slate-700'
                                };
                            @endphp
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold {{ $badgeColor }}">
                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: inherit; opacity: 0.6;"></span> {{ ucfirst($status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-zinc-600">{{ $transaction->created_at?->format('M d, Y H:i A') ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-right">
                            <button class="text-accent hover:text-accent/80 font-semibold text-sm">View</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-zinc-500">
                            No transactions found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-between">
        <p class="text-sm text-zinc-600">Showing <span class="font-semibold text-zinc-900">1</span> to <span class="font-semibold text-zinc-900">5</span> of <span class="font-semibold text-zinc-900">342</span> transactions</p>
        <div class="flex gap-2">
            <button class="px-4 py-2 rounded-lg border border-slate-200 text-zinc-600 hover:bg-slate-50 transition-colors font-semibold text-sm disabled:opacity-50" disabled>Previous</button>
            <button class="px-4 py-2 rounded-lg bg-accent text-white hover:bg-accent/90 transition-colors font-semibold text-sm">1</button>
            <button class="px-4 py-2 rounded-lg border border-slate-200 text-zinc-600 hover:bg-slate-50 transition-colors font-semibold text-sm">2</button>
            <button class="px-4 py-2 rounded-lg border border-slate-200 text-zinc-600 hover:bg-slate-50 transition-colors font-semibold text-sm">...</button>
            <button class="px-4 py-2 rounded-lg border border-slate-200 text-zinc-600 hover:bg-slate-50 transition-colors font-semibold text-sm">68</button>
            <button class="px-4 py-2 rounded-lg border border-slate-200 text-zinc-600 hover:bg-slate-50 transition-colors font-semibold text-sm">Next</button>
        </div>
    </div>
</div>

@endsection

{{ ($transactions->currentPage() - 1) * $transactions->perPage() + 1 }}</span> to <span class="font-semibold text-zinc-900">{{ min($transactions->currentPage() * $transactions->perPage(), $transactions->total()) }}</span> of <span class="font-semibold text-zinc-900">{{ $transactions->total() }}</span> transactions</p>
        <div class="flex gap-2">
            {{ $transactions->links() }}