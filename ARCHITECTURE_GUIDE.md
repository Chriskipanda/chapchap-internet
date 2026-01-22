# ChapChap - Architecture & Usage Guide

## System Architecture

```
┌────────────────────────────────────────────────────────────────┐
│                                                                │
│  ADMIN MANAGEMENT (Web Browser)                               │
│  ├── Admin Login: http://127.0.0.1:8000/admin/login          │
│  ├── Admin Dashboard: http://127.0.0.1:8000/admin/dashboard  │
│  ├── Manage Packages (Create/Edit/Delete)                     │
│  ├── View Customers                                           │
│  ├── View Transactions                                        │
│  ├── View Activity Logs                                       │
│  └── Manage Other Admins (SuperAdmin only)                    │
│                                                                │
│  Session-based Authentication (HTML Forms)                    │
└────────────────────────────────────────────────────────────────┘
                              │
                              │ (Admin creates packages)
                              │
                              ▼
┌────────────────────────────────────────────────────────────────┐
│                                                                │
│  FLUTTER APP (User Interface)                                 │
│  ├── User Login/Registration                                  │
│  ├── Browse Available Packages                                │
│  ├── Buy/Purchase Packages (No Payment Yet)                   │
│  ├── View Purchase History                                    │
│  ├── View Active Packages & Expiry Times                      │
│  └── View Data Usage & Remaining Balance                      │
│                                                                │
│  Token-based Authentication (API)                             │
└────────────────────────────────────────────────────────────────┘
                              │
                              │ (REST API Calls)
                              │
                              ▼
┌────────────────────────────────────────────────────────────────┐
│                                                                │
│  LARAVEL BACKEND (API Server)                                 │
│  ├── Admin Web Routes (Session-based)                         │
│  ├── User API Routes (Token-based)                            │
│  ├── Package Management                                       │
│  ├── Transaction Tracking                                     │
│  ├── Activity Logging                                         │
│  └── Database Management                                      │
│                                                                │
└────────────────────────────────────────────────────────────────┘
                              │
                              │ (Database Queries)
                              │
                              ▼
┌────────────────────────────────────────────────────────────────┐
│  MySQL Database (chapchap_internet)                           │
│  ├── admins (Admin accounts)                                  │
│  ├── users (User accounts)                                    │
│  ├── packages (Available packages)                            │
│  ├── transactions (Purchase records)                          │
│  ├── activity_logs (Admin actions)                            │
│  └── More...                                                  │
└────────────────────────────────────────────────────────────────┘
```

## Admin Login (Web Interface)

### Access Admin Panel
```
URL: http://127.0.0.1:8000/admin/login
```

### Default Credentials

| Role | Email | Password |
|------|-------|----------|
| **SuperAdmin** | admin@chapchap.local | password123 |
| **Manager** | manager@chapchap.local | password123 |

### Admin Roles & Permissions

- **SuperAdmin**: Full access - manage packages, customers, transactions, admins, logs
- **Admin**: View all data, manage packages, customer support
- **Manager**: View-only access to analytics and reports

### Admin Features

1. **Dashboard** - View key metrics
   - Total customers
   - Revenue statistics
   - Daily transactions
   - Active packages

2. **Package Management** - Create, edit, delete packages
   - Package name
   - Description
   - Price
   - Data amount (GB/MB)
   - Validity period (days)

3. **Customer Management** - View and search customers
   - Customer list with phone & email
   - Purchase history
   - Active packages
   - Total spent

4. **Transaction Tracking** - Monitor all purchases
   - Transaction ID & status
   - Customer information
   - Package purchased
   - Amount paid
   - Date & time

5. **Activity Logs** - Audit trail
   - Admin actions
   - Who did what & when
   - IP addresses

6. **Admin Management** (SuperAdmin only)
   - Create new admin accounts
   - Change admin roles
   - Deactivate admins

---

## User App (Flutter)

### User Features

Users can:
- **Register** a new account with email/phone
- **Login** with email/password
- **Browse** packages created by admins
- **Purchase** packages (tokens/bundles)
- **View** purchase history
- **Check** expiring times and remaining data

### Flutter API Endpoints

#### User Authentication

**Register:**
```dart
final response = await apiService.userRegister(
  name: 'John Doe',
  email: 'john@example.com',
  phone: '+1234567890',
  password: 'password123'
);
```

**Login:**
```dart
final response = await apiService.userLogin(
  'john@example.com',
  'password123'
);
print('Token: ${response['token']}');
```

**Logout:**
```dart
await apiService.userLogout();
```

**Get Profile:**
```dart
final profile = await apiService.getUserProfile();
print('Name: ${profile['name']}');
print('Email: ${profile['email']}');
```

#### Packages

**Get All Available Packages:**
```dart
final packages = await apiService.getAvailablePackages();
for (var package in packages) {
  print('${package['name']} - ${package['price']}');
  print('Data: ${package['data_amount']}');
  print('Valid for: ${package['validity_days']} days');
}
```

**Get Package Details:**
```dart
final package = await apiService.getPackageDetails(1);
print('Name: ${package['name']}');
print('Description: ${package['description']}');
```

#### Purchasing & History

**Buy a Package:**
```dart
final response = await apiService.buyPackage(1);
print('Purchase successful!');
print('Transaction ID: ${response['transaction_id']}');
```

**Get Purchase History:**
```dart
final history = await apiService.getPurchaseHistory(
  page: 1,
  perPage: 20
);

for (var purchase in history) {
  print('${purchase['package_name']} - ${purchase['purchased_at']}');
  print('Expires: ${purchase['expires_at']}');
}
```

