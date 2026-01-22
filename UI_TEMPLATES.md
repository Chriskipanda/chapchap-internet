# ChapChap Admin Dashboard - UI Template Gallery

## 📑 Table of Contents
1. [Network Health Page](#network-health-page)
2. [Advanced Analytics Page](#advanced-analytics-page)
3. [User Management Modal](#user-management-modal)
4. [System Alerts Panel](#system-alerts-panel)
5. [Revenue Forecasting Page](#revenue-forecasting-page)
6. [Real-Time Activity Feed](#real-time-activity-feed)

---

## Network Health Page

**Purpose:** Display real-time network statistics and connection quality metrics.

```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Network Health - ChapChap Admin</title>
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/component-library.css') }}">
</head>
<body>
    <div class="container-fluid">
        <!-- Sidebar (reuse from dashboard) -->
        
        <main class="main-content">
            <div class="header">
                <h1 class="header-title">Network Health Monitor</h1>
                <button class="btn btn-secondary" onclick="refreshNetworkData()">🔄 Refresh Now</button>
            </div>

            <!-- Real-Time Status Cards -->
            <div class="metrics-grid">
                <div class="glass-card fade-in-1">
                    <div class="metric">
                        <span class="metric-label">Network Uptime</span>
                        <div class="metric-value">99.8%</div>
                        <span class="badge badge-success">Excellent</span>
                    </div>
                </div>

                <div class="glass-card fade-in-2">
                    <div class="metric">
                        <span class="metric-label">Avg Latency</span>
                        <div class="metric-value">12ms</div>
                        <span class="trend-positive">3ms improvement</span>
                    </div>
                </div>

                <div class="glass-card fade-in-3">
                    <div class="metric">
                        <span class="metric-label">Packet Loss</span>
                        <div class="metric-value">0.02%</div>
                        <span class="badge badge-info">Normal</span>
                    </div>
                </div>

                <div class="glass-card fade-in-4">
                    <div class="metric">
                        <span class="metric-label">Bandwidth Utilization</span>
                        <div class="metric-value">62%</div>
                        <span class="trend-positive">8% from peak</span>
                    </div>
                </div>
            </div>

            <!-- Network Performance Chart -->
            <div class="charts-grid">
                <div class="chart-card">
                    <div class="chart-header">
                        <div class="chart-title">Network Performance</div>
                        <div class="chart-period">Last 24 Hours</div>
                    </div>
                    <div class="chart-container">
                        <canvas id="networkPerformanceChart"></canvas>
                    </div>
                </div>

                <!-- Connection Distribution -->
                <div class="chart-card">
                    <div class="chart-header">
                        <div class="chart-title">Connection Types</div>
                    </div>
                    <div class="revenue-stats">
                        <div class="revenue-item">
                            <div class="revenue-label">4G LTE</div>
                            <div class="revenue-value">245</div>
                        </div>
                        <div class="revenue-item">
                            <div class="revenue-label">WiFi 5G</div>
                            <div class="revenue-value">189</div>
                        </div>
                        <div class="revenue-item">
                            <div class="revenue-label">WiFi 2.4G</div>
                            <div class="revenue-value">156</div>
                        </div>
                        <div class="revenue-item">
                            <div class="revenue-label">Total Active</div>
                            <div class="revenue-value">590</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Network Issues Table -->
            <div class="table-section">
                <div class="table-header">
                    <div class="table-title">Active Network Issues</div>
                    <input type="text" class="table-search" placeholder="Search issues...">
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Issue ID</th>
                            <th>Type</th>
                            <th>Severity</th>
                            <th>Affected Devices</th>
                            <th>Status</th>
                            <th>Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#NW-2601</td>
                            <td>High Latency Spike</td>
                            <td><span class="badge badge-warning">Medium</span></td>
                            <td>12 devices</td>
                            <td><span class="badge badge-info">Investigating</span></td>
                            <td>15 minutes</td>
                        </tr>
                        <tr>
                            <td>#NW-2602</td>
                            <td>Packet Loss Detected</td>
                            <td><span class="badge badge-success">Low</span></td>
                            <td>3 devices</td>
                            <td><span class="badge badge-success">Resolved</span></td>
                            <td>8 minutes</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
```

---

## Advanced Analytics Page

**Purpose:** Deep-dive analytics for revenue trends, user segments, and forecasting.

```html
<div class="main-content">
    <div class="header">
        <h1 class="header-title">Advanced Analytics</h1>
        <div class="header-actions">
            <input type="date" class="input-field" style="width: 150px;" placeholder="Start Date">
            <input type="date" class="input-field" style="width: 150px;" placeholder="End Date">
            <button class="btn btn-secondary">📊 Export Report</button>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-4 gap-lg">
        <div class="glass-card fade-in-1">
            <div class="metric">
                <span class="metric-label">Conversion Rate</span>
                <div class="metric-value">3.2%</div>
                <span class="trend-positive">0.5% increase</span>
            </div>
        </div>
        <div class="glass-card fade-in-2">
            <div class="metric">
                <span class="metric-label">Customer LTV</span>
                <div class="metric-value">TZS 45K</div>
                <span class="trend-positive">12% higher</span>
            </div>
        </div>
        <div class="glass-card fade-in-3">
            <div class="metric">
                <span class="metric-label">Churn Rate</span>
                <div class="metric-value">2.1%</div>
                <span class="trend-negative">0.8% up</span>
            </div>
        </div>
        <div class="glass-card fade-in-4">
            <div class="metric">
                <span class="metric-label">Avg Session</span>
                <div class="metric-value">24m 13s</div>
                <span class="trend-positive">3m longer</span>
            </div>
        </div>
    </div>

    <!-- Multi-Chart Dashboard -->
    <div class="grid grid-3 gap-lg">
        <!-- Revenue Trend -->
        <div class="chart-card" style="grid-column: span 2;">
            <div class="chart-header">
                <div class="chart-title">Revenue Trend Analysis</div>
                <select class="chart-period">
                    <option>Monthly</option>
                    <option>Weekly</option>
                    <option>Daily</option>
                </select>
            </div>
            <div class="chart-container">
                <canvas id="revenueTrendChart"></canvas>
            </div>
        </div>

        <!-- Segment Distribution -->
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">Revenue Segment</div>
            </div>
            <div class="chart-container" style="height: 300px;">
                <canvas id="segmentPieChart"></canvas>
            </div>
        </div>

        <!-- Customer Segments -->
        <div class="chart-card fade-in">
            <div class="chart-header">
                <div class="chart-title">Customer Segments</div>
            </div>
            <div class="revenue-stats">
                <div class="revenue-item">
                    <div class="revenue-label">Premium</div>
                    <div class="revenue-value">245</div>
                </div>
                <div class="revenue-item">
                    <div class="revenue-label">Standard</div>
                    <div class="revenue-value">1,823</div>
                </div>
                <div class="revenue-item">
                    <div class="revenue-label">Basic</div>
                    <div class="revenue-value">4,156</div>
                </div>
            </div>
        </div>

        <!-- Device Types -->
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">Device Types</div>
            </div>
            <div class="chart-container" style="height: 300px;">
                <canvas id="deviceChart"></canvas>
            </div>
        </div>

        <!-- Geographic Distribution -->
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">Top Regions</div>
            </div>
            <div class="revenue-stats">
                <div class="revenue-item">
                    <div class="revenue-label">Dar es Salaam</div>
                    <div class="revenue-value">42%</div>
                </div>
                <div class="revenue-item">
                    <div class="revenue-label">Arusha</div>
                    <div class="revenue-value">28%</div>
                </div>
                <div class="revenue-item">
                    <div class="revenue-label">Other</div>
                    <div class="revenue-value">30%</div>
                </div>
            </div>
        </div>
    </div>
</div>
```

---

## User Management Modal

**Purpose:** Quick add/edit user interface with role selection and permissions.

```html
<!-- Modal Overlay -->
<div class="modal-overlay" onclick="closeModal()">
    <!-- Modal Card -->
    <div class="glass-card" style="max-width: 600px; width: 90%; margin: auto;">
        <div class="flex flex-between" style="margin-bottom: 24px;">
            <h2 class="text-primary" style="font-size: 24px;">Add New Admin User</h2>
            <button class="btn" style="background: none; border: none; color: var(--text-secondary);" 
                    onclick="closeModal()">✕</button>
        </div>

        <form class="flex flex-col gap-md">
            <!-- Personal Info -->
            <div style="border-bottom: 1px solid var(--border-color); padding-bottom: 16px;">
                <h3 class="text-secondary" style="margin-bottom: 16px;">Personal Information</h3>
                <input type="text" class="input-field" placeholder="Full Name" required>
                <input type="email" class="input-field" placeholder="Email Address" required 
                       style="margin-top: 12px;">
            </div>

            <!-- Account Settings -->
            <div style="border-bottom: 1px solid var(--border-color); padding-bottom: 16px;">
                <h3 class="text-secondary" style="margin-bottom: 16px;">Account Settings</h3>
                <select class="input-field">
                    <option>-- Select Role --</option>
                    <option>SuperAdmin</option>
                    <option>Admin</option>
                    <option>Manager</option>
                </select>
                <input type="password" class="input-field" placeholder="Temporary Password" 
                       style="margin-top: 12px;" required>
            </div>

            <!-- Permissions -->
            <div style="padding-bottom: 16px;">
                <h3 class="text-secondary" style="margin-bottom: 12px;">Permissions</h3>
                <label class="flex gap-md" style="margin-bottom: 8px;">
                    <input type="checkbox" checked>
                    <span class="text-secondary">View Dashboard</span>
                </label>
                <label class="flex gap-md" style="margin-bottom: 8px;">
                    <input type="checkbox" checked>
                    <span class="text-secondary">Manage Customers</span>
                </label>
                <label class="flex gap-md" style="margin-bottom: 8px;">
                    <input type="checkbox">
                    <span class="text-secondary">Manage Admins</span>
                </label>
            </div>

            <!-- Actions -->
            <div class="flex gap-md" style="margin-top: 24px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Create Admin</button>
                <button type="button" class="btn btn-secondary" style="flex: 1;" onclick="closeModal()">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    animation: fade-in 0.3s ease;
}
</style>
```

---

## System Alerts Panel

**Purpose:** Real-time system status, warnings, and notifications.

```html
<div class="glass-card" style="margin-bottom: 20px;">
    <div class="flex flex-between" style="margin-bottom: 16px;">
        <h3 class="text-primary">System Alerts</h3>
        <button class="btn btn-secondary" style="padding: 6px 12px;">Mark all as read</button>
    </div>

    <!-- Critical Alert -->
    <div style="background: rgba(255,107,107, 0.1); border-left: 4px solid #FF6B6B; 
                padding: 12px; border-radius: 8px; margin-bottom: 12px;">
        <div class="flex flex-between">
            <div>
                <div class="text-primary" style="font-weight: 600;">⚠️ High Memory Usage</div>
                <div class="text-tertiary" style="font-size: 12px; margin-top: 4px;">
                    Server memory at 89%. Recommended action: Restart database
                </div>
            </div>
            <span class="badge badge-danger">Critical</span>
        </div>
    </div>

    <!-- Warning Alert -->
    <div style="background: rgba(255,184,0, 0.1); border-left: 4px solid #FFB800; 
                padding: 12px; border-radius: 8px; margin-bottom: 12px;">
        <div class="flex flex-between">
            <div>
                <div class="text-primary" style="font-weight: 600;">⚡ Database Backup Failed</div>
                <div class="text-tertiary" style="font-size: 12px; margin-top: 4px;">
                    Last backup: 12 hours ago. Retry now to prevent data loss
                </div>
            </div>
            <span class="badge badge-warning">Warning</span>
        </div>
    </div>

    <!-- Info Alert -->
    <div style="background: rgba(0,217,255, 0.1); border-left: 4px solid #00D9FF; 
                padding: 12px; border-radius: 8px;">
        <div class="flex flex-between">
            <div>
                <div class="text-primary" style="font-weight: 600;">ℹ️ Maintenance Scheduled</div>
                <div class="text-tertiary" style="font-size: 12px; margin-top: 4px;">
                    System maintenance scheduled for Saturday 2:00 AM - 4:00 AM
                </div>
            </div>
            <span class="badge badge-info">Info</span>
        </div>
    </div>
</div>
```

---

## Revenue Forecasting Page

**Purpose:** Predictive analytics and revenue forecasting with confidence intervals.

```html
<div class="main-content">
    <div class="header">
        <h1 class="header-title">Revenue Forecast</h1>
        <div class="header-actions">
            <select class="input-field" style="width: 150px;">
                <option>3-Month Forecast</option>
                <option>6-Month Forecast</option>
                <option>12-Month Forecast</option>
            </select>
            <button class="btn btn-secondary">📈 Generate Report</button>
        </div>
    </div>

    <!-- Forecast Summary -->
    <div class="grid grid-3 gap-lg">
        <div class="glass-card fade-in-1">
            <div class="metric">
                <span class="metric-label">Projected Revenue (3M)</span>
                <div class="metric-value text-gradient">TZS 12.5M</div>
                <span class="trend-positive">28% vs. current</span>
            </div>
        </div>
        <div class="glass-card fade-in-2">
            <div class="metric">
                <span class="metric-label">Confidence Level</span>
                <div class="metric-value">89%</div>
                <div style="width: 100%; height: 4px; background: rgba(0,217,255,0.2); 
                           border-radius: 2px; margin-top: 8px;">
                    <div style="width: 89%; height: 100%; background: #00D9FF; 
                               border-radius: 2px;"></div>
                </div>
            </div>
        </div>
        <div class="glass-card fade-in-3">
            <div class="metric">
                <span class="metric-label">Growth Rate (avg)</span>
                <div class="metric-value">+14%</div>
                <span class="trend-positive">Month-over-month</span>
            </div>
        </div>
    </div>

    <!-- Forecast Chart with Confidence Bands -->
    <div class="chart-card">
        <div class="chart-header">
            <div class="chart-title">Revenue Forecast (Next 12 Months)</div>
            <div class="chart-period">Confidence: 95%</div>
        </div>
        <div class="chart-container" style="height: 350px;">
            <canvas id="forecastChart"></canvas>
        </div>
        <div class="text-tertiary" style="font-size: 12px; margin-top: 12px; padding-top: 12px; 
                                          border-top: 1px solid var(--border-color);">
            Shaded area represents 95% confidence interval. Based on last 24 months of data.
        </div>
    </div>
</div>
```

---

## Real-Time Activity Feed

**Purpose:** Live stream of all system activities and user actions.

```html
<div class="table-section">
    <div class="table-header">
        <div class="table-title">Real-Time Activity Feed</div>
        <div class="flex gap-md">
            <select class="input-field" style="width: 150px;">
                <option>All Activities</option>
                <option>User Actions</option>
                <option>System Events</option>
                <option>Errors</option>
            </select>
            <button class="btn btn-secondary" style="padding: 10px 16px;">
                <span class="pulse">●</span> Live
            </button>
        </div>
    </div>

    <div style="max-height: 500px; overflow-y: auto;">
        <!-- Activity Item -->
        <div style="padding: 16px; border-bottom: 1px solid var(--border-color); 
                    display: flex; gap: 12px; align-items: flex-start;">
            <div class="avatar sm" style="background: linear-gradient(135deg, #00D9FF, #00E5A0);">
                JD
            </div>
            <div style="flex: 1;">
                <div class="text-primary" style="font-weight: 600;">
                    John Doe purchased Premium Package
                </div>
                <div class="text-tertiary" style="font-size: 12px; margin-top: 4px;">
                    2 seconds ago • $45.00 • Transaction ID: #TRX-89234
                </div>
            </div>
            <span class="badge badge-success">Completed</span>
        </div>

        <!-- Activity Item -->
        <div style="padding: 16px; border-bottom: 1px solid var(--border-color); 
                    display: flex; gap: 12px; align-items: flex-start;">
            <div class="avatar sm" style="background: linear-gradient(135deg, #FFB800, #FF9800);">
                MJ
            </div>
            <div style="flex: 1;">
                <div class="text-primary" style="font-weight: 600;">
                    System alert: Memory usage spike detected
                </div>
                <div class="text-tertiary" style="font-size: 12px; margin-top: 4px;">
                    1 minute ago • Server-01 • Memory: 87%
                </div>
            </div>
            <span class="badge badge-warning">Alert</span>
        </div>

        <!-- Activity Item -->
        <div style="padding: 16px; border-bottom: 1px solid var(--border-color); 
                    display: flex; gap: 12px; align-items: flex-start;">
            <div class="avatar sm" style="background: linear-gradient(135deg, #00E5A0, #00D9FF);">
                AS
            </div>
            <div style="flex: 1;">
                <div class="text-primary" style="font-weight: 600;">
                    Admin Sarah updated package pricing
                </div>
                <div class="text-tertiary" style="font-size: 12px; margin-top: 4px;">
                    3 minutes ago • Standard Package • +5% increase
                </div>
            </div>
            <span class="badge badge-info">Modified</span>
        </div>
    </div>
</div>
```

---

## 🎨 Component Usage Summary

| Component | File | Usage |
|-----------|------|-------|
| Glass Card | `COMPONENT_LIBRARY.css` | `.glass-card` |
| Buttons | `COMPONENT_LIBRARY.css` | `.btn .btn-primary .btn-secondary` |
| Badges | `COMPONENT_LIBRARY.css` | `.badge .badge-success .badge-warning` |
| Metrics | `COMPONENT_LIBRARY.css` | `.metric .metric-label .metric-value` |
| Avatars | `COMPONENT_LIBRARY.css` | `.avatar .avatar.sm .avatar.lg` |
| Animations | `COMPONENT_LIBRARY.css` | `.pulse .fade-in .fade-in-1` |
| Grid Layout | `COMPONENT_LIBRARY.css` | `.grid .grid-2 .grid-3 .grid-4` |

---

**Version:** 1.0  
**Last Updated:** January 14, 2026  
**All templates are production-ready and follow the design system specifications.**
