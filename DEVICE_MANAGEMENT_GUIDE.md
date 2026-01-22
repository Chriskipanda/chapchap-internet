# Device Management System - Complete Implementation Guide

## Overview

The ChapChap WiFi Admin System now includes comprehensive device management and MAC address tracking. When customers purchase hotspot packages, their device information and MAC addresses are collected and stored, allowing admins and managers to comprehensively manage and control device access.

## Architecture

### Database Schema

#### Devices Table
```sql
CREATE TABLE devices (
    id - Primary key
    customer_id - Foreign key to customers
    mac_address - Unique device identifier
    device_name - e.g., "iPhone 13", "Samsung Galaxy S21"
    device_type - smartphone, laptop, tablet, desktop
    os_type - iOS, Android, Windows, macOS
    os_version - Version string
    brand - Apple, Samsung, etc.
    model - Device model
    user_agent - Browser/app user agent
    ip_address - Last known IP address
    status - active, blocked, revoked, inactive
    block_reason - Reason for blocking/revocation
    last_connected_at - Timestamp
    blocked_at - Timestamp
    blocked_by - Foreign key to admins (who blocked it)
    connection_count - Total connections made
    metadata - JSON field for additional info
    created_at, updated_at, deleted_at
)
```

#### Transactions Table (Enhanced)
```sql
ALTER TABLE transactions ADD:
    device_id - Foreign key to devices
    mac_address - MAC address at time of transaction (backup)
```

### Key Models

#### Device Model (`app/Models/Device.php`)
- Relationships:
  - `customer()` - Belongs to Customer
  - `blockedByAdmin()` - Belongs to Admin
  - `transactions()` - Has many Transactions
- Methods:
  - `isActive()` - Check if device is active
  - `block($reason, $blockedBy)` - Block device
  - `revoke($reason, $revokedBy)` - Revoke access
  - `unblock()` - Reactivate device

#### Transaction Model (Enhanced)
- New relationship: `device()` - Belongs to Device
- New fields: `device_id`, `mac_address`

#### Customer Model (Enhanced)
- New relationship: `devices()` - Has many Devices

## Routes

All device routes are protected and available under `/admin/devices`:

```
GET     /admin/devices                    - List all devices (index)
GET     /admin/devices/{id}               - View device details (show)
POST    /admin/devices/{id}/block         - Block a device
POST    /admin/devices/{id}/revoke        - Revoke device access
POST    /admin/devices/{id}/unblock       - Unblock a device
DELETE  /admin/devices/{id}               - Delete a device
POST    /admin/devices/bulk/block         - Bulk block devices
POST    /admin/devices/bulk/unblock       - Bulk unblock devices
```

## Features

### 1. Device Management Page (`/admin/devices`)

**View**: Modern card grid layout with:
- Device icon (based on type)
- Device name and MAC address
- Status badge (active/blocked/revoked/inactive)
- Device specs (brand, model, OS)
- Network info (last IP, connection count)
- Customer association
- Block reason (if blocked)
- Action buttons (View, Block/Unblock)

**Search & Filter**:
- Search by MAC address, device name, or phone number
- Filter by device status
- Pagination (15 items per page)

**Actions**:
- View device details
- Block device (with reason)
- Unblock device
- Delete device
- Bulk operations

### 2. Device Details Page (`/admin/devices/{id}`)

Comprehensive view showing:
- Device specifications (brand, model, type, OS)
- Connection information (last IP, total connections)
- Customer details (phone, MAC, registration date)
- Status and timeline info
- Associated transactions
- Block history and reason
- Action buttons (Block, Revoke, Unblock, Delete)

### 3. Customers Page (Enhanced)

Updated table with device information:
- Phone number
- Primary MAC address
- Device count (active/total)
- Last connected device OS
- "View Devices" link to filter devices by customer

### 4. Transactions Page (Enhanced)

Updated table with device tracking:
- Transaction ID
- Phone number
- Device MAC address (from device or backup field)
- Link to view device details
- Amount
- Status
- Date

## Admin Actions & Audit Trail

All admin actions are logged in the `audit_trails` table:

### Device Blocking
```
Action: device_blocked
Model: Device
Data: status=blocked, reason=provided_reason
```

### Device Revocation
```
Action: device_revoked
Model: Device
Data: status=revoked, reason=provided_reason
```

### Device Unblocking
```
Action: device_unblocked
Model: Device
Data: status=active
```

### Device Deletion
```
Action: device_deleted
Model: Device
Data: old_mac_address=stored_mac
```

## Implementation Flow

### 1. When Customer Pays for Hotspot

The transaction flow should:
1. Record transaction in `transactions` table
2. Capture device information (MAC, device name, OS, brand, model)
3. Create/update Device record with:
   - MAC address
   - Device type/specs
   - Customer ID
   - Status: `active`
4. Link transaction to device via `device_id`

