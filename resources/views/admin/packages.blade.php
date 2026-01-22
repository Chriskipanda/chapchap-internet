@extends('layouts.admin')

@section('title', 'Packages - ChapChap')
@section('page_title', 'Packages')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold tracking-tight">Internet Packages</h2>
            <p class="text-zinc-500 mt-1">Manage WiFi packages and pricing plans</p>
        </div>
        <a href="#" class="flex items-center gap-2 px-6 py-3 bg-accent text-white rounded-lg font-semibold hover:bg-accent/90 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Create Package
        </a>
    </div>

    <!-- Packages Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($packages as $package)
        <div class="bg-white rounded-xl border border-slate-200 p-6 flex flex-col">
            <div class="mb-6 pb-6 border-b border-slate-200">
                <h3 class="text-xl font-bold text-zinc-900 mb-2">{{ $package->name }}</h3>
                <p class="text-zinc-600 text-sm">{{ $package->description ?? 'WiFi Package' }}</p>
            </div>

            <div class="mb-6">
                <div class="flex items-baseline gap-1 mb-4">
                    <span class="text-4xl font-bold text-accent">TZS {{ number_format($package->price, 2) }}</span>
                    <span class="text-zinc-600">/{{ $package->validity_days > 30 ? 'month' : ($package->validity_days > 1 ? 'days' : 'day') }}</span>
                </div>
                <p class="text-sm text-zinc-600">{{ $package->data_amount ?? 'Unlimited' }}GB Data</p>
            </div>

            <ul class="space-y-3 mb-6 flex-1">
                <li class="flex items-center gap-2 text-sm text-zinc-700">
                    <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    {{ $package->data_amount ?? 'Unlimited' }} GB Monthly Data
                </li>
                <li class="flex items-center gap-2 text-sm text-zinc-700">
                    <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    Valid for {{ $package->validity_days }} day{{ $package->validity_days > 1 ? 's' : '' }}
                </li>
                <li class="flex items-center gap-2 text-sm text-zinc-700">
                    <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    Status: {{ ucfirst($package->status ?? 'active') }}
                </li>
            </ul>

            <div class="flex gap-2">
                <a href="{{ route('admin.packages.edit', $package->id) }}" class="flex-1 px-4 py-3 bg-accent text-white rounded-lg font-semibold hover:bg-accent/90 transition-colors text-sm text-center">
                    Edit
                </a>
                <form method="POST" action="{{ route('admin.packages.destroy', $package->id) }}" class="flex-none" onsubmit="return confirm('Delete this package?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-4 py-3 border border-slate-300 text-red-600 rounded-lg hover:bg-red-50 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-3 bg-white rounded-xl border border-slate-200 p-12 text-center">
            <p class="text-zinc-600">No packages found</p>
        </div>
        @endforelse
    </div>

    <!-- Recent Changes -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h3 class="font-semibold tracking-tight">Recent Changes</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/50">
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Package</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Price</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Data</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Validity</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-700">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($packages->take(5) as $package)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 font-medium text-zinc-900">{{ $package->name }}</td>
                        <td class="px-6 py-4 text-zinc-600">TZS {{ number_format($package->price, 2) }}</td>
                        <td class="px-6 py-4 text-zinc-600">{{ $package->data_amount }}GB</td>
                        <td class="px-6 py-4 text-zinc-600">{{ $package->validity_days }} day{{ $package->validity_days > 1 ? 's' : '' }}</td>
                        <td class="px-6 py-4 text-zinc-600">{{ $package->created_at?->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-zinc-500">No packages available</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
