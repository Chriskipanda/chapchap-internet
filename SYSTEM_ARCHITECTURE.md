# ChapChap Internet - System Architecture

## Complete System Flow

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                        CHAPCHAP INTERNET SYSTEM                             │
│                      (End-to-End Architecture)                              │
└─────────────────────────────────────────────────────────────────────────────┘

                         ┌──────────────────────┐
                         │   CUSTOMER (USER)    │
                         └──────────┬───────────┘
                                    │
                    ┌───────────────┴───────────────┐
                    │                               │
            ┌───────▼────────┐          ┌──────────▼──────┐
            │  FLUTTER APP   │          │  WEB BROWSER    │
            │ (Mobile)       │          │  (Admin URL)    │
            └───────┬────────┘          └──────────┬──────┘
                    │                               │
         ┌──────────┼──────────┬──────────┬────────┘
         │          │          │          │
         ▼          ▼          ▼          ▼
    ┌────────────────────────────────────────┐
    │      LARAVEL BACKEND (Port 8000)       │
    │      http://127.0.0.1:8000             │
    ├────────────────────────────────────────┤
    │                                        │
    │   REST API Layer                       │
    │   ├─ /api/admin/login                  │
    │   ├─ /api/admin/dashboard/*            │
    │   ├─ /api/admin/customers              │
    │   ├─ /api/admin/transactions           │
    │   ├─ /api/hotspot/*                    │
    │   └─ ... (20+ endpoints)               │
    │                                        │
    │   Web Views (Blade Templates)          │
    │   ├─ /admin/dashboard                  │
    │   ├─ /admin/admins                     │
    │   ├─ /admin/customers                  │
    │   ├─ /admin/transactions               │
    │   ├─ /admin/hotspot                    │
    │   ├─ /admin/activities                 │
    │   └─ /admin/packages                   │
    │                                        │
    └────────────────┬───────────────────────┘
                     │
                     ▼
          ┌──────────────────────┐
          │  MySQL Database      │
          │  (chapchap_internet) │
          ├──────────────────────┤
          │ ├─ admins            │
          │ ├─ customers         │
          │ ├─ transactions      │
          │ ├─ hotspot_          │
          │ │  connections       │
          │ ├─ packages          │
          │ ├─ activity_logs     │
          │ └─ ... (other tables)│
          └──────────────────────┘
```

---

## 1. CUSTOMER JOURNEY (Flutter App)

```
START
  │
  ▼
┌─────────────────────────┐
│  Open Flutter App       │
│  • Home Tab Selected    │
│  • Load Packages        │
└──────────┬──────────────┘
           │
           ▼
    ┌──────────────┐
    │ Select       │
    │ Package:     │────────┐
    │ • 1 Hour     │        │
    │ • 24 Hours   │ Best   │
    │ • 1 Week     │ Value  │
    └──────┬───────┘        │
           │                │
           ▼                ▼
    ┌─────────────────────┐
    │ Enter Phone Number  │
    │ (e.g., 754123456)   │
    └──────────┬──────────┘
               │
               ▼
    ┌──────────────────────┐
    │ Auto-Detect Provider │
    │ • M-Pesa (74,75,76)  │
    │ • Tigo (71,65,67,77) │
    │ • Airtel (78,68,69)  │
    │ • Halo (62,61)       │
    │ • Azam (73)          │
    └──────────┬───────────┘
               │
               ▼
    ┌──────────────────────┐
    │ Click "PAY & CONNECT"│
    └──────────┬───────────┘
               │
               ▼
    ┌──────────────────────────┐
    │ Payment API Call         │
    │ POST /api/hotspot/       │
    │      connect             │
    └──────────┬───────────────┘
               │
               ▼
    ┌──────────────────────┐
    │ Mobile Money Prompt  │
    │ Sent to Customer     │
    │ Phone                │
    └──────────┬───────────┘
               │
               ▼
    ┌──────────────────────┐
    │ Customer Enters PIN  │
    │ & Completes Payment  │
    └──────────┬───────────┘
               │
               ▼
    ┌──────────────────────────┐
    │ Payment Confirmed        │
    │ Transaction Created      │
    │ Saved to Database        │
    └──────────┬───────────────┘
               │
               ▼
    ┌──────────────────────────┐
    │ Customer Connected!      │
    │ • WiFi Available         │
    │ • Speed Allocated        │
    │ • Time Counter Starts    │
    └──────────┬───────────────┘
               │
               ▼
    ┌──────────────────────────┐
    │ View History             │
    │ • Transaction Logged     │
    │ • Amount Shown           │
    │ • Timestamp Recorded     │
    └──────────┬───────────────┘
               │
               ▼
             END
```

---

## 2. ADMIN MONITORING (Web Dashboard)

```
ADMIN LOGS IN
  │
  ▼
┌──────────────────────────┐
│ http://127.0.0.1:8000    │
│ /admin/login             │
│ Email & Password         │
└────────┬─────────────────┘
         │
         ▼
   ┌─────────────┐
   │ Authorized? │
   └──┬──────┬───┘
      │ Yes  │ No
      ▼      ▼
    ✓      ✗ (Redirect)
    │
    ▼
┌─────────────────────────────────┐
│ Dashboard Overview              │
│ (http://127.0.0.1:8000/admin/   │
│  dashboard)                     │
│                                 │
│ ├─ Stats Cards:                 │
│ │  • Total Customers            │
│ │  • Active Connections         │
│ │  • Revenue Today              │
│ │  • Transactions Today         │
│ │                               │
│ ├─ Charts:                      │
│ │  • Revenue Trend (Line)       │
│ │  • Transaction Distribution   │
│ │  • Customer Growth (Bar)      │
│ │  • Top Packages (Pie)         │
│ │                               │
│ └─ Navigation Sidebar (7 pages):│
│    • Dashboard ⭐ (current)    │
│    • Customers                  │
│    • Transactions               │
│    • Hotspot Connections        │
│    • Activities                 │
│    • Packages                   │
│    • Admins                     │
└─────────────────────────────────┘
         │
    ┌────┴─────────┬──────────┬──────────┬────────┐
    │              │          │          │        │
    ▼              ▼          ▼          ▼        ▼
 Customers    Transactions  Hotspots  Activities Packages
    │              │          │          │        │
    ├─ List        ├─ List    ├─ List   ├─ List  ├─ List
    ├─ Search      ├─ Filter  ├─ Filter ├─ Filter├─ View
    ├─ Details     ├─ Export  ├─ Status ├─ Export└─ Edit
    └─ Export      └─ Stats   └─ Stats  └─ Purge

ADMIN can VIEW REAL-TIME DATA from all customers
& transactions in one unified dashboard!
```

---

## 3. DATA FLOW DIAGRAM

```
┌──────────────────────────────────────────────────────┐
│              DATA FLOW IN SYSTEM                     │
└──────────────────────────────────────────────────────┘

Customer Action              Database              Admin View
─────────────                ────────              ──────────

[Buys Package]
    │
    ├─► API Request ─────────────────────────────┐
    │   POST /api/hotspot/connect                 │
    │   {package_id, phone, provider}             │
    │                                              ▼
    │                                    [Save Transaction]
    │                                              │
    │                                    [Save Connection]
    │                                              │
    │                                    [Update Customer]
    │                                              │
    │                                    [Log Activity]
    │                                              │
    │◄──── Payment Confirmed ────────────────────┘
    │
    └─► Flash Success Message
        Add to History


[Admin Views Dashboard]
    │
    ├─► API Request ──────────────────────┐
    │   GET /api/admin/dashboard/overview  │
    │                                      ▼
    │                            [Query Database]
    │                            SELECT COUNT FROM
    │                            transactions WHERE
    │                            created_at = TODAY
    │
    │◄──── Return JSON ────────────────────
    │      {
    │        total_customers: 150,
    │        active_connections: 45,
    │        total_revenue: 125000,
    │        transactions_today: 23
    │      }
    │
    └─► Display Stats in Real-Time


[Hotspot Active]
    │
    ├─► Monitor Connection ────────────────┐
    │   Track data usage                    │
    │   Check speed limits                  │
    │   Monitor time remaining              ▼
    │                            [Update Connection Record]
    │                            [Update Data Usage]
    │                            [Update Speed Stats]
    │
    └─► Admin sees live
        connection in
        Hotspot tab
```

---

## 4. KEY COMPONENTS

### Frontend (Flutter)
```
lib/
├── main.dart (App entry point)
├── screens/
│   ├── home_screen.dart (Home + History)
│   ├── offers_screen.dart (Offers + Speed Test) [NEW]
│   └── help_screen.dart (Help + Support) [NEW]
├── providers/
│   └── auth_provider.dart (State management)
└── services/
    └── api_service.dart (API communication)
```

### Backend (Laravel)
```
app/Http/Controllers/
├── Admin/
│   ├── Auth/
│   │   ├── LoginController.php
│   │   └── RegisterController.php
│   ├── DashboardController.php
│   ├── AdminManagementController.php
│   ├── CustomerController.php
│   ├── TransactionController.php
│   ├── ActivityController.php
│   └── HotspotConnectionController.php
└── API/
    └── HotspotConnectionController.php

resources/views/
├── admin/
│   ├── dashboard-modern.blade.php
│   ├── admins.blade.php [REDESIGNED]
│   ├── customers.blade.php
│   ├── transactions.blade.php
│   ├── hotspot.blade.php
│   ├── activities.blade.php
│   └── packages.blade.php
└── layouts/
    └── admin.blade.php
```

### Database (MySQL)
```
Tables:
├── admins (id, name, email, role, status, ...)
├── customers (id, phone, provider, ...)
├── transactions (id, customer_id, package_id, amount, status, ...)
├── hotspot_connections (id, customer_id, package_id, started_at, ...)
├── packages (id, name, price, duration, speed, ...)
├── activity_logs (id, actor_id, action, description, ...)
└── ... (other tables)
```

---

## 5. SECURITY LAYERS

```
┌─────────────────────────────────────────┐
│         SECURITY ARCHITECTURE           │
└─────────────────────────────────────────┘

Frontend (Flutter)
├─ Input Validation
│  └─ Phone: Exact 9 digits
│  └─ Provider: Automatic detection
│  └─ Amount: Validated before sending
│
└─ Secure Storage
   └─ Token saved in SharedPreferences
   └─ Auto-refresh on app restart

API Layer (Laravel)
├─ Authentication
│  └─ Sanctum Token-based
│  └─ Bearer token in headers
│
├─ Authorization
│  └─ Role-based (RBAC)
│  └─ Middleware checks
│
└─ Input Validation
   └─ Request validation rules
   └─ Sanitization
   └─ Rate limiting

Database Layer
├─ Encryption
│  └─ Passwords (bcrypt)
│  └─ Sensitive data encrypted
│
├─ Access Control
│  └─ Database user permissions
│  └─ Role-based queries
│
└─ Data Integrity
   └─ ACID transactions
   └─ Foreign key constraints
   └─ Unique indexes
```

---

## 6. DEPLOYMENT ARCHITECTURE

```
┌─────────────────────────────────────────────┐
│           PRODUCTION DEPLOYMENT             │
└─────────────────────────────────────────────┘

Internet
  │
  ├─────► [CDN] (Static assets)
  │
  └─────► [Load Balancer]
           │
           ├─────► [Web Server 1]
           ├─────► [Web Server 2]
           └─────► [Web Server 3]
                   │
                   ▼
           [Laravel Application]
           ├─ Queue Worker
           ├─ Cache (Redis)
           └─ Session Store
                   │
                   ▼
           [Database Cluster]
           ├─ Primary (Master)
           └─ Replica (Slave)
                   │
                   ▼
           [Backup Storage]
           └─ Daily backups

Monitoring & Logging
├─ Application Logs → Logging Service
├─ Error Tracking → Sentry/New Relic
├─ Performance Monitoring → DataDog
└─ Uptime Monitoring → StatusCake
```

---

## Summary

```
┌────────────────────────────────────────────────┐
│        SYSTEM INTEGRATION SUMMARY              │
├────────────────────────────────────────────────┤
│                                                │
│ ✅ Customer App (Flutter)                     │
│    └─ 4 Tabs, Modern UI, Payment Ready       │
│                                                │
│ ✅ Admin Dashboard (Laravel Web)              │
│    └─ 7 Pages, Professional Design, Live Data│
│                                                │
│ ✅ Backend API                                │
│    └─ 20+ Endpoints, Secure, Scalable        │
│                                                │
│ ✅ Database Integration                       │
│    └─ Real-time Data, ACID Transactions      │
│                                                │
│ ✅ End-to-End Flow                            │
│    └─ Customer → Payment → Admin → Connected │
│                                                │
│ Status: 🟢 PRODUCTION READY                  │
│                                                │
└────────────────────────────────────────────────┘
```

---

**System Architecture Document**  
**Last Updated:** January 14, 2026  
**Version:** 1.0.0  
**Status:** ✅ Production Ready
