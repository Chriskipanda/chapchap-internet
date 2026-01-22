# WiFi AP Configuration Guide for Captive Portal

## Overview

To implement the captive portal on your WiFi hotspot, your Access Point (AP) needs to redirect users to the portal. This guide covers common WiFi AP configuration methods.

---

## Standard Captive Portal Setup Methods

### Method 1: DNS Redirection (Recommended)

**How it works:**
1. User connects to WiFi
2. User opens browser and tries to visit any URL
3. DNS query gets redirected to your server
4. Browser receives your portal page
5. After authentication, user can access internet normally

**Configuration:**

1. **Set Portal IP Address**
   - Log into WiFi AP admin panel (usually 192.168.1.1)
   - Find "Captive Portal" or "Guest Portal" settings
   - Set "Portal IP" or "Portal URL" to your server IP
   - Example: `http://192.168.1.50/portal`

2. **Enable Portal Detection**
   - Enable "Captive Portal" feature
   - Set Portal IP: Your server IP or domain
   - Auth Type: HTTP redirect

3. **Configure DNS**
   - Set DHCP DNS to point to your server
   - Or use AP's built-in DNS redirection
   - Redirect unknown domains to portal

### Method 2: Hotspot Gateway Redirection

Many modern WiFi APs have built-in hotspot features:

**Common AP Brands & Setup:**

#### TP-Link
1. Go to Admin > Hotspot > Common Settings
2. Enable "Portal"
3. Set Portal Server: Your server IP/domain
4. Portal URL: `http://your-ip:8000/portal`
5. Enable "DHCP" for auto IP assignment
6. Save and apply

#### Mikrotik (RouterOS)
```
/ip hotspot
  set enabled=yes
  set addresses-per-mac=1
  set identity=chapchap-hotspot
  set login-path=/portal

/ip hotspot user profile
  add name=default idle-timeout=1h keepalive-timeout=none

/ip hotspot walled-garden ip
  add disabled=no dst-address=your-server-ip
```

#### Ubiquiti (UniFi)
1. Login to UniFi Controller
2. Go to Networks
3. Create new "Guest" network
4. Enable "Hotspot" under "Guest Policy"
5. Set "Redirect HTTPS" enabled
6. Set "Authentication" to "Hotspot"
7. Configure Portal URL
8. Save

#### Cisco Meraki
1. Go to Security & SD-WAN > Hotspot
2. Enable Hotspot
3. Add "Captive Portal"
4. Set Portal URL: Your server
5. Authentication Type: Sponsored
6. Add portal server credentials

#### Netgear Insight
1. Administration > Guest Control
2. Enable Guest Portal
3. Set Portal Type: "Custom"
4. Portal Server: Your IP
5. Port: 8000 (if using default)

#### D-Link
1. Admin > Portal > Setup
2. Enable Portal
3. Portal Server: Your server IP
4. Portal Page: `/portal`
5. Enable HTTP redirect

### Method 3: HTTP Redirect Method

Some APs support HTTP redirect:

1. **Enable HTTP Redirect**
   - Usually found in AP admin settings
   - Under "Hotspot" or "Portal" section

2. **Set Redirect Target**
   - Configure to redirect all HTTP requests to: 
   - `http://your-server-ip:8000/portal`

3. **Whitelist Portal Server**
   - Ensure your server IP is whitelisted
   - Prevent redirect loops

### Method 4: Using Captive Portal Detection

Modern devices use captive portal detection:

1. **Implement Detection Endpoints**
   - Add endpoint for `http://captive.apple.com/hotspot-detect.html`
   - Add endpoint for `http://connectivitycheck.gstatic.com/generate_204`
   - Redirect to portal

2. **Configure in Laravel Routes:**

```php
// Add to routes/web.php
Route::get('/hotspot-detect.html', function() {
    return redirect()->route('portal.login');
});

Route::get('/generate_204', function() {
    return redirect()->route('portal.login');
});

// Also support Microsoft captive portal detection
Route::get('/ncsi.txt', function() {
    return redirect()->route('portal.login');
});
```

---

## Network Diagram

```
┌─────────────┐
│   WiFi AP   │
├─────────────┤
│ DHCP Server │
│ DNS Server  │
│  Firewall   │
└──────┬──────┘
       │
       ├─── (Redirect DNS/HTTP to Server)
       │
       ▼
┌─────────────────────────┐
│  Laravel Server         │
│  http://server:8000     │
├─────────────────────────┤
│ /portal           (Login)│
│ /portal/success   (Success)
│ /portal/status    (API)  │
└─────────────────────────┘
       │
       │ (After Auth)
       │
       ▼
┌─────────────┐
│   Internet  │
└─────────────┘
```

---

## Step-by-Step Configuration Example: TP-Link Archer C7

1. **Access Admin Panel**
   - Open browser: `http://192.168.0.1`
   - Default username: `admin`
   - Default password: `admin`

2. **Navigate to Hotspot**
   - Menu: Advanced > Hotspot

3. **Enable Hotspot**
   - Check "Enable Hotspot"
   - Hotspot Name: Hotspot

4. **Configure Portal**
   - Portal Server Address: Your server IP (e.g., 192.168.1.50)
   - Portal Server Port: 8000
   - Portal Server Type: HTTP
   - Auth Server: Same as Portal

