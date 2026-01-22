@extends('layouts.admin')

@section('title', 'Devices - ChapChap Admin')
@section('page_title', 'Device Management')

@section('content')
<style>
    .devices-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px; margin-top: 24px; }
    .device-card { background: var(--glass-bg); backdrop-filter: blur(10px); border: 1px solid var(--glass-border); border-radius: 16px; padding: 24px; transition: all 0.3s ease; }
    .device-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(109, 40, 217, 0.15); }
    .device-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; gap: 12px; }
    .device-icon { font-size: 32px; line-height: 1; }
    .device-title { flex: 1; }
    .device-title h3 { font-size: 18px; font-weight: 600; color: var(--text-primary); margin-bottom: 4px; overflow: hidden; text-overflow: ellipsis; }
    .device-mac { font-size: 12px; color: var(--text-tertiary); font-family: 'Courier New', monospace; }
    .status-badge { display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .status-active { background: rgba(34, 197, 94, 0.2); color: #22c55e; }
    .status-blocked { background: rgba(239, 68, 68, 0.2); color: #ef4444; }
    .status-revoked { background: rgba(249, 115, 22, 0.2); color: #f97316; }
    .status-inactive { background: rgba(156, 163, 175, 0.2); color: #9ca3af; }
    .device-info { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin: 16px 0; font-size: 13px; }
    .info-item { padding: 8px; background: rgba(109, 40, 217, 0.05); border-radius: 8px; }
    .info-label { color: var(--text-tertiary); font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }
    .info-value { color: var(--text-primary); font-weight: 500; margin-top: 2px; }
    .device-customer { padding: 12px; background: rgba(109, 40, 217, 0.05); border-radius: 8px; margin: 12px 0; }
    .customer-label { font-size: 11px; color: var(--text-tertiary); text-transform: uppercase; }
    .customer-value { color: var(--electric-blue); font-weight: 600; font-size: 14px; }
    .device-actions { display: flex; gap: 8px; margin-top: 16px; border-top: 1px solid var(--border-color); padding-top: 16px; }
    .action-btn { flex: 1; padding: 10px 12px; border: none; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 4px; text-decoration: none; }
    .btn-details { background: rgba(109, 40, 217, 0.15); color: var(--electric-blue); }
    .btn-details:hover { background: var(--electric-blue); color: white; }
    .btn-block { background: rgba(239, 68, 68, 0.15); color: #ef4444; }
    .btn-block:hover { background: #ef4444; color: white; }
    .btn-unblock { background: rgba(34, 197, 94, 0.15); color: #22c55e; }
    .btn-unblock:hover { background: #22c55e; color: white; }
    .search-filter { display: grid; grid-template-columns: 1fr 1fr auto; gap: 16px; margin-bottom: 24px; }
    .search-input { padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 10px; background: var(--bg-primary); color: var(--text-primary); font-size: 14px; }
    .search-input::placeholder { color: var(--text-tertiary); }
    .filter-status { padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 10px; background: var(--bg-primary); color: var(--text-primary); font-size: 14px; }
    .filter-status option { background: var(--bg-primary); color: var(--text-primary); }
    .search-btn { padding: 12px 24px; background: linear-gradient(135deg, var(--electric-blue) 0%, var(--electric-blue-light) 100%); color: white; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px; }
    .search-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(109, 40, 217, 0.3); }
    .empty-state { text-align: center; padding: 60px 20px; }
    .empty-icon { font-size: 64px; margin-bottom: 16px; opacity: 0.5; }
    .empty-text { color: var(--text-secondary); font-size: 18px; margin-bottom: 24px; }
    @media (max-width: 768px) { .devices-grid { grid-template-columns: 1fr; } .device-info { grid-template-columns: 1fr; } .search-filter { grid-template-columns: 1fr; } }
</style>

<div class="admin-card" style="margin-bottom: 24px;">
    <form method="GET" class="search-filter">
        <input type="text" name="search" placeholder="Search by MAC, device name, or phone..." 
               value="{{ request('search') }}" class="search-input">
        <select name="status" class="filter-status">
            <option value="">All Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="blocked" {{ request('status') === 'blocked' ? 'selected' : '' }}>Blocked</option>
            <option value="revoked" {{ request('status') === 'revoked' ? 'selected' : '' }}>Revoked</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        <button type="submit" class="search-btn"><i class="fas fa-search"></i> Search</button>
    </form>
</div>

@if($devices->count())
    <div class="devices-grid">
        @foreach($devices as $device)
            <div class="device-card">
                <div class="device-header">
                    <div class="device-icon">
                        @switch($device->device_type)
                            @case('smartphone')
                                📱
                            @break
                            @case('laptop')
                                💻
                            @break
                            @case('tablet')
                                📱
                            @break
                            @default
                                🖥️
                        @endswitch
                    </div>
                    <div class="device-title">
                        <h3>{{ $device->device_name ?? 'Unknown Device' }}</h3>
                        <div class="device-mac">{{ $device->mac_address }}</div>
                    </div>
                    <span class="status-badge status-{{ $device->status }}">{{ ucfirst($device->status) }}</span>
                </div>

                <div class="device-info">
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-mobile-alt"></i> Device Type</div>
                        <div class="info-value">{{ $device->brand ? $device->brand . ' ' . ($device->model ?? '') : 'N/A' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-cog"></i> OS</div>
                        <div class="info-value">{{ $device->os_type ? $device->os_type . ' ' . ($device->os_version ?? '') : 'N/A' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-wifi"></i> Last IP</div>
                        <div class="info-value">{{ $device->ip_address ?? 'N/A' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-plug"></i> Connections</div>
                        <div class="info-value">{{ $device->connection_count }}</div>
                    </div>
                </div>

                @if($device->customer)
                    <div class="device-customer">
                        <div class="customer-label"><i class="fas fa-user"></i> Customer</div>
                        <div class="customer-value">{{ $device->customer->phone_number }}</div>
                    </div>
                @endif

                @if($device->status !== 'active' && $device->block_reason)
                    <div style="padding: 12px; background: rgba(239, 68, 68, 0.05); border-left: 3px solid #ef4444; border-radius: 4px; font-size: 12px; color: #ef4444;">
                        <strong>Reason:</strong> {{ $device->block_reason }}
                    </div>
                @endif

                <div class="device-actions">
                    <a href="{{ route('admin.devices.show', $device->id) }}" class="action-btn btn-details">
                        <i class="fas fa-eye"></i> View
                    </a>
                    @if($device->status === 'active')
                        <button type="button" class="action-btn btn-block" onclick="blockDevice({{ $device->id }})">
                            <i class="fas fa-ban"></i> Block
                        </button>
                    @else
                        <button type="button" class="action-btn btn-unblock" onclick="unblockDevice({{ $device->id }})">
                            <i class="fas fa-check"></i> Unblock
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div style="margin-top: 32px;">
        {{ $devices->links() }}
    </div>
@else
    <div class="empty-state">
        <div class="empty-icon">🔍</div>
        <div class="empty-text">No devices found</div>
        <p style="color: var(--text-tertiary); font-size: 14px;">Start tracking customer devices and MAC addresses to see them here.</p>
    </div>
@endif

<!-- Block Device Modal -->
<div id="blockModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; flex-items: center; justify-content: center;">
    <div style="background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: 16px; padding: 32px; max-width: 500px; width: 90%; margin: auto; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);">
        <h2 style="color: var(--text-primary); margin-bottom: 24px; font-size: 24px;"><i class="fas fa-ban"></i> Block Device</h2>
        <form id="blockForm" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: var(--text-primary); font-weight: 600; margin-bottom: 8px;">Reason for Blocking <span style="color: #EF4444;">*</span></label>
                <textarea name="reason" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; background: var(--bg-primary); color: var(--text-primary); font-family: inherit;" rows="4" placeholder="e.g., Suspicious activity, Non-payment, Terms violation" required></textarea>
            </div>
            <div style="display: flex; gap: 12px;">
                <button type="button" style="flex: 1; padding: 12px; background: var(--glass-bg); border: 1px solid var(--border-color); color: var(--text-primary); border-radius: 8px; cursor: pointer; font-weight: 600;" onclick="closeBlockModal()">Cancel</button>
                <button type="submit" style="flex: 1; padding: 12px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">Block Device</button>
            </div>
        </form>
    </div>
</div>

<script>
function blockDevice(deviceId) {
    document.getElementById('blockForm').action = '/admin/devices/' + deviceId + '/block';
    document.getElementById('blockModal').style.display = 'flex';
}

function closeBlockModal() {
    document.getElementById('blockModal').style.display = 'none';
}

function unblockDevice(deviceId) {
    if (confirm('Are you sure you want to unblock this device?')) {
        fetch('/admin/devices/' + deviceId + '/unblock', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        }).then(response => {
            if (response.ok) {
                location.reload();
            }
        });
    }
}

document.getElementById('blockModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeBlockModal();
    }
});
</script>

@endsection
