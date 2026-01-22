# Captive Portal - Quick Setup Guide

## What Was Implemented

A complete captive portal system for the ChapChap Internet WiFi hotspot that:

✅ Redirects unauthenticated users to a login page  
✅ Displays all available packages with pricing and duration  
✅ Requires phone number and package selection  
✅ Creates customer and transaction records  
✅ Shows session details and countdown timer  
✅ Automatically expires sessions based on package duration  
✅ Tracks connections and usage  

## Getting Started

### 1. Ensure Database Tables Exist

Run migrations to create required tables:

```bash
php artisan migrate
```

### 2. Create Test Packages (Optional)

Add packages via the admin panel or use seed data:

```bash
php artisan db:seed
```

### 3. Test the Portal

1. Start the Laravel development server:
   ```bash
   php artisan serve
   ```

2. Open browser to `http://localhost:8000/portal`

3. You should see the login page with packages

### 4. Configure for Production

For a real WiFi hotspot setup, you'll need:

1. **Network Configuration**
   - Configure AP to redirect all traffic to portal
   - Set portal URL in WiFi settings
   - Example: Add `captive-portal.html` in WiFi AP settings pointing to your portal

2. **DNS Configuration**
   - Redirect DNS queries to portal initially
   - Standard ports: 80 (HTTP), 443 (HTTPS)

3. **SSL/HTTPS**
   - Install SSL certificate
   - Update portal URLs to use HTTPS
   - Configure Laravel to trust proxy

4. **Session Storage**
   - For production, use database sessions instead of files:
     ```bash
     php artisan session:table
     php artisan migrate
     ```
   - Update `.env`: `SESSION_DRIVER=database`

## File Locations

```
app/Http/Controllers/CaptivePortalController.php        ← Main logic
app/Http/Middleware/CheckPortalAuthentication.php       ← Session validation
resources/views/portal/login.blade.php                  ← Login page
resources/views/portal/success.blade.php                ← Success page
routes/web.php                                           ← Routes configuration
CAPTIVE_PORTAL_GUIDE.md                                 ← Full documentation
```

## Key Features

### Login Page (`/portal`)
- Phone number input
- Package selection with details
- Responsive design
- Error handling

### Success Page (`/portal/success`)
- Session countdown timer
- Connection details
- Package information
- Browse internet / Disconnect buttons

### API Endpoint (`/portal/check-status`)
- JSON status check
- Session validation
- Time remaining calculation

## Common Tasks

### Add a New Package

1. Go to admin panel: `/admin/packages`
2. Click "Create Package"
3. Fill in details:
   - Name: e.g., "30 Minutes - 5Mbps"
   - Price: TZS amount
   - Duration: 30 minutes
   - Speed: 5 Mbps
   - Check "Active" and set Status to "active"
4. Save

### View Active Connections

Admin panel: `/admin/hotspot`

### Check Transaction History

Admin panel: `/admin/transactions`

### Customize Appearance

Edit CSS in:
- `resources/views/portal/login.blade.php` (line 17-20)
- `resources/views/portal/success.blade.php` (line 18-21)

Main colors:
- Primary: `#667eea` (Purple-blue)
- Secondary: `#764ba2` (Purple)

## How It Works

### User Flow

1. User connects to WiFi hotspot
2. Browser attempts to access any URL
3. Redirected to `/portal` (login page)
4. Enters phone number and selects package
5. System creates customer and transaction records
6. Session created with expiration time
7. Shown success page with countdown timer
8. Internet access granted
9. Session expires after package duration

### Backend Process

```
1. GET /portal
   → Show login form with available packages

2. POST /portal/authenticate
   → Validate inputs
   → Create/find customer
   → Create transaction
   → Store session
   → Redirect to success

3. GET /portal/success
   → Check session is valid
   → Display package details
   → Show countdown timer

4. GET /portal/check-status (JSON)
   → Verify session active
   → Return time remaining
   → Auto-redirect if expired

5. POST /portal/disconnect
   → Clear session
   → Redirect to login
```

## Testing Checklist

- [ ] Login page displays correctly
- [ ] Packages are listed
- [ ] Phone number validation works
- [ ] Can submit form successfully
- [ ] Success page shows correct details
- [ ] Countdown timer works
- [ ] Can disconnect and return to login
- [ ] Session expires after correct time
- [ ] Error messages display properly
- [ ] Mobile responsive design works

## Troubleshooting

**Problem**: Portal page not loading
- **Solution**: Check routes in `routes/web.php` are correct

**Problem**: Packages not showing
- **Solution**: Create packages in admin panel first, ensure they're active

**Problem**: Phone number validation fails
- **Solution**: Use format `0XX XXX XXXX` or `+255XX XXX XXXX`

**Problem**: Session expires immediately
- **Solution**: Check package duration_minutes is set and > 0

**Problem**: Timer shows wrong time
- **Solution**: Verify server time is correct, check timezone in `.env`

## Next Steps

1. ✅ Portal is functional
2. Setup WiFi AP to redirect traffic to portal
3. Configure SSL/HTTPS for security
4. Add payment integration
5. Setup monitoring and analytics
6. Configure data usage limits
7. Add advanced features

## Production Deployment

For production use:

1. Use HTTPS only
2. Configure database sessions
3. Setup rate limiting on authentication
4. Add logging for monitoring
5. Configure proper error handling
6. Setup backup system
7. Monitor session storage
8. Implement data retention policy

## Support & Documentation

- Full documentation: See `CAPTIVE_PORTAL_GUIDE.md`
- Admin panel: `/admin` (for managing packages, users, transactions)
- API documentation: Check `ENDPOINTS.md`

---

**Status**: ✅ Captive Portal Implementation Complete

Users connecting to the WiFi hotspot will now be presented with a professional login page requiring phone number and package selection before gaining internet access.
