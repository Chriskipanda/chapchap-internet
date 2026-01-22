# 🎯 Device Management System - Quick Reference

## Access Points

| Page | URL | Description |
|------|-----|-------------|
| Devices List | `/admin/devices` | View all devices, search, filter, manage |
| Device Details | `/admin/devices/{id}` | Full device info, transaction history, actions |
| Customers | `/admin/customers` | Shows device count per customer |
| Transactions | `/admin/transactions` | Shows MAC address for each transaction |

## Key Files

### Models
- `app/Models/Device.php` - Device model with all methods
- `app/Models/Transaction.php` - Enhanced with device relationship
- `app/Models/Customer.php` - Enhanced with devices relationship

### Controller
- `app/Http/Controllers/Admin/DeviceController.php` - Device management logic

### Views
- `resources/views/admin/devices/index.blade.php` - Devices list
- `resources/views/admin/devices/show.blade.php` - Device details
- `resources/views/layouts/admin.blade.php` - Sidebar menu

### Routes
- `routes/admin.php` - Device routes (`/admin/devices/*`)

## Routes API

```
GET     /admin/devices                    List all devices
GET     /admin/devices/{id}               View device details
POST    /admin/devices/{id}/block         Block device (requires reason)
POST    /admin/devices/{id}/revoke        Revoke access (requires reason)
POST    /admin/devices/{id}/unblock       Unblock device
DELETE  /admin/devices/{id}               Delete device
POST    /admin/devices/bulk/block         Bulk block (requires reason)
POST    /admin/devices/bulk/unblock       Bulk unblock
```

## Device Status Values

| Status | Meaning | Action |
|--------|---------|--------|
| `active` | Device can use WiFi | Can block/revoke |
| `blocked` | Device cannot use WiFi | Can unblock |
| `revoked` | Device permanently blocked | Cannot unblock |
| `inactive` | Device no longer used | N/A |

## Admin Actions

### Block a Device
```
Reason: Required field
Effect: Device cannot access WiFi
Audit: Logged with admin ID, timestamp, reason
Reversible: Yes (can unblock)
```

### Revoke Access
```
Reason: Required field
Effect: Device permanently blocked
Audit: Logged with admin ID, timestamp, reason
Reversible: No
```

### Unblock Device
```
Confirmation: Yes
Effect: Device status changes to active
Audit: Logged with admin ID, timestamp
```

### Delete Device
```
Confirmation: Yes
Effect: Device soft-deleted (audit trail preserved)
Audit: Logged with old values
```

## Database Tables

### `devices`
- Fields: id, customer_id, mac_address, device_name, device_type, os_type, os_version, brand, model, user_agent, ip_address, status, block_reason, last_connected_at, blocked_at, blocked_by, connection_count, metadata, timestamps
- Unique: mac_address
- Indexes: mac_address, customer_id, status, created_at
- Soft Deletes: Yes

### `transactions` (enhanced)
- New Fields: device_id, mac_address
- Relationship: belongs to Device

### `audit_trails`
- Logs all device management actions
- Includes: admin_id, action, model_type, model_id, old_values, new_values, ip_address, reason

## Integration Points

### Payment Flow
```
Customer pays → Capture device info → Create/Update Device 
→ Create Transaction → Link device to transaction
```

### WiFi Portal
```
Customer connects → Check MAC address → Query Device status 
→ Grant/Deny access → Update last_connected_at
```

## UI Features

### Devices Page
- **Search**: By MAC, device name, phone number
- **Filter**: By status (active, blocked, revoked, inactive)
- **Cards**: Modern glassmorphism with device info
- **Status Badges**: Color-coded (green/red/orange/gray)
- **Icons**: 📱 smartphone, 💻 laptop, 📱 tablet, 🖥️ other
- **Actions**: View, Block, Unblock buttons
- **Pagination**: 15 items per page
- **Empty State**: Helpful messaging when no devices

### Device Details Page
- **Specs Card**: Brand, model, OS, type
- **Connection Card**: Last IP, connection count, last connected
- **Customer Card**: Phone, MAC, registration date
- **Status Card**: Current status, created/updated timestamps
- **Transactions Table**: All payments made with this device
- **Block Reason**: Display if device is blocked/revoked
- **Actions**: Block, Revoke, Unblock, Delete buttons

### Customers Page
- **MAC Address**: Primary MAC for customer
- **Device Count**: Active/total device count
- **Last Device**: Last connected device OS
- **View Devices**: Link to filter devices by customer

### Transactions Page
- **MAC Address**: Device MAC at time of transaction
- **Device Link**: Click to view device details
- **Backup MAC**: Stored for transaction history

## Code Examples

### Create Device During Payment
```php
$device = Device::updateOrCreate(
    ['mac_address' => $request->mac_address],
    [
        'customer_id' => $customer->id,
        'device_name' => $request->device_name,
        'device_type' => $request->device_type,
        'status' => 'active',
        'ip_address' => $request->ip(),
    ]
);

$transaction->update(['device_id' => $device->id]);
```

### Check Device Status (Portal)
```php
$device = Device::where('mac_address', $mac)->first();

if ($device && $device->status === 'blocked') {
    return view('portal.blocked', ['reason' => $device->block_reason]);
}

if ($device && $device->status === 'active') {
    // Grant access
}
```

### Block a Device (Admin)
```php
$device->block('Suspicious activity', auth('admin')->id());
```

### Unblock a Device (Admin)
```php
$device->unblock();
```

## Testing Checklist

- [ ] View devices page at `/admin/devices`
- [ ] Search by MAC address
- [ ] Filter by status
- [ ] Click device to view details
- [ ] View customers page - see device count
- [ ] View transactions page - see MAC addresses
- [ ] Check sidebar shows "Devices" menu
- [ ] Verify responsive on mobile (1 column)
- [ ] Check pagination works
- [ ] Verify empty state displays

## Common Tasks

### Find Device by MAC
```php
$device = Device::where('mac_address', $mac)->first();
```

### Get Customer's Devices
```php
$devices = $customer->devices;
$activeDevices = $customer->devices()->where('status', 'active')->get();
```

### Get Device's Transactions
```php
$transactions = $device->transactions;
```

### Check if Device is Blocked
```php
$isBlocked = $device->status === 'blocked' || $device->status === 'revoked';
```

### Update Device Connection
```php
$device->update([
    'connection_count' => $device->connection_count + 1,
    'last_connected_at' => now(),
    'ip_address' => $request->ip(),
]);
```

## Permissions

All device management pages require:
- Authentication as Admin or Manager
- Can access routes starting with `/admin/devices`
- SuperAdmin has full access
- Admin/Manager have full access

## Future Enhancements

- Device whitelist per customer
- Usage analytics and charts
- Suspicious activity alerts
- Device limit enforcement
- Geographic verification
- API rate limiting
- Bulk import devices
- Device usage reports

---

**Quick Start:** Visit `/admin/devices` to see the device management interface!