**Get Active Packages (Current/Valid):**
```dart
final active = await apiService.getActivePackages();
for (var pkg in active) {
  print('Package: ${pkg['name']}');
  print('Remaining: ${pkg['remaining_data']}');
  print('Expires: ${pkg['expires_at']}');
}
```

**Get Package Expiry Info:**
```dart
final expiry = await apiService.getPackageExpiry(1);
print('Status: ${expiry['status']}');
print('Expires at: ${expiry['expires_at']}');
print('Days remaining: ${expiry['days_remaining']}');
```

---

## Database Schema Overview

### Users Table
```sql
- id (Primary Key)
- name
- email (unique)
- phone
- password (hashed)
- status (active/inactive/suspended)
- created_at
- updated_at
```

### Packages Table
```sql
- id (Primary Key)
- name (e.g., "5GB Monthly")
- description
- price (decimal)
- data_amount (e.g., "5GB")
- validity_days (30, 7, 1, etc.)
- status (active/inactive)
- created_by (admin_id)
- created_at
- updated_at
```

### Transactions Table
```sql
- id (Primary Key)
- user_id (Foreign Key)
- package_id (Foreign Key)
- amount (price paid)
- status (pending/completed/failed/cancelled)
- payment_method (future: stripe, mpesa, etc.)
- reference (unique transaction ID)
- expires_at
- created_at
- updated_at
```

---

## Example User Flow

### Scenario: New User Buying a Package

1. **User Opens App**
   - Flutter app loads

2. **User Registers**
   ```dart
   await apiService.userRegister(
     name: 'Alice',
     email: 'alice@example.com',
     phone: '+1234567890',
     password: 'secure123'
   );
   // Token saved automatically
   ```

3. **User Sees Available Packages**
   ```dart
   final packages = await apiService.getAvailablePackages();
   // Display: 
   // - 1GB (7 days) - $2
   // - 5GB (30 days) - $8
   // - 10GB (30 days) - $15
   ```

4. **User Buys a Package**
   ```dart
   final purchase = await apiService.buyPackage(2); // 5GB package
   // Purchase successful!
   // Transaction ID: TXN-12345
   ```

5. **User Views Active Packages**
   ```dart
   final active = await apiService.getActivePackages();
   // Shows: 5GB - Expires in 30 days
   ```

6. **User Checks History**
   ```dart
   final history = await apiService.getPurchaseHistory();
   // Shows all previous purchases with dates
   ```

---

## Server Setup & Running

### 1. Start Backend Server

```bash
cd backend
php artisan serve
```

Server runs on: `http://127.0.0.1:8000`

### 2. Access Admin Panel

Open browser: `http://127.0.0.1:8000/admin/login`

Login with demo credentials

### 3. Create Packages

From admin dashboard:
1. Go to "Manage Packages"
2. Click "Create Package"
3. Fill in:
   - Package name (e.g., "5GB - 30 Days")
   - Price (e.g., 8.99)
   - Data amount (e.g., "5GB")
   - Validity (e.g., 30 days)

### 4. Users Buy Packages (via Flutter)

Users can now purchase the created packages through the app

---

## No Payment Integration (For Now)

**Current status**: Purchase flow works but payment is not integrated yet

When admin creates a package and user buys it:
- ✅ Package purchase is recorded in database
- ✅ Transaction is created with status = "pending"
- ✅ User can see purchase in history
- ❌ No payment gateway connected (future: Stripe, M-Pesa, etc.)

**To add payment later:**
- Integrate payment gateway (Stripe, PayPal, M-Pesa, etc.)
- Update transaction status after payment confirmation
- Add payment method selection in checkout

---

## File Structure

```
chapchap_internet/
├── backend/
│   ├── routes/
│   │   ├── web.php           ← Admin web routes
│   │   ├── api.php           ← User API routes
│   │   └── admin.php         ← Admin API routes
│   ├── app/Http/Controllers/
│   │   ├── Web/
│   │   │   └── AdminWebController.php
│   │   └── Api/
│   │       ├── UserController.php (to create)
│   │       ├── PackageController.php (to create)
│   │       └── TransactionController.php (to create)
│   ├── resources/views/admin/
│   │   ├── login.blade.php
│   │   ├── dashboard.blade.php
│   │   ├── customers.blade.php
│   │   ├── packages.blade.php
│   │   ├── transactions.blade.php
│   │   ├── activities.blade.php
│   │   └── admins.blade.php
│   └── database/
│       └── migrations/
│           └── Create tables for users, packages, transactions
│
├── lib/
│   ├── services/
│   │   └── api_service.dart  ← Updated with user endpoints
│   ├── screens/
│   │   ├── login_screen.dart (to create)
│   │   ├── packages_screen.dart (to create)
│   │   ├── purchase_history_screen.dart (to create)
│   │   └── active_packages_screen.dart (to create)
│   └── main.dart
```

---

## Summary

| Aspect | Admin (Web) | User (Flutter) |
|--------|-----------|----------------|
| **Access** | Browser | Mobile App |
| **Authentication** | Email/Password (Session) | Email/Password (Token) |
| **Main Actions** | Manage packages/customers | Buy packages/view history |
| **Dashboard** | Analytics & Reports | Active packages & Expiry |
| **Technology** | Laravel Blade Views | Flutter REST API |
| **Payment** | Not needed | To be added later |

---

## Next Steps

1. **Create User API Endpoints** (in Laravel backend)
   - User registration/login
   - Package listing
   - Package purchase
   - Purchase history

2. **Build Flutter Screens**
   - Login/Registration
   - Package browsing
   - Purchase confirmation
   - History/active packages view

3. **Add Payment Integration** (future)
   - Choose payment gateway
   - Integrate payment processing
   - Update transaction status

4. **Deploy** to production server
