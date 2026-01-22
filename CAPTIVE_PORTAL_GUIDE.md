# Captive Portal Implementation Guide

## Overview

The Captive Portal system has been implemented for the ChapChap Internet WiFi hotspot. When users connect to the WiFi network, they are presented with a login page that displays available packages and requires them to:

1. Enter their phone number
2. Select a package
3. Upon authentication, they gain internet access and see a success page with session details

## Features

### 1. **Login Portal** (`/portal`)
- Beautiful, responsive login interface
- Displays all available packages
- Phone number validation (Tanzanian phone numbers)
- Package details with:
  - Package name and description
  - Duration (in minutes or custom label)
  - Speed (Mbps or custom label)
  - Price (in TZS)
  - Popular badge for featured packages

### 2. **Authentication** (`/portal/authenticate`)
- Validates phone number format (Tanzanian numbers)
- Validates package selection
- Creates/updates customer record
- Generates transaction for package purchase
- Stores hotspot session in Laravel session

### 3. **Success Page** (`/portal/success`)
- Displays connection details
- Shows session expiration countdown timer
- Real-time session validation
- Package information summary
- Quick disconnect button
- Tips for users

### 4. **Session Management**
- Session stored in `hotspot_customer` session key
- Automatic expiration tracking based on package duration
- Session includes:
  - Phone number
  - Package ID
  - Transaction ID
  - MAC address
  - Connected timestamp
  - Expiration time

### 5. **Status Check** (`/portal/check-status`)
- JSON API endpoint for checking active sessions
- Returns authentication status
- Validates session expiration
- Used by success page for periodic updates

### 6. **Disconnect** (`/portal/disconnect`)
- Ends user session
- Clears hotspot customer data
- Redirects to login page

## File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── CaptivePortalController.php    # Main portal logic
│   └── Middleware/
│       └── CheckPortalAuthentication.php   # Session validation
│
resources/
└── views/
    └── portal/
        ├── login.blade.php                # Login & package selection
        └── success.blade.php              # Session success page

routes/
└── web.php                                # Portal routes
```

## Routes

All portal routes are available at `/portal`:

```php
GET  /portal                   # Show login form
POST /portal/authenticate      # Handle authentication
GET  /portal/success           # Show success page
POST /portal/disconnect        # End session
GET  /portal/check-status      # Check session status (JSON)
```

## Usage

### For Users

1. Connect to the WiFi network
2. Open a web browser (any URL will redirect to the portal)
3. Enter phone number
4. Select desired package
5. Click "Connect Now"
6. Upon success, click "Browse Internet" or close the tab to continue

### For Administrators

#### Add/Edit Packages in Admin Panel

Packages should have the following fields configured:

- **name**: Package name (e.g., "Standard 1 Hour")
- **description**: Package description
- **price**: Price in TZS
- **duration_minutes**: Session duration in minutes
- **duration_label**: Human-readable duration (e.g., "1 Hour")
- **speed_mbps**: Connection speed
- **speed_label**: Human-readable speed (e.g., "10 Mbps")
- **is_popular**: Boolean to mark as popular/featured
- **active**: Boolean to enable/disable package
- **status**: Package status ("active", "inactive")

#### Monitor Connections

Track all hotspot connections through the admin dashboard at `/admin/hotspot`.

## Database Schema Requirements

### Packages Table
```sql
- id (Primary Key)
- name (String)
- description (Text, nullable)
- price (Decimal)
- duration_minutes (Integer)
- duration_label (String, nullable)
- speed_mbps (Integer, nullable)
- speed_label (String, nullable)
- is_popular (Boolean)
- active (Boolean)
- status (String)
- created_by (Foreign Key to admins)
- created_at, updated_at, deleted_at (Timestamps)
```

### Customers Table
```sql
- id (Primary Key)
- phone_number (String, unique)
- mac_address (String, nullable)
- created_at, updated_at (Timestamps)
```

### Transactions Table
```sql
- id (Primary Key)
- phone (String)
- package_id (Foreign Key)
- user_id (Foreign Key, nullable)
- amount (Decimal)
- status (String)
- voucher_code (String, nullable)
- external_reference (String, nullable)
- created_at, updated_at (Timestamps)
```

## Validation Rules

### Phone Number
- Format: Tanzanian phone numbers
- Accepts: `0XX XXX XXXX` or `+255XX XXX XXXX`
- Regex: `^(\+?255|0)?[67]\d{8}$`

### Package Selection
- Must be an existing package ID
- Package must be active
- Package status must be "active"

## Frontend Features

### Responsive Design
- Mobile-first design
- Works on all devices
- Touch-friendly interface

### Package Selection
- Visual package cards
- Radio button selection
- Quick info display
- Popular package highlighting

### Session Countdown
- Real-time countdown timer on success page
- Changes color when time is running out (< 5 minutes)
- Automatic redirect on expiration
- Displays in HH:MM:SS format

### Error Handling
- Validation error display
- User-friendly error messages
- Form input preservation on errors

## Customization

### Styling

To customize colors, modify the CSS in:
- [resources/views/portal/login.blade.php](resources/views/portal/login.blade.php#L17) - Main gradient colors
- [resources/views/portal/success.blade.php](resources/views/portal/success.blade.php#L18) - Success page colors

Main color palette:
- Primary: `#667eea` (Purple-blue)
- Secondary: `#764ba2` (Purple)
- Success: `#28a745` (Green)

