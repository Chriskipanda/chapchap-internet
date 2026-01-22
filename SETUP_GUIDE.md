# ChapChap Admin System - Quick Setup Guide

## Installation & Setup (5 minutes)

### Step 1: Run Migrations
```bash
cd backend
php artisan migrate
```

This creates all necessary tables:
- `admins` - Admin accounts
- `activity_logs` - All activity tracking
- `admin_sessions` - Session management
- `admin_notifications` - Admin notifications
- `business_statistics` - Daily stats cache
- `audit_trails` - Security audit log

### Step 2: Seed Default Admins
```bash
php artisan db:seed --class=AdminSeeder
```

**Created accounts:**
```
SuperAdmin:
  Email: admin@chapchap.local
  Password: password123
  Role: SuperAdmin (full access)

Manager:
  Email: manager@chapchap.local
  Password: password123
  Role: Manager (limited access)
```

### Step 3: Test the API
```bash
# Login
curl -X POST http://localhost:8000/api/admin/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@chapchap.local",
    "password": "password123"
  }'
```

You should receive a response with a token.

### Step 4: Use the Token
```bash
# Get current admin info
curl -X GET http://localhost:8000/api/admin/me \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## Key Features

### 1. Dashboard Analytics
```bash
GET /api/admin/dashboard/overview
```
Real-time metrics:
- Total customers
- Transaction statistics
- Revenue tracking
- Success rates

### 2. Customer Management
```bash
GET /api/admin/customers              # List all customers
GET /api/admin/customers/{id}          # Get customer details
GET /api/admin/customers/analytics    # Get customer analytics
GET /api/admin/customers/search?q=    # Search customers
```

### 3. Transaction Monitoring
```bash
GET /api/admin/transactions                    # List transactions
GET /api/admin/transactions/stats              # Statistics
PATCH /api/admin/transactions/{id}/status     # Update status
```

### 4. Activity Tracking
```bash
GET /api/admin/activities              # All activities
GET /api/admin/activities/summary      # Activity summary
GET /api/admin/activities/{id}         # Activity details
```

### 5. Admin Management (SuperAdmin)
```bash
GET /api/admin/admins                         # List admins
POST /api/admin/admins                        # Create admin
PUT /api/admin/admins/{id}                    # Update admin
POST /api/admin/admins/{id}/suspend           # Suspend admin
```

## File Structure

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── Auth/
│   │   │   │   │   ├── LoginController.php
│   │   │   │   │   └── RegisterController.php
│   │   │   │   ├── ActivityController.php
│   │   │   │   ├── AdminManagementController.php
│   │   │   │   ├── CustomerController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   └── TransactionController.php
│   │   ├── Middleware/
│   │   │   ├── AdminOnly.php
│   │   │   └── SuperAdminOnly.php
│   ├── Models/
│   │   ├── Admin.php
│   │   ├── ActivityLog.php
│   │   ├── AdminSession.php
│   │   ├── AdminNotification.php
│   │   ├── AuditTrail.php
│   │   ├── BusinessStatistic.php
│   │   ├── Customer.php
│   │   ├── Transaction.php
│   │   └── User.php
├── database/
│   ├── migrations/
│   │   └── 2026_01_14_000000_create_admin_system_tables.php
│   ├── seeders/
│   │   └── AdminSeeder.php
├── routes/
│   ├── admin.php        (NEW - Admin routes)
│   ├── api.php          (UPDATED - includes admin.php)
│   ├── auth.php
│   └── web.php
└── ADMIN_SYSTEM.md      (Comprehensive documentation)
```

## API Response Format

All endpoints return JSON with consistent format:

### Success Response
```json
{
  "message": "Operation successful",
  "data": {
    // Response data
  }
}
```

### Error Response
```json
{
  "message": "Error message",
  "errors": {
    "field": ["Validation error message"]
  }
}
```

### Paginated Response
```json
{
  "data": [...],
  "current_page": 1,
  "per_page": 20,
  "total": 150,
  "last_page": 8,
  "from": 1,
  "to": 20
}
```

## Admin Roles & Permissions

### SuperAdmin
- Manage all admins (create, update, suspend, activate)
- View all reports and analytics
- Manage customers
- Manage transactions
- View audit logs
- Manage system settings

