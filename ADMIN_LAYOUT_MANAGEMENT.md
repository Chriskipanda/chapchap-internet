# Admin Layout Component Management Guide

## Overview
The admin layout has been refactored into separate, manageable components for better organization and maintainability. Each major section (Header, Sidebar, Footer) now has its own view file and CSS file.

---

## Directory Structure

```
resources/
├── views/
│   ├── layouts/
│   │   └── admin.blade.php          # Main layout file (includes components)
│   └── components/
│       ├── admin-header.blade.php   # Header component
│       ├── admin-sidebar.blade.php  # Sidebar component
│       └── admin-footer.blade.php   # Footer component
└── css/
    ├── admin-header.css             # Header styles
    ├── admin-sidebar.css            # Sidebar styles
    └── admin-footer.css             # Footer styles
```

---

## Component Details

### 1. **Header Component** (`admin-header.blade.php`)

**Location:** `resources/views/components/admin-header.blade.php`

**Purpose:** Displays the page title, theme toggle, and logout button

**Contains:**
- Hamburger menu toggle button (mobile only)
- Page title (dynamic via `@yield('page_title')`)
- Theme toggle button (Dark/Light mode)
- Logout button with form

**Styling:** `resources/css/admin-header.css`

**How to modify:**
- To add new action buttons, add them inside the `.admin-actions` div
- To change button styling, edit `admin-header.css`
- Mobile/Desktop responsive styles are handled automatically

**Example - Add a new button:**
```blade
<div class="admin-actions">
    <!-- Existing buttons -->
    
    <!-- New button -->
    <button class="admin-btn" title="New Action">
        <i class="fas fa-icon"></i> New Action
    </button>
</div>
```

---

### 2. **Sidebar Component** (`admin-sidebar.blade.php`)

**Location:** `resources/views/components/admin-sidebar.blade.php`

**Purpose:** Displays navigation menu with collapsible behavior

**Contains:**
- ChapChap logo with icon
- Navigation menu with 8 links:
  - Dashboard
  - Customers
  - Transactions
  - Packages
  - Devices
  - Live Connections
  - Activity Log
  - Admin Panel

**Styling:** `resources/css/admin-sidebar.css`

**How to modify:**
- To add new menu items, add new `<li>` elements in the `.admin-menu`
- Active page detection: The `class` attribute uses Laravel's `request()->routeIs()` helper
- To change sidebar width, modify `.admin-sidebar { width: 280px; }` (desktop) or media queries (mobile)

**Example - Add new menu item:**
```blade
<li>
    <a href="{{ route('admin.new-route') }}" class="{{ request()->routeIs('admin.new-route') ? 'active' : '' }}">
        <i class="fas fa-new-icon"></i>
        <span>New Page</span>
    </a>
</li>
```

**Collapsed state behavior:**
- Desktop (>768px): User can toggle collapse, shows only icons when collapsed
- Mobile (≤768px): Sidebar hides completely, hamburger opens/closes it

---

### 3. **Footer Component** (`admin-footer.blade.php`)

**Location:** `resources/views/components/admin-footer.blade.php`

**Purpose:** Displays copyright and quick links

**Contains:**
- Copyright text with dynamic year
- Quick links: Privacy Policy, Terms of Service, Support
- Responsive layout

**Styling:** `resources/css/admin-footer.css`

**How to modify:**
- To add new links, add them to `.footer-links`
- To change footer text, edit the `<p>` tag content

**Example - Add a new footer link:**
```blade
<a href="#">Link Text</a>
<span class="separator">•</span>
```

---

## Main Layout File (`admin.blade.php`)

**Location:** `resources/views/layouts/admin.blade.php`

**Key sections:**
1. **CSS Variables** - Theme colors (light & dark mode)
2. **Global Styles** - Shared styles, animations, responsive design
3. **HTML Structure** - Uses `@include()` to include components
4. **JavaScript** - Alpine.js controller for state management

**Component includes:**
```blade
<!-- Sidebar Component -->
@include('components.admin-sidebar')

<!-- Header Component -->
@include('components.admin-header')

<!-- Footer Component -->
@include('components.admin-footer')
```

---

## Styling System

### CSS Variables (Defined in `admin.blade.php`)

Light mode (default):
```css
--bg-primary: #FFFFFF
--bg-secondary: #F8F9FA
--text-primary: #1A1A1A
--electric-blue: #6D28D9
--emerald-green: #F97316
```

Dark mode (when `body.dark-mode`):
```css
--bg-primary: #0F1419
--bg-secondary: #1A1F2E
--text-primary: #FFFFFF
```

**Usage in component CSS files:**
```css
.element {
    background: var(--bg-primary);
    color: var(--text-primary);
    border: 1px solid var(--border-color);
}
```

---

## Responsive Breakpoints

All components include responsive CSS for these breakpoints:

| Breakpoint | Device | Header | Sidebar | Main Content |
|------------|--------|--------|---------|--------------|
| > 1024px   | Desktop | Full title | 280px wide, collapsible | Full width with left margin |
| 768px-1024px | Tablet | Adjusted font | 240px wide | Adjusted padding |
| 480px-768px | Mobile | Hamburger visible | Horizontal menu (hidden/shown) | Full width |
| 360px-480px | Small phone | Compact header | Compact menu | Minimal padding |
| < 360px    | Tiny phone | Ultra-compact | Ultra-compact | Extra padding reduction |

