# Flutter App - Admin Integration Guide

## Overview

The Flutter app now has full integration with the Laravel backend admin system. Admins can:
- Login to the admin panel
- View business dashboard (customers, transactions, revenue)
- Manage customers
- Track transactions
- View activity logs
- Manage other admins (SuperAdmin only)

## Backend Server Details

**URL**: http://127.0.0.1:8000  
**API Base**: http://127.0.0.1:8000/api  

### Default Admin Accounts
```
Email: admin@chapchap.local
Password: password123
Role: SuperAdmin

Email: manager@chapchap.local
Password: password123
Role: Manager
```

## API Service Methods

All methods are available in `lib/services/api_service.dart`

### Authentication

#### Admin Login
```dart
final apiService = ApiService();
try {
  final response = await apiService.adminLogin(
    'admin@chapchap.local',
    'password123'
  );
  // Token is automatically saved
  print('Admin: ${response['admin']}');
  print('Token: ${response['token']}');
} catch (e) {
  print('Login failed: $e');
}
```

#### Get Current Admin
```dart
final admin = await apiService.getCurrentAdmin();
print('Admin: ${admin['name']}');
print('Role: ${admin['role']}');
```

#### Admin Logout
```dart
await apiService.adminLogout();
// Token is automatically cleared
```

## Dashboard Endpoints

### Get Dashboard Overview
```dart
final overview = await apiService.getDashboardOverview();
print('Total Customers: ${overview['total_customers']}');
print('Total Revenue: ${overview['total_revenue']}');
print('Transactions Today: ${overview['transactions_today']}');
```

**Response:**
```json
{
  "total_customers": 150,
  "active_customers": 120,
  "total_revenue": 15000.50,
  "revenue_today": 1250.00,
  "transactions_today": 45,
  "packages_active": 8
}
```

### Get Revenue Stats
```dart
final revenue = await apiService.getRevenueStats();
print('Daily Revenue: ${revenue['daily']}');
print('Monthly Revenue: ${revenue['monthly']}');
```

## Customer Management

### Get All Customers
```dart
final customers = await apiService.getCustomers(
  page: 1,
  perPage: 20
);

for (var customer in customers) {
  print('${customer['name']} - ${customer['phone']}');
}
```

### Search Customers
```dart
final results = await apiService.searchCustomers('John');
print('Found ${results.length} customers');
```

### Get Customer Details
```dart
final customer = await apiService.getCustomer(123);
print('Name: ${customer['name']}');
print('Active Packages: ${customer['active_packages']}');
print('Total Spent: ${customer['total_spent']}');
```

## Transaction Management

### Get All Transactions
```dart
final transactions = await apiService.getTransactions(
  page: 1,
  perPage: 20,
  status: 'completed', // optional: 'pending', 'completed', 'failed'
  startDate: '2026-01-01', // optional
  endDate: '2026-01-31' // optional
);

for (var tx in transactions) {
  print('${tx['reference']} - ${tx['status']}');
}
```

### Update Transaction Status
```dart
final updated = await apiService.updateTransactionStatus(456, 'completed');
print('Status updated: ${updated['status']}');
```

## Activity Logging

### Get Activity Logs
```dart
final activities = await apiService.getActivities(
  page: 1,
  perPage: 30
);

for (var activity in activities) {
  print('${activity['action']} by ${activity['admin_name']}');
}
```

## Admin Management (SuperAdmin Only)

### Get All Admins
```dart
final admins = await apiService.getAdmins();
for (var admin in admins) {
  print('${admin['name']} (${admin['role']})');
}
```

### Create New Admin
```dart
final newAdmin = await apiService.createAdmin(
  name: 'John Manager',
  email: 'john@chapchap.local',
  password: 'password123',
  role: 'manager' // 'superadmin', 'admin', or 'manager'
);
print('Admin created: ${newAdmin['email']}');
```

### Update Admin
```dart
final updated = await apiService.updateAdmin(
  123,
  name: 'Updated Name',
  role: 'admin',
  status: 'active'
);
```

### Delete Admin
```dart
await apiService.deleteAdmin(123);
```

## Flutter Widget Examples

