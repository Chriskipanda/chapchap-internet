# ChapChap Billing System - Admin Management System

## Overview

This is a comprehensive admin authentication and monitoring system for the ChapChap hotspot billing platform. It allows admins to register, login, and monitor all business activities including customer management, transaction tracking, and activity logging.

## Features

### 1. Admin Authentication
- **Registration**: SuperAdmins can register new admins with different roles
- **Login**: Secure login with email and password using Laravel Sanctum
- **Logout**: Secure logout with token revocation
- **Current Admin Info**: Retrieve current logged-in admin details

### 2. Role-Based Access Control
Three admin roles with different permissions:
- **SuperAdmin**: Full access to all features including admin management
- **Admin**: Access to most features except admin management
- **Manager**: Limited access to view and manage customers/transactions

### 3. Activity Tracking
- **Comprehensive Activity Logs**: Track all admin and customer actions
- **Polymorphic Logging**: Log activities from both admins and customers
- **Activity Filtering**: Filter by action, status, actor type, and date range
- **Activity Export**: Export activity logs as CSV

### 4. Dashboard & Analytics
- **Overview Statistics**: Real-time business metrics
- **Revenue Statistics**: Daily/monthly revenue tracking
- **Transaction Statistics**: Transaction success rates and trends
- **Customer Growth**: New customer acquisition trends
- **Top Customers**: Identify best-paying customers

### 5. Customer Management
- **Customer List**: View all customers with search and filtering
- **Customer Details**: Detailed customer profile with transaction history
- **Customer Analytics**: Analyze customer behavior and spending patterns
- **Customer Export**: Export customer list as CSV

### 6. Transaction Management
- **Transaction List**: View all transactions with comprehensive filtering
- **Transaction Details**: Detailed transaction information
- **Transaction Statistics**: Success rates, revenue trends
- **Transaction Status Update**: Update transaction status (paid, pending, failed)
- **Transaction Export**: Export transaction data as CSV

### 7. Audit Trail & Security
- **Immutable Audit Logs**: Permanent record of all important actions
- **Login History**: Track admin login attempts and activity
- **Admin Session Management**: Monitor active admin sessions
- **Security Events**: Log all security-related actions

### 8. Admin Management (SuperAdmin Only)
- **Create Admins**: Register new admin accounts
- **Update Admins**: Modify admin details and permissions
- **Suspend/Activate**: Control admin account status
- **Change Password**: Update admin passwords
- **View Admin Details**: See admin information and activity
- **Login History**: View admin login records

## Database Schema

### Tables Created

1. **admins** - Admin user accounts
2. **activity_logs** - Polymorphic activity logging
3. **admin_sessions** - Admin session management
4. **admin_notifications** - Admin notifications
5. **business_statistics** - Cached business metrics
6. **audit_trails** - Immutable audit records

## API Endpoints

### Authentication Routes

```
POST   /api/admin/login              - Admin login
POST   /api/admin/register           - Register new admin (SuperAdmin only)
POST   /api/admin/logout             - Admin logout (authenticated)
GET    /api/admin/me                 - Get current admin info (authenticated)
```

### Dashboard Routes

```
GET    /api/admin/dashboard/overview        - Get overview statistics
GET    /api/admin/dashboard/revenue         - Get revenue statistics
GET    /api/admin/dashboard/transactions    - Get transaction statistics
GET    /api/admin/dashboard/customers       - Get customer growth data
GET    /api/admin/dashboard/top-customers   - Get top customers
```

### Activity Log Routes

```
GET    /api/admin/activities              - Get all activities with filtering
GET    /api/admin/activities/summary      - Get activity summary
GET    /api/admin/activities/actor        - Get activities for specific actor
GET    /api/admin/activities/{id}         - Get activity details
GET    /api/admin/activities/export       - Export activities as CSV
```

### Customer Routes

```
GET    /api/admin/customers                   - List all customers
GET    /api/admin/customers/search            - Search customers
GET    /api/admin/customers/analytics         - Get customer analytics
GET    /api/admin/customers/export            - Export customers as CSV
GET    /api/admin/customers/{id}              - Get customer details
```

### Transaction Routes

