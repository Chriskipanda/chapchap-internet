@extends('layouts.admin')

@section('title', 'Dashboard - ChapChap Admin')
@section('page_title', 'Dashboard')

@section('content')
<style>
    /* ====== DASHBOARD-SPECIFIC STYLES ====== */

    /* ====== TOP METRICS ====== */
    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 40px;
    }

    .metric-card {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        padding: 24px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .metric-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(0, 217, 255, 0.1) 0%, transparent 70%);
        pointer-events: none;
    }

    .metric-card:hover {
        border-color: var(--electric-blue);
        background: rgba(0, 217, 255, 0.08);
        transform: translateY(-4px);
        box-shadow: 0 20px 40px rgba(0, 217, 255, 0.1);
    }

    .metric-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-tertiary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 12px;
    }

    .metric-value {
        font-family: 'Montserrat', sans-serif;
        font-size: 32px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 12px;
    }

    .metric-change {
        font-size: 12px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .metric-change.positive {
        color: var(--emerald-green);
    }

    .metric-change.negative {
        color: var(--danger);
    }

    /* Active Users Card Special Styling */
    .metric-card.active-users {
        background: linear-gradient(135deg, rgba(0, 217, 255, 0.1) 0%, rgba(0, 229, 160, 0.05) 100%);
        border: 1px solid var(--electric-blue);
    }

    .pulse-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(0, 229, 160, 0.15);
        padding: 6px 12px;
        border-radius: 20px;
        margin-top: 8px;
        font-size: 12px;
        color: var(--emerald-green);
        font-weight: 600;
    }

    .pulse-dot {
        width: 8px;
        height: 8px;
        background: var(--emerald-green);
        border-radius: 50%;
        animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% {
            opacity: 1;
            transform: scale(1);
        }
        50% {
            opacity: 0.5;
            transform: scale(1.2);
        }
    }

    /* ====== CHARTS SECTION ====== */
    .charts-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
        margin-bottom: 40px;
    }

    .chart-card {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        padding: 28px;
        transition: all 0.3s ease;
    }

    .chart-card:hover {
        border-color: var(--electric-blue);
        background: rgba(0, 217, 255, 0.08);
    }

    .chart-header {
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chart-title {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-primary);
    }

    .chart-period {
        font-size: 12px;
        color: var(--text-tertiary);
        font-weight: 500;
    }

    .chart-container {
        position: relative;
        height: 300px;
    }

    .revenue-stats {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .revenue-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px;
        background: rgba(0, 217, 255, 0.05);
        border-radius: 8px;
    }

    .revenue-label {
        font-size: 13px;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .revenue-value {
        font-size: 16px;
        font-weight: 700;
        color: var(--electric-blue);
    }

    /* ====== RESPONSIVE ====== */
    @media (max-width: 1400px) {
        .metrics-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 1024px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }

        .metrics-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .metrics-grid {
            grid-template-columns: 1fr;
        }

        .charts-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Metrics Grid -->
<div class="metrics-grid">
    <div class="metric-card">
        <div class="metric-label">Total Customers</div>
        <div class="metric-value">{{ $totalCustomers ?? 0 }}</div>
        <div class="metric-change positive">
            ↑ 12% from last month
        </div>
    </div>

    <div class="metric-card active-users">
        <div class="metric-label">Active Users Online</div>
        <div class="metric-value">{{ $activeConnections ?? 0 }}</div>
        <div class="pulse-badge">
            <div class="pulse-dot"></div>
            <span>Live Now</span>
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-label">Total Revenue</div>
        <div class="metric-value">TZS {{ number_format($totalRevenue ?? 0, 0) }}</div>
        <div class="metric-change positive">
            ↑ 8.5% from last week
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-label">Transactions Today</div>
        <div class="metric-value">{{ $todayTransactions ?? 0 }}</div>
        <div class="metric-change positive">
            ↑ 24% increase
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="charts-grid">
    <!-- Earnings Chart -->
    <div class="chart-card">
        <div class="chart-header">
            <div class="chart-title">Revenue Analytics</div>
            <div class="chart-period">Last 30 Days</div>
        </div>
        <div class="chart-container">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Revenue Breakdown -->
    <div class="chart-card">
        <div class="chart-header">
            <div class="chart-title">Revenue Breakdown</div>
        </div>
        <div class="revenue-stats">
            <div class="revenue-item">
                <div class="revenue-label">Premium Packages</div>
                <div class="revenue-value">TZS {{ number_format($premiumRevenue ?? 0, 0) }}</div>
            </div>
            <div class="revenue-item">
                <div class="revenue-label">Standard Packages</div>
                <div class="revenue-value">TZS {{ number_format($standardRevenue ?? 0, 0) }}</div>
            </div>
            <div class="revenue-item">
                <div class="revenue-label">Basic Packages</div>
                <div class="revenue-value">TZS {{ number_format($basicRevenue ?? 0, 0) }}</div>
            </div>
            <div class="revenue-item">
                <div class="revenue-label">Total Collected</div>
                <div class="revenue-value">TZS {{ number_format($totalRevenue ?? 0, 0) }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions Table -->
<div class="admin-card">
    <h3 style="margin-bottom: 20px; color: var(--text-primary); font-size: 18px; font-weight: 600;">Recent Transactions</h3>
    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Package</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Payment Method</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions ?? [] as $transaction)
                    <tr>
                        <td><strong>{{ $transaction['user_name'] ?? 'Unknown' }}</strong></td>
                        <td>{{ $transaction['package_name'] ?? 'N/A' }}</td>
                        <td><strong style="color: var(--electric-blue);">TZS {{ number_format($transaction['amount'] ?? 0, 0) }}</strong></td>
                        <td>
                            @php
                                $status = $transaction['status'] ?? 'pending';
                                $badgeClass = match($status) {
                                    'completed' => 'badge-success',
                                    'pending' => 'badge-warning',
                                    'failed' => 'badge-danger',
                                    default => 'badge-warning'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ ucfirst($status) }}</span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($transaction['created_at'] ?? now())->format('M d, Y') }}</td>
                        <td><span style="color: var(--text-tertiary); font-size: 12px;">Mobile Money</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-tertiary);">
                            No transactions found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Revenue Chart
    const ctx = document.getElementById('revenueChart');
    if (ctx) {
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Revenue (TZS)',
                    data: [450000, 580000, 720000, 950000],
                    borderColor: '#00D9FF',
                    backgroundColor: 'rgba(0, 217, 255, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 6,
                    pointBackgroundColor: '#00D9FF',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            color: 'var(--text-secondary)',
                            usePointStyle: true,
                            padding: 15,
                            font: { size: 14 }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { color: 'var(--text-secondary)' },
                        grid: { color: 'rgba(0, 0, 0, 0.05)' }
                    },
                    x: {
                        ticks: { color: 'var(--text-secondary)' },
                        grid: { color: 'transparent' }
                    }
                }
            }
        });
    }
</script>
@endsection