5. **Configure DHCP**
   - DHCP: Enabled
   - DNS1: Your server IP
   - DNS2: 8.8.8.8

6. **Save Settings**
   - Click "Save"
   - Reboot if necessary

7. **Test**
   - Connect to WiFi from device
   - Open browser
   - Should be redirected to portal

---

## Advanced Configuration

### Firewall Rules

Configure AP firewall to:

```
1. Allow traffic from WiFi clients to Server:8000
2. Block WiFi clients from accessing Internet gateway
3. After portal auth, whitelist client MAC/IP
4. Redirect all unauthenticated HTTP traffic
5. Allow HTTPS redirect
```

Example firewall rules (pseudocode):
```
# Unauthenticated users
source: WiFi clients
destination: ANY except Server:8000
action: DENY

# After authentication (by MAC/IP)
source: Authenticated clients
destination: ANY
action: ALLOW

# DNS redirection
source: WiFi clients
destination: ANY port 53
action: REDIRECT to Server
```

### DNS Configuration

**Option 1: Redirect Unknown Domains**
```
*.* → Your Server IP
except: your-domain.com → Real DNS
```

**Option 2: DHCP-assigned DNS**
```
DHCP Option 6 (DNS Servers): Your Server IP
```

**Option 3: Local DNS Server**
- Setup dnsmasq or bind9
- Redirect all domains to portal initially
- After auth, resolve normally

### SSL/HTTPS Configuration

For production, use HTTPS:

1. **Get SSL Certificate**
   - Use Let's Encrypt (free)
   - Generate certificate

2. **Configure Laravel**
   - Update `.env`: `APP_URL=https://your-domain`
   - Configure SSL in web server

3. **Configure AP**
   - Set Portal URL to HTTPS
   - Portal Protocol: HTTPS
   - Port: 443

4. **Update Portal Routes**
   ```php
   // In portal controller
   Route::prefix('portal')
        ->middleware('force.https')
        ->group(function() {
            // routes here
        });
   ```

---

## Troubleshooting

### Issue: Portal Not Opening

**Check:**
1. AP can reach server (ping test)
2. Server is running (`php artisan serve`)
3. Portal routes are correct in `routes/web.php`
4. AP portal settings point to correct server

**Fix:**
```bash
# Restart Laravel
php artisan serve

# Test connectivity from AP
ping your-server-ip

# Check firewall
# Allow port 8000 (or 80/443 for production)
```

### Issue: Users Can't See Portal

**Causes:**
1. DNS not configured
2. HTTP redirect not enabled
3. Firewall blocking requests
4. Wrong portal URL

**Fix:**
1. Verify DNS points to server
2. Check AP portal settings
3. Disable firewall temporarily to test
4. Use `http://server-ip:8000/portal` directly

### Issue: Portal Works but No Internet After Login

**Causes:**
1. AP firewall not configured
2. Client MAC not whitelisted
3. Session not created properly
4. Routes not configured

**Fix:**
1. Configure AP firewall rules
2. Check session storage
3. Review Laravel logs
4. Verify network routing

### Issue: Users Redirected Back to Portal

**Causes:**
1. Session not being saved
2. Portal check running on every request
3. Middleware not configured
4. Session driver issue

**Fix:**
1. Use database sessions for reliability
2. Check `.env` SESSION_DRIVER
3. Review middleware configuration
4. Check storage/logs for errors

---

## Testing Checklist

- [ ] AP is powered on and configured
- [ ] Server is running and accessible from AP network
- [ ] Portal URL is set correctly in AP
- [ ] DHCP is assigning IPs to clients
- [ ] DNS is configured (or redirect working)
- [ ] Firewall is not blocking port 8000
- [ ] Can access portal directly: `http://server:8000/portal`
- [ ] Phone number validation works
- [ ] Packages display correctly
- [ ] Authentication succeeds
- [ ] Session countdown shows
- [ ] Internet access works after auth
- [ ] Disconnect function works
- [ ] Session expires correctly

---

## Production Deployment

For production WiFi hotspot:

1. **Use HTTPS (Port 443)**
   ```bash
   # Install SSL certificate
   sudo certbot certonly --standalone -d your-domain.com
   
   # Configure in web server
   ```

2. **Use Database Sessions**
   ```bash
   php artisan session:table
   php artisan migrate
   # Update .env: SESSION_DRIVER=database
   ```

3. **Run Laravel in Background**
   ```bash
   # Use supervisord or systemd
   sudo systemctl enable chapchap-portal
   sudo systemctl start chapchap-portal
   ```

4. **Configure Logging**
   ```
   # Monitor connections
   tail -f storage/logs/laravel.log
   ```

5. **Setup Backup**
   - Backup database regularly
   - Backup config files
   - Keep recovery procedures

---

## Support

For AP-specific help:
- TP-Link: https://support.tp-link.com/
- Mikrotik: https://wiki.mikrotik.com/
- Ubiquiti: https://help.ubnt.com/
- Cisco: https://www.cisco.com/c/en/us/support/
- Netgear: https://www.netgear.com/support/
- D-Link: https://support.dlink.com/

---

**Next Steps:**
1. Identify your AP model
2. Follow the configuration steps above
3. Test portal locally first
4. Deploy and test with real users
5. Monitor connections and transactions