```
GET    /api/admin/transactions              - List all transactions
GET    /api/admin/transactions/stats        - Get transaction statistics
GET    /api/admin/transactions/by-phone     - Get transactions for phone
GET    /api/admin/transactions/export       - Export transactions as CSV
GET    /api/admin/transactions/{id}         - Get transaction details
PATCH  /api/admin/transactions/{id}/status  - Update transaction status
```

### Admin Management Routes (SuperAdmin Only)

```
GET    /api/admin/admins                        - List all admins
POST   /api/admin/admins                        - Create new admin
GET    /api/admin/admins/{id}                   - Get admin details
PUT    /api/admin/admins/{id}                   - Update admin
POST   /api/admin/admins/{id}/change-password   - Change admin password
POST   /api/admin/admins/{id}/suspend           - Suspend admin
POST   /api/admin/admins/{id}/activate          - Activate admin
GET    /api/admin/admins/{id}/login-history    - Get admin login history
```

## Setup Instructions

### 1. Run Migrations

```bash
php artisan migrate
```

This will create all necessary tables for the admin system.

### 2. Seed Admin Accounts

```bash
php artisan db:seed --class=AdminSeeder
```

This creates two default admin accounts:
- **SuperAdmin**: `admin@chapchap.local` / `password123`
- **Manager**: `manager@chapchap.local` / `password123`

⚠️ **IMPORTANT**: Change default passwords in production!

### 3. Update Middleware (if needed)

The middleware is automatically configured in the routes. Make sure `app/Http/Middleware/AdminOnly.php` and `app/Http/Middleware/SuperAdminOnly.php` are properly registered in `app/Http/Kernel.php` (for non-API routes):

```php
protected $middlewareAliases = [
    // ... other middleware
    'admin' => \App\Http\Middleware\AdminOnly::class,
    'superadmin' => \App\Http\Middleware\SuperAdminOnly::class,
];
```

For API routes, the middleware is applied directly in routes using `middleware(['auth:sanctum', 'superadmin'])`.

## Usage Examples

### Login

```bash
POST /api/admin/login
Content-Type: application/json

{
    "email": "admin@chapchap.local",
    "password": "password123"
}

Response:
{
    "message": "Login successful",
    "token": "1|3QzD9x...",
    "admin": {
        "id": 1,
        "name": "ChapChap Admin",
        "email": "admin@chapchap.local",
        "role": "superadmin",
        "phone": "+254712345678",
        "status": "active",
        "last_login_at": null,
        "permissions": [...]
    }
}
```

### Get Dashboard Overview

```bash
GET /api/admin/dashboard/overview
Authorization: Bearer {token}

Response:
{
    "overview": {
        "total_customers": 150,
        "active_customers": 120,
        "new_customers_today": 5,
        "total_transactions": 500,
        "successful_transactions": 485,
        "pending_transactions": 10,
        "failed_transactions": 5,
        "total_revenue": 50000,
        "daily_revenue": 2500,
        "success_rate": 97.0
    }
}
```

### Get Customer Details

```bash
GET /api/admin/customers/1
Authorization: Bearer {token}

Response:
{
    "customer": {
        "id": 1,
        "phone_number": "+254712345678",
        "mac_address": "00:11:22:33:44:55",
        "created_at": "2026-01-10T10:30:00Z"
    },
    "statistics": {
        "total_transactions": 25,
        "successful_transactions": 24,
        "total_spent": 5000,
        "pending_transactions": 0,
        "failed_transactions": 1
    },
    "recent_transactions": [...]
}
```

### List Transactions with Filtering

```bash
GET /api/admin/transactions?status=paid&start_date=2026-01-01&end_date=2026-01-31&per_page=20
Authorization: Bearer {token}

Response:
{
    "transactions": {
        "data": [...],
        "current_page": 1,
        "per_page": 20,
        "total": 150,
        "last_page": 8
    }
}
```

## Models

### Admin
Represents an admin user with roles and permissions.

**Attributes:**
- `id` - Primary key
- `name` - Admin name
- `email` - Email address (unique)
- `phone` - Phone number (optional)
- `password` - Hashed password
- `role` - superadmin, admin, or manager
- `status` - active, inactive, or suspended
- `permissions` - JSON array of permissions
- `last_login_at` - Last login timestamp
- `last_login_ip` - Last login IP address

