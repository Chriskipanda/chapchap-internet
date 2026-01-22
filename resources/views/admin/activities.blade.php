@extends('layouts.admin')

@section('title', 'Activity Log')
@section('page_title', 'Activity Log')

@section('content')
<div style="padding: 20px;">
    <h2 style="font-size: 24px; margin-bottom: 20px;">Activity Log</h2>
    <p>Activities list here</p>
</div>
        <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Recent Activities</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-200 dark:border-slate-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Admin</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Action</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Details</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider">IP Address</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Timestamp</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                @forelse($activities ?? [] as $activity)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                    <td class="px-6 py-4 text-sm font-medium text-slate-900 dark:text-white">{{ $activity->admin_name ?? 'System' }}</td>
                    <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">
                        <x-badge color="indigo">{{ ucfirst($activity->action ?? 'unknown') }}</x-badge>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">{{ substr($activity->description ?? '', 0, 50) }}{{ strlen($activity->description ?? '') > 50 ? '...' : '' }}</td>
                    <td class="px-6 py-4 text-sm"><code class="bg-slate-100 dark:bg-slate-700 px-2 py-1 rounded text-indigo-600 dark:text-indigo-400 text-xs">{{ $activity->ip_address ?? 'N/A' }}</code></td>
                    <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">{{ $activity->created_at?->format('M d, Y h:i A') ?? 'N/A' }}</td>
                            @php
                                $statusClass = match($activity->status ?? 'success') {
                                    'failed' => 'badge-danger',
                                    'warning' => 'badge-warning',
                                    default => 'badge-success'
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ ucfirst($activity->status ?? 'success') }}</span>
                        </td>
                        <td data-label="Timestamp">{{ $activity->created_at?->format('M d, Y H:i') ?? 'N/A' }}</td>
                    </tr>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400">
                        <div class="flex flex-col items-center gap-2">
                            <i class="fas fa-inbox text-3xl opacity-50"></i>
                            <p>No activities logged yet</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($activities) && method_exists($activities, 'links'))
        <div class="flex justify-center mt-6 px-6 py-4">
            {{ $activities->links() }}
        </div>
    @endif
</x-card>
@endsection
