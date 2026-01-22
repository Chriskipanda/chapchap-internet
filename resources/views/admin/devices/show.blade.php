@extends('layouts.admin')

@section('title', 'Device Details - ChapChap Admin')
@section('page_title', 'Device Details')

@section('content')
<style>
    .details-container { max-width: 900px; margin: 0 auto; }
    .back-link { display: inline-flex; align-items: center; gap: 6px; margin-bottom: 24px; color: var(--electric-blue); text-decoration: none; font-weight: 500; font-size: 14px; transition: all 0.3s; }
    .back-link:hover { gap: 10px; }
    .details-header { background: var(--glass-bg); backdrop-filter: blur(10px); border: 1px solid var(--glass-border); border-radius: 16px; padding: 32px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: flex-start; gap: 24px; }
    .header-content { flex: 1; }
    .header-icon { font-size: 48px; line-height: 1; }
    .device-title { display: flex; align-items: center; gap: 16px; margin-bottom: 16px; }
    .device-mac { font-size: 14px; color: var(--text-tertiary); font-family: 'Courier New', monospace; padding: 8px 12px; background: rgba(109, 40, 217, 0.1); border-radius: 6px; }
    .status-badge { display: inline-block; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 600; }
    .status-active { background: rgba(34, 197, 94, 0.2); color: #22c55e; }
    .status-blocked { background: rgba(239, 68, 68, 0.2); color: #ef4444; }
    .status-revoked { background: rgba(249, 115, 22, 0.2); color: #f97316; }
    .status-inactive { background: rgba(156, 163, 175, 0.2); color: #9ca3af; }
    .details-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 24px; }
    .detail-card { background: var(--glass-bg); backdrop-filter: blur(10px); border: 1px solid var(--glass-border); border-radius: 16px; padding: 24px; }
    .detail-card h3 { color: var(--electric-blue); font-size: 14px; text-transform: uppercase; font-weight: 600; letter-spacing: 0.5px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
    .detail-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color); font-size: 14px; }
    .detail-row:last-child { border-bottom: none; }
    .detail-label { color: var(--text-tertiary); }
    .detail-value { color: var(--text-primary); font-weight: 500; }
    .transactions-section { background: var(--glass-bg); backdrop-filter: blur(10px); border: 1px solid var(--glass-border); border-radius: 16px; padding: 24px; margin-bottom: 24px; }
    .transactions-section h3 { color: var(--electric-blue); font-size: 14px; text-transform: uppercase; font-weight: 600; margin-bottom: 16px; }
    .transaction-table { width: 100%; font-size: 13px; }
    .transaction-table th { text-align: left; padding: 12px; color: var(--text-tertiary); font-weight: 600; border-bottom: 1px solid var(--border-color); }
    .transaction-table td { padding: 12px; border-bottom: 1px solid var(--border-color); color: var(--text-primary); }
    .action-buttons { display: flex; gap: 12px; margin-top: 24px; }
    .action-btn { padding: 12px 24px; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.3s; }
    .btn-block { background: rgba(239, 68, 68, 0.2); color: #ef4444; }
    .btn-block:hover { background: #ef4444; color: white; }
    .btn-unblock { background: rgba(34, 197, 94, 0.2); color: #22c55e; }
    .btn-unblock:hover { background: #22c55e; color: white; }
    .btn-revoke { background: rgba(249, 115, 22, 0.2); color: #f97316; }
    .btn-revoke:hover { background: #f97316; color: white; }
    .btn-delete { background: rgba(156, 163, 175, 0.2); color: #9ca3af; }
    .btn-delete:hover { background: #6b7280; color: white; }
</style>

<div class="details-container">
    <a href="{{ route('admin.devices.index') }}" class="back-link"><i class="fas fa-arrow-left"></i> Back to Devices</a>

    <div class="details-header">
        <div style="display: flex; gap: 20px;">
            <div class="header-icon">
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
            <div class="header-content">
                <div class="device-title">
                    <h1 style="font-size: 28px; color: var(--text-primary); margin: 0;">{{ $device->device_name ?? 'Unknown Device' }}</h1>
                </div>
                <div class="device-mac">MAC: {{ $device->mac_address }}</div>
                <div style="margin-top: 12px;">
                    <span class="status-badge status-{{ $device->status }}">{{ ucfirst($device->status) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Device Information -->
    <div class="details-grid">
        <div class="detail-card">
            <h3><i class="fas fa-mobile-alt"></i> Device Specs</h3>
            <div class="detail-row">
                <span class="detail-label">Brand</span>
                <span class="detail-value">{{ $device->brand ?? 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Model</span>
                <span class="detail-value">{{ $device->model ?? 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Type</span>
                <span class="detail-value">{{ $device->device_type ? ucfirst($device->device_type) : 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">OS</span>
                <span class="detail-value">{{ $device->os_type ?? 'N/A' }} {{ $device->os_version }}</span>
            </div>
        </div>

        <div class="detail-card">
            <h3><i class="fas fa-network-wired"></i> Connection Info</h3>
            <div class="detail-row">
                <span class="detail-label">Last IP</span>
                <span class="detail-value">{{ $device->ip_address ?? 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Total Connections</span>
                <span class="detail-value">{{ $device->connection_count }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Last Connected</span>
                <span class="detail-value">{{ $device->last_connected_at ? $device->last_connected_at->diffForHumans() : 'Never' }}</span>
            </div>
        </div>

        <div class="detail-card">
            <h3><i class="fas fa-user"></i> Customer Info</h3>
            @if($device->customer)
                <div class="detail-row">
                    <span class="detail-label">Phone Number</span>
                    <span class="detail-value">{{ $device->customer->phone_number }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">MAC Address</span>
                    <span class="detail-value">{{ $device->customer->mac_address ?? 'N/A' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Customer Since</span>
                    <span class="detail-value">{{ $device->customer->created_at->format('M d, Y') }}</span>
                </div>
            @else
                <div style="color: var(--text-tertiary); font-size: 14px;">No customer associated</div>
            @endif
        </div>

        <div class="detail-card">
            <h3><i class="fas fa-history"></i> Status Info</h3>
            <div class="detail-row">
                <span class="detail-label">Status</span>
                <span class="detail-value">{{ ucfirst($device->status) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Created</span>
                <span class="detail-value">{{ $device->created_at->format('M d, Y h:i A') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Last Updated</span>
                <span class="detail-value">{{ $device->updated_at->format('M d, Y h:i A') }}</span>
            </div>
            @if($device->blocked_at)
                <div class="detail-row">
                    <span class="detail-label">Blocked At</span>
                    <span class="detail-value">{{ $device->blocked_at->format('M d, Y h:i A') }}</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Block Reason -->
    @if($device->block_reason)
        <div style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid #ef4444; border-radius: 8px; padding: 16px; margin-bottom: 24px;">
            <h3 style="color: #ef4444; font-size: 14px; margin: 0 0 8px 0;"><i class="fas fa-exclamation-circle"></i> Blocking Reason</h3>
            <p style="color: var(--text-primary); margin: 0;">{{ $device->block_reason }}</p>
            @if($device->blockedByAdmin)
                <p style="color: var(--text-tertiary); font-size: 12px; margin: 8px 0 0 0;">Blocked by {{ $device->blockedByAdmin->name }}</p>
            @endif
        </div>
    @endif

    <!-- Transactions -->
    @if($device->transactions->count())
        <div class="transactions-section">
            <h3><i class="fas fa-receipt"></i> Associated Transactions</h3>
            <table class="transaction-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Phone</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($device->transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->created_at->format('M d, Y') }}</td>
                            <td>{{ $transaction->phone }}</td>
                            <td>{{ number_format($transaction->amount, 2) }} TZS</td>
                            <td>
                                <span style="padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 600;
                                    background: {{ $transaction->status === 'paid' ? 'rgba(34, 197, 94, 0.2)' : 'rgba(249, 115, 22, 0.2)' }};
                                    color: {{ $transaction->status === 'paid' ? '#22c55e' : '#f97316' }};">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="action-buttons">
        @if($device->status === 'active')
            <button class="action-btn btn-block" onclick="showBlockForm()">
                <i class="fas fa-ban"></i> Block Device
            </button>
            <button class="action-btn btn-revoke" onclick="showRevokeForm()">
                <i class="fas fa-times"></i> Revoke Access
            </button>
        @else
            <button class="action-btn btn-unblock" onclick="unblockDevice()">
                <i class="fas fa-check"></i> Unblock Device
            </button>
        @endif
        <button class="action-btn btn-delete" onclick="deleteDevice()">
            <i class="fas fa-trash"></i> Delete
        </button>
    </div>
</div>

<!-- Block Modal -->
<div id="blockModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: 16px; padding: 32px; max-width: 500px; width: 90%; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);">
        <h2 style="color: var(--text-primary); margin-bottom: 24px;"><i class="fas fa-ban"></i> Block This Device</h2>
        <form id="blockForm" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: var(--text-primary); font-weight: 600; margin-bottom: 8px;">Reason for Blocking *</label>
                <textarea name="reason" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; background: var(--bg-primary); color: var(--text-primary); font-family: inherit;" rows="4" required></textarea>
            </div>
            <div style="display: flex; gap: 12px;">
                <button type="button" style="flex: 1; padding: 12px; background: var(--glass-bg); border: 1px solid var(--border-color); color: var(--text-primary); border-radius: 8px; cursor: pointer;" onclick="closeModal('blockModal')">Cancel</button>
                <button type="submit" style="flex: 1; padding: 12px; background: #ef4444; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">Block</button>
            </div>
        </form>
    </div>
</div>

<!-- Revoke Modal -->
<div id="revokeModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: 16px; padding: 32px; max-width: 500px; width: 90%; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);">
        <h2 style="color: var(--text-primary); margin-bottom: 24px;"><i class="fas fa-times"></i> Revoke Device Access</h2>
        <form id="revokeForm" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: var(--text-primary); font-weight: 600; margin-bottom: 8px;">Reason for Revocation *</label>
                <textarea name="reason" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; background: var(--bg-primary); color: var(--text-primary); font-family: inherit;" rows="4" required></textarea>
            </div>
            <div style="display: flex; gap: 12px;">
                <button type="button" style="flex: 1; padding: 12px; background: var(--glass-bg); border: 1px solid var(--border-color); color: var(--text-primary); border-radius: 8px; cursor: pointer;" onclick="closeModal('revokeModal')">Cancel</button>
                <button type="submit" style="flex: 1; padding: 12px; background: #f97316; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">Revoke</button>
            </div>
        </form>
    </div>
</div>

<script>
function showBlockForm() {
    document.getElementById('blockForm').action = '{{ route("admin.devices.block", $device->id) }}';
    document.getElementById('blockModal').style.display = 'flex';
}

function showRevokeForm() {
    document.getElementById('revokeForm').action = '{{ route("admin.devices.revoke", $device->id) }}';
    document.getElementById('revokeModal').style.display = 'flex';
}

function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}

function unblockDevice() {
    if (confirm('Unblock this device?')) {
        fetch('{{ route("admin.devices.unblock", $device->id) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        }).then(r => r.ok && location.reload());
    }
}

function deleteDevice() {
    if (confirm('Are you sure? This cannot be undone.')) {
        fetch('{{ route("admin.devices.destroy", $device->id) }}', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        }).then(r => r.ok && location.href = '{{ route("admin.devices.index") }}');
    }
}

document.querySelectorAll('[id$="Modal"]').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) closeModal(this.id);
    });
});
</script>

@endsection