**Methods:**
- `hasPermission(string $permission): bool` - Check if admin has permission
- `hasAnyPermission(array $permissions): bool` - Check if admin has any permission
- `isActive(): bool` - Check if admin is active
- `updateLastLogin(string $ipAddress): void` - Update last login info
- `getUnreadNotificationsCount(): int` - Get unread notifications count

### ActivityLog
Polymorphic model for logging activities from both admins and customers.

**Attributes:**
- `id` - Primary key
- `actor_id` - ID of the actor (admin or customer)
- `actor_type` - Type of actor (Admin or Customer)
- `action` - Action type (login, payment, etc.)
- `entity_type` - Type of entity affected
- `entity_id` - ID of affected entity
- `changes` - JSON of old and new values
- `description` - Human-readable description
- `ip_address` - IP address of the action
- `user_agent` - User agent string
- `status` - success, failed, or warning

### AuditTrail
Immutable audit trail for important security events.

**Attributes:**
- `id` - Primary key
- `admin_id` - ID of the admin performing the action
- `action` - Action type
- `model_type` - Type of model affected
- `model_id` - ID of affected model
- `old_values` - JSON of old values
- `new_values` - JSON of new values
- `ip_address` - IP address
- `status` - success or failed
- `reason` - Reason for the action

### BusinessStatistic
Cached daily business statistics.

**Attributes:**
- `id` - Primary key
- `date` - Date of statistics
- `total_customers` - Total customer count
- `active_customers` - Active customers
- `total_transactions` - Total transactions
- `successful_transactions` - Successful transactions
- `total_revenue` - Total revenue for the day
- `average_transaction_value` - Average transaction value
- `daily_revenue` - Daily revenue
- `new_customers` - New customers added

## Security Considerations

1. **Password Security**: Passwords are hashed using Laravel's built-in bcrypt
2. **Token Security**: API tokens are generated using Laravel Sanctum
3. **Audit Trail**: All important actions are logged immutably
4. **Role-Based Access**: Endpoint-level access control using middleware
5. **IP Logging**: All activities are logged with IP address for tracking
6. **Session Management**: Active sessions are tracked and can be terminated
7. **Soft Deletes**: Admin accounts are soft-deleted for data integrity

## Maintenance & Monitoring

### Regular Tasks

1. **Monitor Active Sessions**: Check `admin_sessions` table for expired sessions
2. **Review Audit Logs**: Regularly review `audit_trails` for suspicious activity
3. **Archive Old Logs**: Consider archiving old activity logs (> 90 days)
4. **Database Cleanup**: Run cleanup commands to remove expired sessions

### Common Queries

Get active admins:
```sql
SELECT * FROM admins WHERE status = 'active' AND deleted_at IS NULL;
```

Get recent admin activity:
```sql
SELECT * FROM activity_logs WHERE actor_type = 'App\Models\Admin' ORDER BY created_at DESC LIMIT 50;
```

Get failed login attempts:
```sql
SELECT * FROM audit_trails WHERE action = 'admin_login_failed' ORDER BY created_at DESC LIMIT 50;
```

## Future Enhancements

1. **Two-Factor Authentication**: Add 2FA for enhanced security
2. **Admin Notifications**: Real-time alerts for important events
3. **Role Templates**: Pre-defined role templates for quick setup
4. **Advanced Reports**: Custom report generation
5. **API Key Management**: Allow programmatic access
6. **Activity Webhooks**: Trigger webhooks on important events
7. **Rate Limiting**: Implement rate limiting on API endpoints
8. **Email Alerts**: Send alerts on suspicious activities

## Troubleshooting

### Issue: "Unauthorized" error on admin endpoints
- Ensure you're sending valid Bearer token in Authorization header
- Check if admin account is active (status = 'active')
- Verify admin role has required permissions

### Issue: Migration fails
- Clear migrations: `php artisan migrate:reset`
- Re-run migrations: `php artisan migrate`
- Check database permissions

### Issue: Activities not being logged
- Ensure ActivityLog model is properly imported in controllers
- Check if customer/admin models have `activityLogs()` relationship defined
- Verify `created_at` and `updated_at` timestamps exist on tables

## License

This system is part of the ChapChap billing platform and is proprietary software.

---

**Last Updated**: January 14, 2026
**Version**: 1.0.0