**Example Code** (to be added to payment controller):
```php
// After successful payment
$device = Device::updateOrCreate(
    ['mac_address' => $request->mac_address],
    [
        'customer_id' => $customer->id,
        'device_name' => $request->device_name,
        'device_type' => $request->device_type,
        'brand' => $request->brand,
        'model' => $request->model,
        'os_type' => $request->os_type,
        'os_version' => $request->os_version,
        'user_agent' => $request->header('User-Agent'),
        'ip_address' => $request->ip(),
        'status' => 'active',
        'connection_count' => ($device->connection_count ?? 0) + 1,
        'last_connected_at' => now(),
    ]
);

$transaction->update([
    'device_id' => $device->id,
    'mac_address' => $device->mac_address,
]);
```

### 2. Admin/Manager Access Control

Admins and managers can:
- **View all devices** and their status
- **View customers** and see their associated devices
- **View transactions** with MAC address information
- **Block devices** - Prevent specific MAC address from accessing hotspot
- **Revoke access** - Permanently disable device access
- **Unblock devices** - Restore access to previously blocked device
- **Delete devices** - Remove device record entirely
- **Bulk operations** - Block/unblock multiple devices at once
- **View history** - See who blocked device and when

### 3. Access Control Implementation (Future)

When customer attempts to connect to WiFi:
1. Hotspot portal captures MAC address
2. Portal checks Device status in database
3. If status = `blocked` or `revoked`:
   - Display "Device blocked" message
   - Deny internet access
4. If status = `active`:
   - Allow internet access
   - Update `last_connected_at` and `connection_count`

## API Endpoints (To be implemented)

### Collect Device Info
```
POST /api/devices/register
Body: {
    mac_address: string,
    device_name: string,
    device_type: string,
    brand: string,
    model: string,
    os_type: string,
    os_version: string
}
```

### Check Device Status
```
GET /api/devices/{mac_address}/status
Response: {
    status: "active|blocked|revoked|inactive",
    allowed: boolean
}
```

### Record Connection
```
POST /api/devices/{id}/connect
```

## UI/UX Features

### Status Badges
- **Active** - Green badge, full access
- **Blocked** - Red badge, access denied
- **Revoked** - Orange badge, permanent denial
- **Inactive** - Gray badge, no recent activity

### Device Icons
- 📱 Smartphone
- 💻 Laptop
- 📱 Tablet
- 🖥️ Desktop/Other

### Color Scheme
- Electric Blue (#6D28D9) - Primary actions, links
- Red (#EF4444) - Blocking, danger actions
- Orange (#F97316) - Revocation, warnings
- Green (#22C55E) - Active status, unblocking

## Security Considerations

1. **Soft Deletes** - Devices are soft-deleted to maintain audit trail
2. **Audit Trail** - All actions logged with admin ID, IP, timestamp
3. **Role-Based Access** - Device management visible to Admin/Manager roles
4. **Block Reason** - Admin must provide reason when blocking device
5. **Immutable Logs** - Audit trail entries cannot be modified
6. **MAC Backup** - MAC address stored both in Device and Transaction for recovery

## Files Modified/Created

### Created Files
- `app/Models/Device.php` - Device model with relationships
- `app/Http/Controllers/Admin/DeviceController.php` - Device management controller
- `resources/views/admin/devices/index.blade.php` - Devices list page
- `resources/views/admin/devices/show.blade.php` - Device details page
- `database/migrations/2026_01_15_082310_create_devices_table.php` - Devices table
- `database/migrations/2026_01_15_082559_add_device_fields_to_transactions_table.php` - Transaction fields

### Modified Files
- `app/Models/Transaction.php` - Added device relationship and fields
- `app/Models/Customer.php` - Added devices relationship
- `resources/views/admin/customers.blade.php` - Enhanced with device info
- `resources/views/admin/transactions.blade.php` - Enhanced with MAC display
- `resources/views/layouts/admin.blade.php` - Added Devices menu item
- `routes/admin.php` - Added device routes

## Testing Checklist

- [ ] Create test customer
- [ ] Create test device record
- [ ] View devices page
- [ ] View device details
- [ ] Block device with reason
- [ ] Unblock device
- [ ] Verify customers page shows device count
- [ ] Verify transactions page shows MAC address
- [ ] Check audit trail logs device actions
- [ ] Test search functionality
- [ ] Test filter by status
- [ ] Test bulk operations

## Next Steps

1. **Integrate with Payment Flow** - Capture device info during purchase
2. **Implement WiFi Portal** - Add MAC check in captive portal
3. **API Endpoints** - Create endpoints for device status checking
4. **Notifications** - Alert admin when suspicious activity detected
5. **Device Whitelist** - Allow per-customer device management
6. **Analytics** - Track device usage patterns and statistics

## Support

For questions or issues with the device management system, refer to:
- Device Controller: `app/Http/Controllers/Admin/DeviceController.php`
- Device Model: `app/Models/Device.php`
- Admin Routes: `routes/admin.php`
- Admin Layout: `resources/views/layouts/admin.blade.php`
