# ChapChap Admin API - Testing Examples

## 🧪 Complete API Testing Guide

This file contains ready-to-use examples for testing all admin API endpoints.

## Base URL
```
http://localhost:8000/api
```

## Authentication Flow

### 1. Login
```bash
curl -X POST http://localhost:8000/api/admin/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@chapchap.local",
    "password": "password123"
  }'
```

**Response:**
```json
{
  "message": "Login successful",
  "token": "1|3QzD9xE5kL2mN0pQrStUvWxYz...",
  "admin": {
    "id": 1,
    "name": "ChapChap Admin",
    "email": "admin@chapchap.local",
    "role": "superadmin",
    "phone": "+254712345678",
    "status": "active",
    "last_login_at": "2026-01-14T10:30:00Z",
    "permissions": [...]
  }
}
```

### Store Token
```bash
# Save token to environment variable
export TOKEN="1|3QzD9xE5kL2mN0pQrStUvWxYz..."

# Or use in curl with -H flag for each request
-H "Authorization: Bearer $TOKEN"
```

## 🔐 Authentication Endpoints

### Get Current Admin
```bash
curl -X GET http://localhost:8000/api/admin/me \
  -H "Authorization: Bearer $TOKEN"
```

### Logout
```bash
curl -X POST http://localhost:8000/api/admin/logout \
  -H "Authorization: Bearer $TOKEN"
```

### Register New Admin (SuperAdmin Only)
```bash
curl -X POST http://localhost:8000/api/admin/register \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{
    "name": "John Manager",
    "email": "john@chapchap.local",
    "phone": "+254712345679",
    "password": "SecurePass123!",
    "role": "manager",
    "permissions": ["view_reports", "manage_customers"]
  }'
```

## 📊 Dashboard Endpoints

### Overview Statistics
```bash
curl -X GET http://localhost:8000/api/admin/dashboard/overview \
  -H "Authorization: Bearer $TOKEN"
```

**Response:**
```json
{
  "overview": {
    "total_customers": 150,
    "active_customers": 120,
    "new_customers_today": 5,
    "total_transactions": 500,
    "successful_transactions": 485,
    "pending_transactions": 10,
    "failed_transactions": 5,
    "total_revenue": 50000.00,
    "daily_revenue": 2500.00,
    "success_rate": 97.0
  }
}
```

### Revenue Statistics
```bash
# Last 30 days (default)
curl -X GET http://localhost:8000/api/admin/dashboard/revenue \
  -H "Authorization: Bearer $TOKEN"

# Custom days
curl -X GET "http://localhost:8000/api/admin/dashboard/revenue?days=60" \
  -H "Authorization: Bearer $TOKEN"
```

### Transaction Statistics
```bash
curl -X GET "http://localhost:8000/api/admin/dashboard/transactions?days=30" \
  -H "Authorization: Bearer $TOKEN"
```

### Customer Growth
```bash
curl -X GET "http://localhost:8000/api/admin/dashboard/customers?days=30" \
  -H "Authorization: Bearer $TOKEN"
```

### Top Customers
```bash
curl -X GET "http://localhost:8000/api/admin/dashboard/top-customers?limit=10" \
  -H "Authorization: Bearer $TOKEN"
```

## 👥 Customer Endpoints

### List Customers
```bash
# Basic list
curl -X GET http://localhost:8000/api/admin/customers \
  -H "Authorization: Bearer $TOKEN"

# With pagination
curl -X GET "http://localhost:8000/api/admin/customers?page=1&per_page=20" \
  -H "Authorization: Bearer $TOKEN"

# With sorting
curl -X GET "http://localhost:8000/api/admin/customers?sort_by=created_at&sort_order=asc" \
  -H "Authorization: Bearer $TOKEN"
```

### Search Customers
```bash
curl -X GET "http://localhost:8000/api/admin/customers/search?q=254712" \
  -H "Authorization: Bearer $TOKEN"
```

### Get Customer Details
```bash
curl -X GET http://localhost:8000/api/admin/customers/1 \
  -H "Authorization: Bearer $TOKEN"
```

**Response:**
```json
{
  "customer": {
    "id": 1,
    "phone_number": "+254712345678",
    "mac_address": "00:11:22:33:44:55",
    "created_at": "2026-01-10T10:30:00Z",
    "updated_at": "2026-01-14T15:45:00Z"
  },
  "statistics": {
    "total_transactions": 25,
    "successful_transactions": 24,
    "total_spent": 5000.00,
    "pending_transactions": 0,
    "failed_transactions": 1
  },
  "recent_transactions": [...]
}
```

