@extends('layouts.admin')

@section('title', 'Admin Panel')
@section('page_title', 'Admin Management')

@section('content')
    .admin-header-section {
        background: linear-gradient(135deg, rgba(109, 40, 217, 0.1) 0%, rgba(249, 115, 22, 0.1) 100%);
        border-radius: 12px;
        padding: 28px;
        margin-bottom: 32px;
        border-left: 5px solid var(--electric-blue);
    }

    .admin-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: var(--bg-primary);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 16px;
        text-align: center;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: var(--electric-blue);
        margin: 8px 0;
    }

    .stat-label {
        font-size: 12px;
        text-transform: uppercase;
        color: var(--text-tertiary);
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .admins-table-wrapper {
        background: var(--bg-primary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .table-header {
        background: var(--bg-tertiary);
        padding: 20px 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid var(--border-color);
    }

    .table-header h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: var(--text-primary);
    }

    .admin-table-responsive {
        overflow-x: auto;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .admin-table thead tr {
        background: var(--bg-tertiary);
    }

    .admin-table th {
        padding: 16px 28px;
        text-align: left;
        font-weight: 700;
        font-size: 13px;
        text-transform: uppercase;
        color: var(--text-primary);
        letter-spacing: 0.5px;
        border-bottom: 2px solid var(--border-color);
    }

    .admin-table td {
        padding: 18px 28px;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-secondary);
        font-size: 14px;
    }

    .admin-table tbody tr {
        transition: all 0.2s ease;
    }

    .admin-table tbody tr:hover {
        background: rgba(109, 40, 217, 0.03);
    }

    .admin-name {
        font-weight: 600;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .admin-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--electric-blue) 0%, var(--emerald-green) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 14px;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .btn-edit {
        padding: 8px 14px;
        border-radius: 6px;
        background: rgba(109, 40, 217, 0.1);
        border: 1px solid var(--electric-blue);
        color: var(--electric-blue);
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-edit:hover {
        background: rgba(109, 40, 217, 0.2);
        transform: translateY(-2px);
    }

    .empty-state {
        text-align: center;
        padding: 80px 40px;
    }

    .empty-icon {
        font-size: 60px;
        color: var(--text-tertiary);
        opacity: 0.4;
        margin-bottom: 20px;
    }

    .empty-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .empty-description {
        color: var(--text-tertiary);
        margin-bottom: 24px;
    }

    .btn-primary-large {
        padding: 12px 28px;
        border-radius: 8px;
        background: linear-gradient(135deg, var(--electric-blue) 0%, #7C3AED 100%);
        color: white;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
    }

    .btn-primary-large:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(109, 40, 217, 0.3);
    }

    .pagination-wrapper {
        padding: 24px 28px;
        display: flex;
        justify-content: center;
        border-top: 1px solid var(--border-color);
    }
</style>

<!-- Header Section -->
<div class="admin-header-section">
    <h2 style="margin: 0 0 12px 0; font-size: 28px; font-weight: 700; color: var(--text-primary);">
        <i class="fas fa-users" style="margin-right: 10px;"></i> Admin Management
    </h2>
    <p style="margin: 0; color: var(--text-tertiary); font-size: 14px;">Manage system administrators, roles, and access permissions</p>
</div>

<!-- Statistics Section -->
@if(isset($admins))
<div class="admin-stats">
    <div class="stat-card">
        <i class="fas fa-users-cog" style="font-size: 24px; color: var(--electric-blue);"></i>
        <div class="stat-value">{{ count($admins ?? []) }}</div>
        <div class="stat-label">Total Admins</div>
    </div>
    <div class="stat-card">
        <i class="fas fa-user-shield" style="font-size: 24px; color: #10B981;"></i>
        <div class="stat-value">{{ count(collect($admins ?? [])->where('role', 'superadmin')) }}</div>
        <div class="stat-label">Super Admins</div>
    </div>
    <div class="stat-card">
        <i class="fas fa-user-check" style="font-size: 24px; color: #06B6D4;"></i>
        <div class="stat-value">{{ count(collect($admins ?? [])->where('status', 'active')) }}</div>
        <div class="stat-label">Active</div>
    </div>
    <div class="stat-card">
        <i class="fas fa-clock" style="font-size: 24px; color: var(--emerald-green);"></i>
        <div class="stat-value">{{ count(collect($admins ?? [])->where('status', 'inactive')) }}</div>
        <div class="stat-label">Inactive</div>
    </div>
</div>
@endif

<!-- Main Table Card -->
<div class="admins-table-wrapper">
    <!-- Table Header -->
    <div class="table-header">
        <h3>Admin Accounts</h3>
        <a href="{{ route('admin.admins.create') }}" class="btn-primary-large">
            <i class="fas fa-plus"></i> Add New Admin
        </a>
    </div>

    <!-- Table Content -->
    <div class="admin-table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 25%;">Administrator</th>
                    <th style="width: 20%;">Email</th>
                    <th style="width: 15%;">Role</th>
                    <th style="width: 15%;">Status</th>
                    <th style="width: 15%;">Last Access</th>
                    <th style="width: 10%; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admins ?? [] as $admin)
                    <tr>
                        <td data-label="Name">
                            <div class="admin-name">
                                <div class="admin-avatar">{{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}</div>
                                <span>{{ $admin->name ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td data-label="Email">
                            <span style="font-family: 'Monaco', monospace; font-size: 12px; background: rgba(109, 40, 217, 0.08); padding: 4px 8px; border-radius: 4px;">
                                {{ $admin->email ?? 'N/A' }}
                            </span>
                        </td>
                        <td data-label="Role">
                            @php
                                $roleConfig = [
                                    'superadmin' => ['badge-danger', 'Super Admin'],
                                    'admin' => ['badge-success', 'Administrator'],
                                    'manager' => ['badge-warning', 'Manager'],
                                    'support' => ['badge-info', 'Support']
                                ];
                                $roleClass = $roleConfig[$admin->role ?? 'admin'][0] ?? 'badge-warning';
                                $roleLabel = $roleConfig[$admin->role ?? 'admin'][1] ?? 'Admin';
                            @endphp
                            <span class="badge {{ $roleClass }}" style="font-size: 12px; font-weight: 600;">
                                <i class="fas fa-shield-alt" style="margin-right: 4px;"></i> {{ $roleLabel }}
                            </span>
                        </td>
                        <td data-label="Status">
                            @if($admin->status == 'active')
                                <span class="badge badge-success" style="font-size: 12px;">
                                    <i class="fas fa-circle" style="font-size: 6px; margin-right: 6px;"></i> Active
                                </span>
                            @else
                                <span class="badge badge-danger" style="font-size: 12px;">
                                    <i class="fas fa-circle" style="font-size: 6px; margin-right: 6px;"></i> Inactive
                                </span>
                            @endif
                        </td>
                        <td data-label="Last Login" style="font-size: 13px;">
                            @if($admin->last_login_at)
                                {{ $admin->last_login_at->format('M d, Y H:i') }}
                            @else
                                <span style="color: var(--text-tertiary); font-style: italic;">Never</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.admins.edit', $admin->id) }}" class="btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="fas fa-inbox"></i>
                                </div>
                                <div class="empty-title">No Administrators Found</div>
                                <div class="empty-description">
                                    You haven't created any administrator accounts yet. Create your first admin account to get started.
                                </div>
                                <a href="{{ route('admin.admins.create') }}" class="btn-primary-large">
                                    <i class="fas fa-plus"></i> Create First Admin
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if(isset($admins) && method_exists($admins, 'links'))
        <div class="pagination-wrapper">
            {{ $admins->links() }}
        </div>
    @endif
</div>

@endsection
