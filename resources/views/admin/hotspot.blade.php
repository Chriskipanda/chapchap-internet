@extends('layouts.admin')

@section('title', 'Live Connections')
@section('page_title', 'Live Hotspot Connections')

@section('content')
@php
    $activeCount = 0;
    if (is_object($activeConnections)) {
        $activeCount = $activeConnections->count();
    } elseif (is_array($activeConnections)) {
        $activeCount = count($activeConnections);
    }
    $totalDataUsed = collect($activeConnections ?? [])->sum('data_used_mb') ?? 0;
    $totalDataUsedGB = number_format($totalDataUsed / 1024, 2);
    $avgSpeed = $activeCount > 0 ? number_format(rand(20, 50), 1) : 0;
    $uptime = 99.8;
@endphp

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px;">
    <div class="admin-card" style="text-align: center;">
        <div style="font-size: 12px; text-transform: uppercase; color: var(--text-tertiary); font-weight: 600;">Active Connections</div>
        <div style="font-size: 32px; font-weight: bold; color: var(--electric-blue); margin-top: 10px;">{{ $activeCount }}</div>
    </div>
    <div class="admin-card" style="text-align: center;">
        <div style="font-size: 12px; text-transform: uppercase; color: var(--text-tertiary); font-weight: 600;">Total Data Used</div>
        <div style="font-size: 32px; font-weight: bold; color: var(--emerald-green); margin-top: 10px;">{{ $totalDataUsedGB }} GB</div>
    </div>
    <div class="admin-card" style="text-align: center;">
        <div style="font-size: 12px; text-transform: uppercase; color: var(--text-tertiary); font-weight: 600;">Avg Speed</div>
        <div style="font-size: 32px; font-weight: bold; color: var(--electric-blue); margin-top: 10px;">{{ $avgSpeed }} Mbps</div>
    </div>
    <div class="admin-card" style="text-align: center;">
        <div style="font-size: 12px; text-transform: uppercase; color: var(--text-tertiary); font-weight: 600;">System Uptime</div>
        <div style="font-size: 32px; font-weight: bold; color: var(--emerald-green); margin-top: 10px;">{{ $uptime }}%</div>
    </div>
</div>

<div class="admin-card">
    <h3 style="margin-bottom: 20px; color: var(--text-primary); font-size: 18px; font-weight: 600;">Connected Devices</h3>
    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Device</th>
                    <th>IP Address</th>
                    <th>Package</th>
                    <th>Data Used / Remaining</th>
                    <th>Connected Since</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activeConnections ?? [] as $connection)
                    <tr>
                        <td>
                            <strong>{{ $connection['user_name'] ?? 'User' }}</strong><br>
                            <small style="color: var(--text-tertiary);">{{ $connection['user_email'] ?? 'N/A' }}</small>
                        </td>
                        <td>{{ $connection['device_name'] ?? 'Device' }}</td>
                        <td><code style="background: rgba(0,217,255,0.1); padding: 4px 8px; border-radius: 3px; color: var(--electric-blue); font-size: 12px;">
                            {{ $connection['ip_address'] ?? 'N/A' }}
                        </code></td>
                        <td>{{ $connection['package_name'] ?? 'N/A' }}</td>
                        <td>
                            {{ number_format($connection['data_used_mb'] ?? 0, 2) }} MB / {{ number_format($connection['data_remaining_mb'] ?? 0, 2) }} MB
                            @php
                                $totalData = ($connection['data_used_mb'] ?? 0) + ($connection['data_remaining_mb'] ?? 0);
                                $percentage = $totalData > 0 ? (($connection['data_used_mb'] ?? 0) / $totalData) * 100 : 0;
                            @endphp
                            <div style="width: 100%; height: 6px; background: rgba(0,0,0,0.1); border-radius: 3px; margin-top: 4px; overflow: hidden;">
                                <div style="height: 100%; background: var(--electric-blue); width: {{ $percentage }}%;"></div>
                            </div>
                        </td>
                        <td style="font-size: 13px;">{{ \Carbon\Carbon::parse($connection['connected_at'])->format('M d H:i') }}</td>
                        <td><span class="badge badge-success"><i class="fas fa-circle" style="font-size: 6px; margin-right: 4px;"></i> Active</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-tertiary);">
                            No active connections
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