### Admin
- View reports and analytics
- Manage customers (create, view, update)
- Manage transactions (view, update status)
- View activity logs
- Cannot manage other admins

### Manager
- View reports (limited)
- View customers
- View transactions
- View activity logs
- Cannot modify any data

## Important Notes

### Security
1. ⚠️ Change default passwords immediately in production
2. Use HTTPS in production (not HTTP)
3. Keep tokens secure - don't expose in frontend code
4. Implement rate limiting on login endpoint
5. Monitor audit logs regularly for suspicious activity

### Database
1. Migrations automatically create indexes for performance
2. Activity logs can grow large - implement archival strategy
3. Business statistics table should be updated daily via queue job
4. Consider database backups before production deployment

### API
1. All admin endpoints require Bearer token authentication
2. Most endpoints require `admin` middleware (must be authenticated)
3. Some endpoints require `superadmin` middleware (role-based)
4. All requests/responses use JSON format
5. Implement rate limiting in production

## Common Commands

```bash
# Run migrations
php artisan migrate

# Seed admin accounts
php artisan db:seed --class=AdminSeeder

# Create new admin (CLI - only after migration)
php artisan tinker
# Then in tinker:
# Admin::create(['name' => '...', 'email' => '...', 'password' => Hash::make('...'), 'role' => 'admin', 'status' => 'active'])

# Rollback migrations (WARNING: Deletes data!)
php artisan migrate:rollback

# View logs
tail -f storage/logs/laravel.log

# Start development server
php artisan serve
```

## Testing

### Using Postman

1. **Login**
   - URL: `POST /api/admin/login`
   - Body: `{"email": "admin@chapchap.local", "password": "password123"}`
   - Copy the token

2. **Set Bearer Token**
   - Go to Authorization tab
   - Select "Bearer Token"
   - Paste the token

3. **Test Endpoints**
   - Dashboard: `GET /api/admin/dashboard/overview`
   - Customers: `GET /api/admin/customers`
   - Transactions: `GET /api/admin/transactions`

### Using cURL

```bash
# Store token
TOKEN=$(curl -s -X POST http://localhost:8000/api/admin/login \
  -H "Content-Type: application/json" \
  -d '{"email": "admin@chapchap.local", "password": "password123"}' | jq -r '.token')

# Use token
curl -X GET http://localhost:8000/api/admin/dashboard/overview \
  -H "Authorization: Bearer $TOKEN"
```

## Troubleshooting

**Q: "Unauthorized" on endpoints**
A: Make sure you:
- Have a valid token
- Token is sent as Bearer in Authorization header
- Admin account is active (status = 'active')

**Q: Migrations fail**
A: 
- Ensure database exists
- Run `php artisan migrate:refresh` to reset
- Check database connection in .env

**Q: Can't login**
A: 
- Verify email/password in database: `SELECT * FROM admins WHERE email = 'admin@chapchap.local';`
- Reset password: `php artisan tinker` then `Admin::find(1)->update(['password' => Hash::make('newpass')])`

**Q: Activities not being logged**
A: 
- Check if ActivityLog model is imported in controller
- Verify activity_logs table exists
- Check app/Models/ActivityLog.php file

## What's Included

✅ Complete admin authentication system
✅ 6 comprehensive controllers
✅ Role-based access control
✅ Activity logging for all actions
✅ Dashboard with real-time metrics
✅ Customer management with search/analytics
✅ Transaction tracking and reporting
✅ Admin account management
✅ Audit trail for security events
✅ CSV export functionality
✅ Database seeders for quick setup
✅ Middleware for route protection
✅ Comprehensive documentation

## Next Steps

1. Deploy migrations to production
2. Create initial superadmin account
3. Configure Flutter app to call these endpoints
4. Implement activity logging in other parts of app
5. Set up automated daily statistics calculation
6. Configure email notifications for important events
7. Implement 2FA for enhanced security
8. Set up monitoring/alerting for suspicious activities

## Support

For detailed API documentation, see `ADMIN_SYSTEM.md`

---
**Version**: 1.0.0
**Last Updated**: January 14, 2026
