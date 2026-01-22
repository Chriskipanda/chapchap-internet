# ChapChap Admin System - Complete API & Web Endpoints

## Web Admin Interface Routes (Session-based Authentication)

### Authentication
- **GET** `/admin/login` - Admin login form
- **POST** `/admin/login` - Submit login credentials

### Dashboard & Management
- **GET** `/admin/dashboard` - Admin dashboard with statistics
- **GET** `/admin/customers` - List all customers
- **GET** `/admin/customers/{id}` - View customer details and history
- **GET** `/admin/packages` - Manage packages
- **GET** `/admin/packages/create` - Create new package form
- **POST** `/admin/packages` - Store new package
- **GET** `/admin/packages/{id}/edit` - Edit package form
- **PUT** `/admin/packages/{id}` - Update package
- **DELETE** `/admin/packages/{id}` - Delete package
- **GET** `/admin/transactions` - View all transactions
- **GET** `/admin/activities` - View activity logs
- **GET** `/admin/admins` - Manage admin accounts (SuperAdmin only)
- **GET** `/admin/admins/create` - Create new admin (SuperAdmin only)
- **POST** `/admin/admins` - Store new admin (SuperAdmin only)
- **GET** `/admin/admins/{id}/edit` - Edit admin (SuperAdmin only)
- **PUT** `/admin/admins/{id}` - Update admin (SuperAdmin only)
- **GET** `/admin/hotspot` - Monitor live hotspot connections
- **POST** `/admin/logout` - Logout admin

---

## API Routes (Token-based Authentication with Sanctum)

### User Authentication
- **POST** `/api/admin/login` - Admin token login
- **POST** `/api/admin/logout` - Logout (authenticated)
- **GET** `/api/user` - Get authenticated user info (via middleware)

### User Hotspot Connections
- **POST** `/api/hotspot/connect` - Connect to hotspot (user needs active package)
- **POST** `/api/hotspot/disconnect` - Disconnect from hotspot
- **GET** `/api/hotspot/status` - Get current connection status
- **POST** `/api/hotspot/update-data-usage` - Update data usage (called by hotspot)
- **GET** `/api/hotspot/history` - Get user's connection history

### Admin Dashboard (Token-based)
- **GET** `/api/admin/dashboard/overview` - Dashboard statistics
- **GET** `/api/admin/dashboard/revenue` - Revenue analytics
- **GET** `/api/admin/dashboard/transactions` - Transaction statistics
- **GET** `/api/admin/dashboard/customers` - Customer growth
- **GET** `/api/admin/dashboard/top-customers` - Top customers by revenue

### Admin Customer Management
- **GET** `/api/admin/customers` - List all customers
- **GET** `/api/admin/customers/search` - Search customers
- **GET** `/api/admin/customers/analytics` - Customer analytics
- **GET** `/api/admin/customers/export` - Export customer data
- **GET** `/api/admin/customers/{id}` - Get customer details

### Admin Transaction Management
- **GET** `/api/admin/transactions` - List transactions
- **GET** `/api/admin/transactions/stats` - Transaction statistics
- **GET** `/api/admin/transactions/by-phone` - Transactions by phone
- **GET** `/api/admin/transactions/export` - Export transactions
- **GET** `/api/admin/transactions/{id}` - Get transaction details
- **PATCH** `/api/admin/transactions/{id}/status` - Update transaction status

### Admin Activity Logs
- **GET** `/api/admin/activities` - List activity logs
- **GET** `/api/admin/activities/summary` - Activity summary
- **GET** `/api/admin/activities/actor` - Activities by admin
- **GET** `/api/admin/activities/{id}` - View activity details
- **GET** `/api/admin/activities/export` - Export activities

### Admin Hotspot Monitoring
- **GET** `/api/admin/hotspot/active` - Get all active connections
- **GET** `/api/admin/hotspot/user/{userId}` - Get user's connections

### Admin Management (SuperAdmin only)
- **GET** `/api/admin/admins` - List all admins
- **POST** `/api/admin/admins` - Create new admin
- **GET** `/api/admin/admins/{id}` - Get admin details
- **PUT** `/api/admin/admins/{id}` - Update admin
- **POST** `/api/admin/admins/{id}/change-password` - Change password
- **POST** `/api/admin/admins/{id}/suspend` - Suspend admin
- **POST** `/api/admin/admins/{id}/activate` - Activate admin
- **GET** `/api/admin/admins/{id}/login-history` - Admin login history

---

## Database Schema

### Tables (7 total)
1. **admins** - Admin user accounts with roles
2. **packages** - Internet packages/bundles
3. **users** - End users (Flutter app users)
4. **transactions** - Purchase transactions
5. **activity_logs** - Admin action logs
6. **admin_sessions** - Session tracking
7. **hotspot_connections** - Live connection tracking
8. **audit_trails** - Security audit logs

---

## Currency & Pricing
- **Currency**: Tanzanian Shillings (TZS)
- All prices are in whole numbers (no decimals)
- Data amounts in GB

---

## Authentication Methods

### 1. Web Admin (Session-based)
- Login via HTML form at `/admin/login`
- Credentials: `admin@chapchap.local` / `password123`
- Session stored in Laravel session
- Accessed via `admin.web` middleware

### 2. API Admin (Token-based)
- Login via `POST /api/admin/login`
- Returns Sanctum token
- Use token in `Authorization: Bearer {token}` header

### 3. User API (Token-based)
- Register/Login endpoints (to be implemented)
- Use Sanctum token for API calls
- Can connect to hotspot and purchase packages

---

## Hotspot Connection Features

### User-side
- Connect to hotspot with IP/MAC address
- Get session token for authentication
- Track data usage in real-time
- Auto-disconnect on data limit exceeded
- View connection history
- Multiple device support

### Admin-side
- Monitor all active connections
- View by user or device
- Track data usage percentage
- View location and connection type
- Auto-refresh every 10 seconds
- Filter by status and user

---

## Default Admin Credentials
```
Email: admin@chapchap.local
Password: password123
Role: SuperAdmin
```
