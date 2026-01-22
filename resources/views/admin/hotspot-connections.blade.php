@extends('layouts.admin')

@section('title', 'Live Connections - ChapChap Admin')
@section('page_title', 'Live Hotspot Connections')

@section('content')
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px;">
    <div class="admin-card" style="text-align: center;">
        <div style="font-size: 12px; text-transform: uppercase; color: var(--text-tertiary); font-weight: 600;">Active Connections</div>
        <div style="font-size: 32px; font-weight: bold; color: var(--electric-blue); margin-top: 10px;">{{ $activeConnections ?? 0 }}</div>
    </div>
    <div class="admin-card" style="text-align: center;">
        <div style="font-size: 12px; text-transform: uppercase; color: var(--text-tertiary); font-weight: 600;">Total Bandwidth</div>
        <div style="font-size: 32px; font-weight: bold; color: var(--emerald-green); margin-top: 10px;">125.5 GB</div>
    </div>
    <div class="admin-card" style="text-align: center;">
        <div style="font-size: 12px; text-transform: uppercase; color: var(--text-tertiary); font-weight: 600;">Peak Speed</div>
        <div style="font-size: 32px; font-weight: bold; color: var(--electric-blue); margin-top: 10px;">42.3 Mbps</div>
    </div>
    <div class="admin-card" style="text-align: center;">
        <div style="font-size: 12px; text-transform: uppercase; color: var(--text-tertiary); font-weight: 600;">Uptime</div>
        <div style="font-size: 32px; font-weight: bold; color: var(--emerald-green); margin-top: 10px;">99.8%</div>
    </div>
</div>

<div class="admin-card">
    <h3 style="margin-bottom: 20px; color: var(--text-primary); font-size: 18px; font-weight: 600;">Connected Devices</h3>
    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Device ID</th>
                    <th>Phone Number</th>
                    <th>IP Address</th>
                    <th>Bandwidth Used</th>
                    <th>Status</th>
                    <th>Connected Since</th>
                </tr>
            </thead>
            <tbody>
                @forelse($connections ?? [] as $connection)
                    <tr>
                        <td>{{ $connection->mac_address ?? 'N/A' }}</td>
                        <td>{{ $connection->phone ?? 'N/A' }}</td>
                        <td>{{ $connection->ip_address ?? 'N/A' }}</td>
                        <td>{{ $connection->bandwidth ?? 'N/A' }}</td>
                        <td>
                            <span class="badge badge-success">
                                {{ $connection->is_active ? '🟢 Active' : '🔴 Inactive' }}
                            </span>
                        </td>
                        <td>{{ $connection->created_at?->format('M d, Y H:i') ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-tertiary);">
                            No active connections
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

                <div class="stat-label">Total Active Connections</div>
                <div class="stat-value">{{ count($activeConnections ?? []) }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Data Used Today</div>
                <div class="stat-value">{{ round($totalDataUsed ?? 0, 1) }} GB</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Avg Connection Duration</div>
                <div class="stat-value">{{ $avgDuration ?? '0m' }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Bandwidth (Mbps)</div>
                <div class="stat-value">{{ round($totalBandwidth ?? 0, 1) }}</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Device</th>
                    <th>IP Address</th>
                    <th>Connection Type</th>
                    <th>Package</th>
                    <th>Data Used / Limit</th>
                    <th>Duration</th>
                    <th>Connected At</th>
                    <th>Status</th>
                    <th>Location</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($activeConnections) && count($activeConnections) > 0)
                    @foreach($activeConnections as $conn)
                        <tr>
                            <td>
                                <strong>{{ $conn['user_name'] }}</strong><br>
                                <small style="color: #999;">{{ $conn['user_email'] }}</small>
                            </td>
                            <td>{{ $conn['device_name'] }}</td>
                            <td><code style="background: #f0f0f0; padding: 4px 8px; border-radius: 3px;">{{ $conn['ip_address'] }}</code></td>
                            <td><span style="background: #e3f2fd; padding: 4px 8px; border-radius: 3px; font-size: 12px;">{{ ucfirst($conn['connection_type']) }}</span></td>
                            <td>{{ $conn['package_name'] }}</td>
                            <td>
                                {{ round($conn['data_used_mb'] / 1024, 2) }} / {{ round(($conn['data_used_mb'] + $conn['data_remaining_mb']) / 1024, 2) }} GB
                                <div class="progress-bar" style="margin-top: 5px;">
                                    <div class="progress-fill" style="width: {{ min(($conn['data_used_mb'] / ($conn['data_used_mb'] + $conn['data_remaining_mb'])) * 100, 100) }}%"></div>
                                </div>
                            </td>
                            <td>
                                @php
                                    $duration = $conn['connected_at'];
                                    $minutes = now()->diffInMinutes($duration);
                                    $hours = floor($minutes / 60);
                                    $mins = $minutes % 60;
                                    echo ($hours > 0 ? "{$hours}h {$mins}m" : "{$mins}m");
                                @endphp
                            </td>
                            <td>{{ \Carbon\Carbon::parse($conn['connected_at'])->format('H:i:s') }}</td>
                            <td><span class="badge badge-active">Active</span></td>
                            <td>{{ $conn['location'] ?? '-' }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="10" style="text-align: center; padding: 40px; color: #999;">No active connections at the moment</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <script>
        // Auto-refresh every 10 seconds
        setTimeout(() => {
            location.reload();
        }, 10000);
    </script>
</body>
</html>
