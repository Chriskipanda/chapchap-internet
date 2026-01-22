# ChapChap Backend - Billing System Admin Dashboard

## 🎯 Overview

This is a comprehensive **Laravel 12** backend for the ChapChap hotspot billing system with a complete admin authentication and monitoring dashboard. The system allows administrators to:

- 🔐 **Secure Login/Register** with role-based access control
- 📊 **Real-time Dashboard** with business metrics
- 👥 **Manage Customers** with detailed profiles and analytics
- 💰 **Track Transactions** with filtering and status updates
- 📝 **Monitor Activities** with comprehensive logging
- 👨‍💼 **Manage Admins** (SuperAdmin only)
- 📈 **View Reports** with CSV exports
- 🔍 **Audit Trail** for security compliance

## 🚀 Quick Start

### 1. Install Dependencies
```bash
cd backend
composer install
```

### 2. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Run Migrations
```bash
php artisan migrate
```

### 4. Seed Initial Data
```bash
php artisan db:seed --class=AdminSeeder
```

### 5. Start Server
```bash
php artisan serve
```

### 6. Login
```
Email: admin@chapchap.local
Password: password123
```

## 📁 Project Structure

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── Auth/
│   │   │   │   │   ├── LoginController.php      ✅ NEW
│   │   │   │   │   └── RegisterController.php   ✅ NEW
│   │   │   │   ├── ActivityController.php       ✅ NEW
│   │   │   │   ├── AdminManagementController.php ✅ NEW
│   │   │   │   ├── CustomerController.php       ✅ NEW
│   │   │   │   ├── DashboardController.php      ✅ NEW
│   │   │   │   ├── TransactionController.php    ✅ NEW
│   │   │   │   └── PaymentController.php        (existing)
│   │   ├── Middleware/
│   │   │   ├── AdminOnly.php                    ✅ NEW
│   │   │   ├── SuperAdminOnly.php               ✅ NEW
│   │   │   └── EnsureEmailIsVerified.php        (existing)
│   ├── Models/
│   │   ├── Admin.php                             ✅ NEW
│   │   ├── ActivityLog.php                       ✅ NEW
│   │   ├── AdminSession.php                      ✅ NEW
│   │   ├── AdminNotification.php                 ✅ NEW
│   │   ├── AuditTrail.php                        ✅ NEW
│   │   ├── BusinessStatistic.php                 ✅ NEW
│   │   ├── Customer.php                          ✅ UPDATED
│   │   ├── Transaction.php                       (existing)
│   │   └── User.php                              (existing)
├── database/
│   ├── migrations/
│   │   └── 2026_01_14_000000_create_admin_system_tables.php ✅ NEW
│   └── seeders/
│       └── AdminSeeder.php                       ✅ NEW
├── routes/
│   ├── admin.php                                 ✅ NEW
│   ├── api.php                                   ✅ UPDATED
│   ├── auth.php                                  (existing)
│   └── web.php                                   (existing)
├── ADMIN_SYSTEM.md                              ✅ NEW (Comprehensive docs)
├── SETUP_GUIDE.md                               ✅ NEW (Quick start)
├── IMPLEMENTATION_SUMMARY.md                    ✅ NEW (Overview)
└── README.md                                     (this file)
```

## 🔌 API Endpoints (40+)

### Authentication
```
POST   /api/admin/login              - Admin login
POST   /api/admin/register           - Register new admin (SuperAdmin)
POST   /api/admin/logout             - Admin logout
GET    /api/admin/me                 - Get current admin info
```

### Dashboard
```
GET    /api/admin/dashboard/overview        - Business overview
GET    /api/admin/dashboard/revenue         - Revenue stats
GET    /api/admin/dashboard/transactions    - Transaction stats
GET    /api/admin/dashboard/customers       - Customer growth
GET    /api/admin/dashboard/top-customers   - Top paying customers
```

### Customers
```
GET    /api/admin/customers              - List customers
GET    /api/admin/customers/search       - Search customers
GET    /api/admin/customers/analytics    - Customer analytics
GET    /api/admin/customers/export       - Export CSV
GET    /api/admin/customers/{id}         - Customer details
```

### Transactions
```
GET    /api/admin/transactions              - List transactions
GET    /api/admin/transactions/stats        - Transaction statistics
GET    /api/admin/transactions/by-phone     - Transactions by phone
GET    /api/admin/transactions/export       - Export CSV
GET    /api/admin/transactions/{id}         - Transaction details
PATCH  /api/admin/transactions/{id}/status  - Update transaction status
```

### Activities
```
GET    /api/admin/activities              - All activities
GET    /api/admin/activities/summary      - Activity summary
GET    /api/admin/activities/actor        - Activities by actor
GET    /api/admin/activities/{id}         - Activity details
GET    /api/admin/activities/export       - Export CSV
```

### Admin Management (SuperAdmin Only)
```
GET    /api/admin/admins                         - List admins
POST   /api/admin/admins                         - Create admin
GET    /api/admin/admins/{id}                    - Admin details
PUT    /api/admin/admins/{id}                    - Update admin
POST   /api/admin/admins/{id}/change-password    - Change password
POST   /api/admin/admins/{id}/suspend            - Suspend admin
POST   /api/admin/admins/{id}/activate           - Activate admin
GET    /api/admin/admins/{id}/login-history     - Login history
```

**Total: 40+ endpoints**

## 🔐 Authentication & Authorization

### Roles
- **SuperAdmin**: Full access to all features
- **Admin**: Access to most features except admin management
- **Manager**: Limited access to view and manage data

### How It Works
1. Admin sends email/password to `/api/admin/login`
2. Server returns Bearer token (Sanctum)
3. Admin includes token in `Authorization: Bearer {token}` header
4. Server validates token and role permissions
5. Request processed or rejected based on permissions

### Example Login Flow
```bash
# 1. Login
curl -X POST http://localhost:8000/api/admin/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@chapchap.local",
    "password": "password123"
  }'

