@extends('layouts.admin')

@section('title', 'Customers - ChapChap')
@section('page_title', 'Customers')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold tracking-tight">All Customers</h2>
            <p class="text-zinc-500 mt-1">Manage and view all WiFi customers</p>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="flex flex-col md:flex-row gap-4 items-start md:items-center">
        <div class="flex-1 relative">
            <svg class="absolute left-3 top-3 w-5 h-5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text" placeholder="Search customers by name or phone..." class="w-full pl-10 pr-4 py-3 rounded-lg border border-slate-200 bg-white text-zinc-900 placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent" />
        </div>
        <select class="px-4 py-3 rounded-lg border border-slate-200 bg-white text-zinc-900 focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent min-w-[150px]">
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
            <option value="suspended">Suspended</option>
        </select>
    </div>

    <!-- Customers Table -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/50">
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Customer Name</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Email</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Phone</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Package</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Status</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Join Date</th>
                        <th class="px-6 py-4 text-right font-semibold text-zinc-700">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($customers as $customer)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 font-medium text-zinc-900">{{ $customer->name }}</td>
                        <td class="px-6 py-4 text-zinc-600">{{ $customer->email }}</td>
                        <td class="px-6 py-4 text-zinc-600">{{ $customer->phone_number ?? 'N/A' }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                Package
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                <span class="w-1.5 h-1.5 bg-green-600 rounded-full"></span>
                                Active
                            </span>
                        </td>
                        <td class="px-6 py-4 text-zinc-600">{{ $customer->created_at?->format('M d, Y') ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.customer-details', $customer->id) }}" class="p-2 hover:bg-slate-100 rounded-lg transition-colors" title="View">
                                    <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-zinc-500">
                            No customers found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-between">
        <p class="text-sm text-zinc-600">Showing <span class="font-semibold text-zinc-900">{{ ($customers->currentPage() - 1) * $customers->perPage() + 1 }}</span> to <span class="font-semibold text-zinc-900">{{ min($customers->currentPage() * $customers->perPage(), $customers->total()) }}</span> of <span class="font-semibold text-zinc-900">{{ $customers->total() }}</span> customers</p>
        <div class="flex gap-2">
            {{ $customers->links() }}
        </div>
    </div>
</div>

@endsection
