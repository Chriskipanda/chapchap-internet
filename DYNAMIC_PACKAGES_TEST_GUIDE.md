# Dynamic Packages - Quick Testing Guide

## Prerequisites
- Laravel backend running: `php artisan serve` (runs on http://127.0.0.1:8000)
- Flutter app ready to launch
- Admin dashboard accessible

## Testing Steps

### 1. Verify Backend API Works

**Check if API endpoint is accessible:**
```bash
curl http://127.0.0.1:8000/api/public/packages
```

**Expected Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "1 Hour",
      "price": 500,
      "price_formatted": "500 TZS",
      ...
    }
  ],
  "count": 3
}
```

---

### 2. Test Flutter App Package Loading

**Step 1:** Start the backend
```bash
cd backend
php artisan serve
```

**Step 2:** Launch the Flutter app
```bash
flutter run
```

**Step 3:** Check Flutter logs for package loading
Look for debug output like:
```
I/flutter: Packages loaded successfully: 3 packages
```

**Step 4:** Visual Check
- App should show package selection cards
- Cards should load without hardcoded data errors
- Skeleton loaders should appear briefly while loading

---

### 3. Test Admin Package Management

**Step 1:** Open Admin Dashboard
Navigate to: `http://127.0.0.1:8000/admin/packages`

**Step 2:** Create a Test Package
- Fill in all required fields
- Use distinct colors (e.g., Red: #FF0000)
- Set as "Popular" 
- Save the package

**Step 3:** Reload Flutter App
- Pull-to-refresh or restart the app
- **Verify:** New package appears in the list with correct colors

**Step 4:** Update Package Details
- Edit an existing package in admin
- Change price or speed
- **Verify:** Changes reflect in Flutter app after reload

**Step 5:** Deactivate Package
- Set package `active` field to false
- **Verify:** Package disappears from Flutter app

---

### 4. Test Error Handling

**Test 1: API Unavailable**
- Stop the backend server
- Restart the Flutter app
- **Expected:** App should use fallback hardcoded packages and remain functional

**Test 2: Network Error**
- Enable airplane mode on device
- Restart the Flutter app
- **Expected:** Fallback packages displayed, no crash

**Test 3: Empty Response**
- Deactivate all packages in admin
- Restart the Flutter app
- **Expected:** Show "No packages available" message (or fallback packages)

---

### 5. Test Package Selection and Payment

**Step 1:** Select a Package
- Tap any package card
- **Expected:** Card shows selection border with package color

**Step 2:** Enter Phone Number
- Type a valid phone number
- **Expected:** Mobile provider detected, pay button enabled

**Step 3:** Initiate Payment
- Tap "Pay" button
- **Expected:** Proceeds to payment flow with selected package

---

### 6. Verify Color and Styling

**In Admin Dashboard:**
- Open packages management
- Check each package's color fields:
  - `color` (Primary color)
  - `gradient_from` (Gradient start)
  - `gradient_to` (Gradient end)

**In Flutter App:**
- Package cards should display with these colors
- Selection border should match package color
- Gradient should appear in circular icon background

---

### 7. Performance Test

**Measure Load Time:**
```dart
// Time how long packages take to load
Stopwatch sw = Stopwatch()..start();
await _loadPackages();
print('Packages loaded in ${sw.elapsedMilliseconds}ms');
```

**Expected:** < 1000ms (1 second) for 3-5 packages

---

### 8. Data Validation Test

**Verify all fields in Flutter app:**
- Package ID matches database
- Name displays correctly
- Price shows formatted currency
- Duration label shows (e.g., "1 Hour")
- Speed label shows (e.g., "5 Mbps")
- Popular badge shows when `is_popular: true`

---

## Common Issues & Solutions

| Issue | Cause | Solution |
|-------|-------|----------|
| "No packages available" | API returns empty | Check database, verify packages have `active: true` |
| Wrong colors displayed | Hex color format incorrect | Verify colors in admin use format `#RRGGBB` |
| Skeleton loader loops | API request never completes | Check network connection, backend server status |
| App crashes on load | Missing null checks | Update home_screen.dart with latest code |
| Old hardcoded packages show | API fallback triggered | Check backend logs for errors |

---

## Debug Commands

**Check database packages:**
```bash
php artisan tinker
>>> App\Models\Package::where('active', true)->get()
```

**Clear Flutter cache:**
```bash
flutter clean
flutter pub get
flutter run
```

**View Backend Logs:**
```bash
# If running with: php artisan serve
# Logs appear in terminal output
# Check for SQL errors or PHP exceptions
```

**Enable Flutter Network Debugging:**
Add to pubspec.yaml:
```yaml
dependencies:
  http: ^1.1.0
  logger: ^1.4.0
```

---

## Success Criteria

✅ **All of the following should be true:**

- [ ] Backend API returns packages in correct JSON format
- [ ] Flutter app loads packages on startup without errors
- [ ] Package cards display with correct colors and data
- [ ] Skeleton loader shows while fetching
- [ ] Admin can create new packages
- [ ] New packages appear in app after reload
- [ ] Admin can edit packages
- [ ] Changes appear in app after reload
- [ ] Admin can deactivate packages
- [ ] Deactivated packages disappear from app
- [ ] App doesn't crash when API is unavailable
- [ ] Fallback packages display properly
- [ ] Payment flow works with dynamic packages
- [ ] Performance is acceptable (< 1 second load time)

---

## Next Steps After Testing

1. **Performance Optimization:**
   - Add package caching for offline support
   - Implement package refresh mechanism

2. **Admin Features:**
   - Add package search/filter
   - Bulk operations (activate/deactivate multiple)

3. **User Features:**
   - Show purchase history with package name and price
   - Allow viewing package details before purchase

4. **Analytics:**
   - Track which packages are most popular
   - Monitor conversion rates per package

---

## Support

If tests fail, check:
1. Backend server is running
2. Database migrations completed
3. Packages exist and `active: true`
4. Colors are valid hex format
5. Flutter app has internet access