### Customer Analytics
```bash
curl -X GET "http://localhost:8000/api/admin/customers/analytics?days=30" \
  -H "Authorization: Bearer $TOKEN"
```

### Export Customers (CSV)
```bash
curl -X GET http://localhost:8000/api/admin/customers/export \
  -H "Authorization: Bearer $TOKEN" \
  -o customers.csv
```

## 💰 Transaction Endpoints

### List Transactions
```bash
# Basic list
curl -X GET http://localhost:8000/api/admin/transactions \
  -H "Authorization: Bearer $TOKEN"

# Filter by status
curl -X GET "http://localhost:8000/api/admin/transactions?status=paid" \
  -H "Authorization: Bearer $TOKEN"

# Filter by phone
curl -X GET "http://localhost:8000/api/admin/transactions?phone=+254712345678" \
  -H "Authorization: Bearer $TOKEN"

# Date range
curl -X GET "http://localhost:8000/api/admin/transactions?start_date=2026-01-01&end_date=2026-01-31" \
  -H "Authorization: Bearer $TOKEN"

# Amount range
curl -X GET "http://localhost:8000/api/admin/transactions?min_amount=100&max_amount=5000" \
  -H "Authorization: Bearer $TOKEN"

# Combined filters
curl -X GET "http://localhost:8000/api/admin/transactions?status=paid&start_date=2026-01-01&per_page=50" \
  -H "Authorization: Bearer $TOKEN"
```

### Get Transaction Details
```bash
curl -X GET http://localhost:8000/api/admin/transactions/1 \
  -H "Authorization: Bearer $TOKEN"
```

### Transaction Statistics
```bash
curl -X GET "http://localhost:8000/api/admin/transactions/stats?days=30" \
  -H "Authorization: Bearer $TOKEN"
```

### Transactions by Phone
```bash
curl -X GET "http://localhost:8000/api/admin/transactions/by-phone?phone=+254712345678" \
  -H "Authorization: Bearer $TOKEN"
```

### Update Transaction Status
```bash
curl -X PATCH http://localhost:8000/api/admin/transactions/1/status \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{
    "status": "paid",
    "reason": "Payment verified"
  }'
```

### Export Transactions (CSV)
```bash
# All transactions
curl -X GET http://localhost:8000/api/admin/transactions/export \
  -H "Authorization: Bearer $TOKEN" \
  -o transactions.csv

# Filtered export
curl -X GET "http://localhost:8000/api/admin/transactions/export?status=paid&start_date=2026-01-01" \
  -H "Authorization: Bearer $TOKEN" \
  -o paid_transactions.csv
```

## 📝 Activity Log Endpoints

### List Activities
```bash
curl -X GET http://localhost:8000/api/admin/activities \
  -H "Authorization: Bearer $TOKEN"

# Filter by action
curl -X GET "http://localhost:8000/api/admin/activities?action=login" \
  -H "Authorization: Bearer $TOKEN"

# Filter by status
curl -X GET "http://localhost:8000/api/admin/activities?status=success" \
  -H "Authorization: Bearer $TOKEN"

# Date range
curl -X GET "http://localhost:8000/api/admin/activities?start_date=2026-01-01&end_date=2026-01-31" \
  -H "Authorization: Bearer $TOKEN"
```

### Activity Summary
```bash
curl -X GET "http://localhost:8000/api/admin/activities/summary?days=7" \
  -H "Authorization: Bearer $TOKEN"
```

### Activities by Actor
```bash
curl -X GET "http://localhost:8000/api/admin/activities/actor?actor_type=App\\Models\\Admin&actor_id=1&limit=50" \
  -H "Authorization: Bearer $TOKEN"
```

### Get Activity Details
```bash
curl -X GET http://localhost:8000/api/admin/activities/123 \
  -H "Authorization: Bearer $TOKEN"
```

### Export Activities (CSV)
```bash
curl -X GET http://localhost:8000/api/admin/activities/export \
  -H "Authorization: Bearer $TOKEN" \
  -o activities.csv
```

## 👨‍💼 Admin Management Endpoints (SuperAdmin Only)