### Login Screen
```dart
class AdminLoginScreen extends StatefulWidget {
  @override
  _AdminLoginScreenState createState() => _AdminLoginScreenState();
}

class _AdminLoginScreenState extends State<AdminLoginScreen> {
  final _emailController = TextEditingController();
  final _passwordController = TextEditingController();
  final _apiService = ApiService();
  bool _isLoading = false;

  void _login() async {
    setState(() => _isLoading = true);
    try {
      final response = await _apiService.adminLogin(
        _emailController.text,
        _passwordController.text,
      );
      
      // Navigate to dashboard
      Navigator.of(context).pushReplacementNamed('/dashboard');
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Login failed: $e')),
      );
    } finally {
      setState(() => _isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('Admin Login')),
      body: Padding(
        padding: EdgeInsets.all(16),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            TextField(
              controller: _emailController,
              decoration: InputDecoration(labelText: 'Email'),
            ),
            SizedBox(height: 16),
            TextField(
              controller: _passwordController,
              obscureText: true,
              decoration: InputDecoration(labelText: 'Password'),
            ),
            SizedBox(height: 32),
            ElevatedButton(
              onPressed: _isLoading ? null : _login,
              child: _isLoading 
                ? CircularProgressIndicator() 
                : Text('Login'),
            ),
          ],
        ),
      ),
    );
  }
}
```

### Dashboard Screen
```dart
class AdminDashboard extends StatefulWidget {
  @override
  _AdminDashboardState createState() => _AdminDashboardState();
}

class _AdminDashboardState extends State<AdminDashboard> {
  final _apiService = ApiService();
  late Future<Map<String, dynamic>> _dashboardFuture;

  @override
  void initState() {
    super.initState();
    _dashboardFuture = _apiService.getDashboardOverview();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Admin Dashboard'),
        actions: [
          IconButton(
            icon: Icon(Icons.logout),
            onPressed: () async {
              await _apiService.adminLogout();
              Navigator.of(context).pushReplacementNamed('/login');
            },
          ),
        ],
      ),
      body: FutureBuilder<Map<String, dynamic>>(
        future: _dashboardFuture,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return Center(child: CircularProgressIndicator());
          }

          if (snapshot.hasError) {
            return Center(child: Text('Error: ${snapshot.error}'));
          }

          final data = snapshot.data!;
          return ListView(
            padding: EdgeInsets.all(16),
            children: [
              Card(
                child: ListTile(
                  title: Text('Total Customers'),
                  subtitle: Text('${data['total_customers']}'),
                ),
              ),
              Card(
                child: ListTile(
                  title: Text('Total Revenue'),
                  subtitle: Text('\$${data['total_revenue']}'),
                ),
              ),
              Card(
                child: ListTile(
                  title: Text('Today\'s Transactions'),
                  subtitle: Text('${data['transactions_today']}'),
                ),
              ),
            ],
          );
        },
      ),
    );
  }
}
```

## Error Handling

All methods throw exceptions on error. Always wrap in try-catch:

```dart
try {
  final data = await apiService.getDashboardOverview();
} on SocketException {
  print('Connection error - server unreachable');
} on TimeoutException {
  print('Request timeout');
} catch (e) {
  print('Error: $e');
}
```

## Token Management

Tokens are automatically managed:
- Automatically saved after login
- Automatically cleared on logout
- Automatically included in authenticated requests
- Stored in memory (add persistent storage in production)

For persistent storage in production:
```dart
import 'package:flutter_secure_storage/flutter_secure_storage.dart';

class ApiService {
  static const _storage = FlutterSecureStorage();
  static const _tokenKey = 'admin_auth_token';

  static Future<void> setToken(String token) async {
    _authToken = token;
    await _storage.write(key: _tokenKey, value: token);
  }

  static Future<void> clearToken() async {
    _authToken = null;
    await _storage.delete(key: _tokenKey);
  }

  static Future<void> loadToken() async {
    _authToken = await _storage.read(key: _tokenKey);
  }
}
```

## Next Steps

1. **Build Admin UI Screens**:
   - Login screen
   - Dashboard
   - Customer list with search
   - Transaction history
   - Admin management (SuperAdmin)

2. **Add Local Storage**:
   - Use `flutter_secure_storage` for token persistence
   - Store user preferences

3. **Add Error Handling**:
   - Network error detection
   - Session expiration handling
   - Retry logic for failed requests

4. **Deploy**:
   - Update baseUrl to production server
   - Add SSL/TLS certificate validation
   - Implement request logging

## Testing with cURL

```bash
# Login
curl -X POST http://127.0.0.1:8000/api/admin/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@chapchap.local","password":"password123"}'

# Get Dashboard (with token)
curl -X GET http://127.0.0.1:8000/api/admin/dashboard/overview \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"

# Get Customers
curl -X GET http://127.0.0.1:8000/api/admin/customers \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

## Support

For API documentation, see the backend files:
- [API_TESTING_EXAMPLES.md](backend/API_TESTING_EXAMPLES.md)
- [ADMIN_SYSTEM.md](backend/ADMIN_SYSTEM.md)