# Response includes token
{
  "message": "Login successful",
  "token": "1|3QzD9x...",
  "admin": { ... }
}

# 2. Use token in subsequent requests
curl -X GET http://localhost:8000/api/admin/me \
  -H "Authorization: Bearer 1|3QzD9x..."
```

## 📊 Key Features

### Real-time Monitoring
- Live business metrics dashboard
- Transaction success rates
- Revenue tracking
- Customer activity monitoring
- System health overview

### Advanced Filtering
- Filter by date range, status, amount
- Search by phone, MAC address, name
- Sort by any field
- Paginate results

### Reporting & Export
- CSV export for all data
- Custom date ranges
- Filtered exports
- Audit trail reports

### Security & Compliance
- Immutable audit trail
- IP address logging
- Login history tracking
- Role-based access control
- Password hashing with bcrypt
- Automatic session management

### Activity Logging
- Track all admin actions
- Log customer transactions
- Monitor system events
- Alert on suspicious activity

## 🗄️ Database Schema

### New Tables (6)

**admins**
- Admin user accounts
- Roles: superadmin, admin, manager
- Status: active, inactive, suspended
- Permissions: JSON array

**activity_logs**
- Polymorphic logging (admin/customer)
- Actions: login, create, update, delete, payment, etc.
- Status: success, failed, warning
- IP address and user agent tracking

**admin_sessions**
- Track active admin sessions
- Token management
- Expiration handling
- Last activity tracking

**admin_notifications**
- In-app notifications for admins
- Alert types: alert, info, warning, success
- Read/unread status

**business_statistics**
- Daily cached metrics
- Customer counts
- Transaction stats
- Revenue tracking

**audit_trails**
- Immutable security logs
- All admin actions
- Before/after values
- IP addresses

## 🛠️ Development

### Prerequisites
- PHP 8.2+
- Composer
- MySQL/MariaDB
- Laravel 12

### Installation
```bash
git clone <repo>
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=AdminSeeder
php artisan serve
```

### Testing
```bash
# Login via API
curl -X POST http://localhost:8000/api/admin/login \
  -H "Content-Type: application/json" \
  -d '{"email": "admin@chapchap.local", "password": "password123"}'

# Use returned token in requests
```

### Database Reset (Dev Only)
```bash
php artisan migrate:refresh --seed
```

## 📚 Documentation

1. **SETUP_GUIDE.md** - Quick 5-minute setup
2. **ADMIN_SYSTEM.md** - Complete API documentation
3. **IMPLEMENTATION_SUMMARY.md** - Technical overview
4. **Inline documentation** - PHPDoc in all files

## 🔒 Security Features

✅ **Password Hashing**: bcrypt with Laravel
✅ **Token Authentication**: Sanctum API tokens
✅ **Role-Based Access**: Middleware checks
✅ **Audit Trail**: Immutable logging
✅ **IP Logging**: All actions tracked by IP
✅ **Session Management**: Token expiration
✅ **Soft Deletes**: Data preservation
✅ **SQL Injection Protection**: Eloquent ORM
✅ **CSRF Protection**: Laravel built-in

## 📦 Dependencies

Key packages:
- **laravel/framework**: ^12.0
- **laravel/sanctum**: ^4.0
- **evilfreelancer/routeros-api-php**: ^1.6 (RouterOS integration)

## 🚨 Important Notes

### Before Production
- ⚠️ Change default admin passwords
- ⚠️ Enable HTTPS/SSL
- ⚠️ Set up database backups
- ⚠️ Configure rate limiting
- ⚠️ Enable CORS properly
- ⚠️ Set up monitoring

### Database Maintenance
- Archive old activity logs (>90 days)
- Backup regularly
- Monitor table sizes
- Clean up expired sessions

### Performance
- All queries optimized with indexes
- Pagination prevents large result sets
- Caching for dashboard stats
- Lazy loading relationships

## 🐛 Troubleshooting

### "Unauthorized" Error
- Check Bearer token in header
- Verify admin account is active
- Ensure token hasn't expired

### Migration Fails
- Ensure database exists
- Check database connection in .env
- Run: `php artisan migrate:fresh --seed`

### Can't Login
- Verify email/password in database
- Reset password: `php artisan tinker`
- Check admin status (active/inactive)

### Activities Not Logging
- Check ActivityLog model imports
- Verify relationships are defined
- Check activity_logs table exists

## 📞 Support

- See **ADMIN_SYSTEM.md** for complete API reference
- See **SETUP_GUIDE.md** for common tasks
- Check inline PHPDoc comments in code

## 📄 License

Proprietary - ChapChap Billing System

## 👨‍💻 Version History

**v1.0.0** - January 14, 2026
- Initial admin system implementation
- 40+ API endpoints
- Complete documentation
- Database migrations
- Role-based access control

---

**Built with** ❤️ using Laravel 12  
**Status**: Ready for Testing  
**Last Updated**: January 14, 2026