### List Admins
```bash
curl -X GET http://localhost:8000/api/admin/admins \
  -H "Authorization: Bearer $TOKEN"

# Filter by role
curl -X GET "http://localhost:8000/api/admin/admins?role=admin" \
  -H "Authorization: Bearer $TOKEN"

# Filter by status
curl -X GET "http://localhost:8000/api/admin/admins?status=active" \
  -H "Authorization: Bearer $TOKEN"
```

### Get Admin Details
```bash
curl -X GET http://localhost:8000/api/admin/admins/2 \
  -H "Authorization: Bearer $TOKEN"
```

### Update Admin
```bash
curl -X PUT http://localhost:8000/api/admin/admins/2 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{
    "name": "Updated Name",
    "phone": "+254712345680",
    "role": "manager",
    "permissions": ["view_reports", "manage_customers"]
  }'
```

### Change Admin Password
```bash
curl -X POST http://localhost:8000/api/admin/admins/2/change-password \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{
    "password": "NewSecurePass123!",
    "password_confirmation": "NewSecurePass123!"
  }'
```

### Suspend Admin
```bash
curl -X POST http://localhost:8000/api/admin/admins/2/suspend \
  -H "Authorization: Bearer $TOKEN" \
  -d "reason=User+requested+suspension"
```

### Activate Admin
```bash
curl -X POST http://localhost:8000/api/admin/admins/2/activate \
  -H "Authorization: Bearer $TOKEN"
```

### Get Admin Login History
```bash
curl -X GET "http://localhost:8000/api/admin/admins/2/login-history?limit=50" \
  -H "Authorization: Bearer $TOKEN"
```

## 🔧 Using Postman

### 1. Create Environment
- Variable: `base_url` = `http://localhost:8000/api`
- Variable: `token` = (leave empty, will be set after login)

### 2. Login Request
- **Method**: POST
- **URL**: `{{base_url}}/admin/login`
- **Body** (JSON):
```json
{
  "email": "admin@chapchap.local",
  "password": "password123"
}
```
- **Tests Tab**: Add script to save token
```javascript
var jsonData = pm.response.json();
pm.environment.set("token", jsonData.token);
```

### 3. Dashboard Request
- **Method**: GET
- **URL**: `{{base_url}}/admin/dashboard/overview`
- **Auth Tab**: 
  - Type: Bearer Token
  - Token: `{{token}}`

### 4. Repeat for other endpoints

## 💡 Testing Tips

1. **Save responses**: Use `-o` flag to save outputs
```bash
curl ... -o response.json
```

2. **Pretty print JSON**: Install `jq`
```bash
curl ... | jq
```

3. **Create alias for easier use**:
```bash
alias api='curl -H "Authorization: Bearer $TOKEN" -H "Content-Type: application/json"'
api -X GET http://localhost:8000/api/admin/me
```

4. **Test with different roles**: Login with manager account too
```bash
export MANAGER_TOKEN=$(curl -s -X POST ... | jq -r '.token')
```

5. **Test error cases**: Try invalid data
```bash
curl -X POST http://localhost:8000/api/admin/login \
  -H "Content-Type: application/json" \
  -d '{"email": "invalid@email.com", "password": "wrong"}'
```

## 📋 Test Checklist

- [ ] Login with superadmin account
- [ ] Get current admin info
- [ ] View dashboard overview
- [ ] List customers
- [ ] Search for customer
- [ ] Get customer details
- [ ] List transactions
- [ ] Filter transactions by status
- [ ] Get transaction details
- [ ] Update transaction status
- [ ] View activity logs
- [ ] Get activity summary
- [ ] Export customers (CSV)
- [ ] Export transactions (CSV)
- [ ] List admins (SuperAdmin)
- [ ] Update admin details (SuperAdmin)
- [ ] Suspend/activate admin (SuperAdmin)
- [ ] Logout
- [ ] Test with manager account (limited access)

## 🚨 Error Codes

| Code | Meaning | Example |
|------|---------|---------|
| 200 | Success | Request completed successfully |
| 201 | Created | Resource created |
| 400 | Bad Request | Invalid parameters |
| 401 | Unauthorized | Invalid credentials or missing token |
| 403 | Forbidden | Insufficient permissions |
| 404 | Not Found | Resource doesn't exist |
| 422 | Unprocessable Entity | Validation error |
| 500 | Server Error | Internal server error |

## 📞 Support

- See **ADMIN_SYSTEM.md** for complete API reference
- See **SETUP_GUIDE.md** for setup instructions
- Check responses for detailed error messages

---

**Happy Testing!** 🎉  
**Last Updated**: January 14, 2026