---

## State Management (Alpine.js)

The main layout uses Alpine.js for reactive components:

```javascript
function adminController() {
    return {
        isDarkMode: boolean,           // Theme toggle state
        sidebarCollapsed: boolean,     // Sidebar collapse state
        isMobile: boolean,             // Responsive state
        
        toggleTheme() { /* ... */ },   // Toggle dark/light mode
        toggleSidebar() { /* ... */ }, // Toggle sidebar
        handleMainClick() { /* ... */ } // Close sidebar on mobile navigation
    };
}
```

**LocalStorage persistence:**
- `adminTheme` - Stores 'light' or 'dark'
- `adminSidebarCollapsed` - Stores 'true' or 'false' (desktop only)

---

## How to Modify Each Component

### To update the Header:
1. Edit `resources/views/components/admin-header.blade.php` for HTML
2. Edit `resources/css/admin-header.css` for styles
3. Changes reflect automatically on all pages

### To update the Sidebar:
1. Edit `resources/views/components/admin-sidebar.blade.php` for menu items
2. Edit `resources/css/admin-sidebar.css` for styles
3. Test active menu item detection with `request()->routeIs()`

### To update the Footer:
1. Edit `resources/views/components/admin-footer.blade.php` for content
2. Edit `resources/css/admin-footer.css` for styles

### To update global styles:
1. Edit `resources/views/layouts/admin.blade.php` `<style>` section
2. This affects layout container, main content area, and theme variables

---

## Adding New Pages

To add a new admin page:

1. **Create route** in `routes/web.php`:
```php
Route::get('/admin/new-page', [AdminWebController::class, 'newPage'])->name('admin.new-page');
```

2. **Create view** extending the layout:
```blade
@extends('layouts.admin')

@section('page_title', 'New Page Title')

@section('content')
    <!-- Your content here -->
@endsection
```

3. **Add sidebar menu item**:
```blade
<!-- In resources/views/components/admin-sidebar.blade.php -->
<li>
    <a href="{{ route('admin.new-page') }}" class="{{ request()->routeIs('admin.new-page') ? 'active' : '' }}">
        <i class="fas fa-icon"></i>
        <span>New Page</span>
    </a>
</li>
```

---

## Dark Mode Implementation

Dark mode is toggle-able via the button in the header. The state is:
1. Managed by Alpine.js: `isDarkMode` variable
2. Applied to body: `body.dark-mode` class
3. Persisted in localStorage: `adminTheme`

CSS variables automatically adjust when dark mode is active:
```css
body.dark-mode {
    --bg-primary: #0F1419;
    --text-primary: #FFFFFF;
}
```

All component CSS files reference these variables, so they work in both light and dark modes automatically.

---

## Mobile-First Approach

All components are designed mobile-first:
1. Mobile styles are base styles
2. Desktop styles are added in `@media` queries
3. Hamburger menu appears at breakpoint 768px
4. Sidebar behavior changes based on screen size

---

## Quick Reference

| Component | File | CSS File | Purpose |
|-----------|------|----------|---------|
| Header | `admin-header.blade.php` | `admin-header.css` | Title, theme, logout |
| Sidebar | `admin-sidebar.blade.php` | `admin-sidebar.css` | Navigation menu |
| Footer | `admin-footer.blade.php` | `admin-footer.css` | Copyright & links |
| Layout | `admin.blade.php` | Internal CSS | Container & globals |

---

## Troubleshooting

**Issue:** Component doesn't display
- Ensure the component file exists at correct path
- Check `@include()` path matches the file location
- Verify component syntax in main layout

**Issue:** Styles not applying
- Check CSS variable spelling
- Ensure responsive breakpoint applies to current screen size
- Clear browser cache
- Run `php artisan cache:clear`

**Issue:** Sidebar not toggling
- Verify Alpine.js is loaded
- Check browser console for JavaScript errors
- Ensure `x-data="adminController()"` is on `<body>` tag

**Issue:** Dark mode not working
- Check if `body.dark-mode` class is being added
- Verify CSS variables are defined in `:root`
- Inspect element in DevTools to confirm class presence

---

## File Locations Summary

```
Admin System Files:
├── resources/views/layouts/admin.blade.php        ← Main layout (include components)
├── resources/views/components/
│   ├── admin-header.blade.php                      ← Header component
│   ├── admin-sidebar.blade.php                     ← Sidebar component
│   └── admin-footer.blade.php                      ← Footer component
├── resources/css/
│   ├── admin-header.css                            ← Header styles
│   ├── admin-sidebar.css                           ← Sidebar styles
│   └── admin-footer.css                            ← Footer styles
└── resources/views/
    ├── dashboard.blade.php                         ← Example using layout
    ├── customers.blade.php                         ← Example using layout
    └── ... (other admin pages)
```

---

## Best Practices

1. **Always use CSS variables** for colors - ensures dark mode compatibility
2. **Include responsive breakpoints** in CSS files - test on multiple screen sizes
3. **Use semantic HTML** - improves accessibility
4. **Keep components focused** - one component = one responsibility
5. **Test on mobile** - use browser DevTools responsive mode
6. **Clear cache** after changes - PHP artisan cache:clear
7. **Check route names** - ensure `request()->routeIs()` names match routes

---

Generated: January 15, 2026
System: ChapChap WiFi Admin Panel