### Text & Labels

Edit text in the blade templates to change:
- Page titles and headings
- Button labels
- Help text
- Validation messages

### Session Duration

Duration is controlled by the package configuration:
- Set `duration_minutes` in package settings
- Session expires automatically based on this value

## API Endpoints

### Check Status
```
GET /portal/check-status

Response:
{
    "authenticated": true|false,
    "phone": "0XX XXX XXXX",
    "package_id": 1,
    "expires_at": "2024-01-14T10:30:00",
    "time_remaining": 3600,
    "message": "Status message"
}
```

## Security Considerations

1. **Session Security**
   - Sessions stored server-side
   - MAC address tracking available
   - Automatic expiration

2. **Input Validation**
   - Phone number format validation
   - Package existence verification
   - CSRF token protection

3. **Rate Limiting**
   - Consider implementing rate limiting on authentication endpoint
   - Prevent brute force attempts

4. **Data Protection**
   - Phone numbers stored for transaction history
   - Customer data linked to transactions
   - Optional MAC address tracking

## Troubleshooting

### User Can't See Portal

1. Check if portal routes are registered in `web.php`
2. Verify web server is running
3. Ensure `.env` is configured correctly
4. Check DNS/network configuration

### Packages Not Displaying

1. Verify packages exist in database with `active = true`
2. Check package `status = 'active'`
3. View admin panel to manage packages

### Session Expires Too Quickly

1. Check package `duration_minutes` setting
2. Verify system time is correct
3. Check Laravel configuration for session timeout

### Phone Number Validation Fails

1. Ensure number format is correct (Tanzanian)
2. Valid formats: `0XX XXX XXXX` or `+255XX XXX XXXX`
3. Check regex pattern in validation

## Future Enhancements

Potential improvements:

1. **Payment Integration**
   - Add real payment processing
   - Mobile money integration (M-Pesa, Vodacom)
   - PayPal/Stripe support

2. **Advanced Features**
   - Data usage tracking
   - Bandwidth limiting
   - Priority queuing

3. **Analytics**
   - Connection statistics
   - Peak usage times
   - Revenue reports

4. **User Features**
   - Login history
   - Subscription renewal
   - Package upgrades
   - Referral program

5. **Admin Features**
   - Advanced reporting
   - Bulk package management
   - Custom portal branding
   - White-label support

## Support

For issues or questions:
1. Check the troubleshooting section
2. Review controller logic in `CaptivePortalController.php`
3. Check Laravel logs in `storage/logs/`
4. Review validation rules and error messages
