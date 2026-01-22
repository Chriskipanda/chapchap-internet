# Professional SaaS UI - Quick Reference Guide

## 🎨 Color System At A Glance

```
Primary: bg-white (Main areas)
Secondary: bg-slate-50 (Alt sections, cards)
Text: text-zinc-900 (Primary), text-zinc-600 (Secondary)
Accent: #6366f1 (Indigo - All interactive elements)
Border: border-slate-200 (All dividers)
```

## 📱 Responsive Breakpoints

- **Mobile** (< 768px): Bottom nav, slide-over menu, single column
- **Desktop** (≥ 768px): Fixed sidebar, multi-column grids, desktop header

## 🧭 Navigation Structure

### Desktop (md: ≥ 768px)
- Fixed sidebar: 280px width on left
- Header: 64px at top with page title
- Content: Scrollable main area with ml-80 offset

### Mobile (< 768px)
- Sticky header: 56px with hamburger menu
- Slide-over menu: Full-screen navigation
- Bottom nav: 64px bar with 4 main sections

## 📊 Common Component Patterns

### Stat Card
```html
<div class="bg-slate-50 rounded-xl p-6 border border-slate-200">
    <p class="text-sm font-semibold text-zinc-600 mb-2">Label</p>
    <p class="text-3xl font-bold text-zinc-900">2,847</p>
    <p class="text-xs text-green-600 font-semibold mt-3">↑ 12% trend</p>
</div>
```

### Data Table
```html
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-200 bg-slate-50/50">
                <th class="px-6 py-4 text-left font-semibold">Header</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            <tr class="hover:bg-slate-50/50">
                <td class="px-6 py-4">Data</td>
            </tr>
        </tbody>
    </table>
</div>
```

### Primary Button
```html
<button class="px-6 py-3 bg-accent text-white rounded-lg font-semibold hover:bg-accent/90 transition-colors">
    Primary Action
</button>
```

### Status Badge
```html
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
    <span class="w-1.5 h-1.5 bg-green-600 rounded-full"></span>
    Active
</span>
```

## 🎯 Layout Grid

### Stat Cards Grid
- Mobile: 1 column
- Tablet: 2 columns (`md:grid-cols-2`)
- Desktop: 4 columns (`lg:grid-cols-4`)
- Spacing: `gap-4`

### Content Sections
- Single column: Full width
- Two column: `lg:grid-cols-3 gap-4` (2/3 + 1/3 split)

## 🖼️ Typography

- Font: Inter (Google Fonts)
- Headers: `font-semibold tracking-tight`
- Body: `font-normal`
- Sizes: `text-sm`, `text-base`, `text-lg`, `text-2xl`, `text-3xl`

## ✨ Spacing Standards

- Card padding: `p-6` (24px)
- Table padding: `px-6 py-4` (24px/16px)
- Section gap: `space-y-6` (24px)
- Grid gap: `gap-4` (16px)
- Element gap: `gap-2` to `gap-6` depending on context

## 🎛️ State Management

### Navigation Active State
```blade
@if(request()->routeIs('admin.dashboard'))
    bg-slate-50 text-accent font-semibold
@else
    text-zinc-600 hover:bg-slate-50
@endif
```

### Button States
```
Normal: bg-accent text-white
Hover: hover:bg-accent/90
Disabled: disabled:opacity-50
Loading: (add spinner/indicator)
```

## 🔧 Custom Configuration (Tailwind)

Located in `layouts/admin.blade.php`:

```javascript
tailwind.config = {
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'sans-serif']
            },
            colors: {
                accent: '#6366f1'
            }
        }
    }
}
```

## 📄 Page Checklist When Creating New Pages

- [ ] Extend `layouts.admin`
- [ ] Set `page_title` section
- [ ] Use `space-y-6` for main container
- [ ] Follow stat card grid pattern for metrics
- [ ] Use data table component for lists
- [ ] Add search/filter bar for tables
- [ ] Include action buttons (Add, Edit, Delete)
- [ ] Add pagination for large lists
- [ ] Test mobile responsiveness
- [ ] Verify accent color consistency
- [ ] Check hover states on interactive elements

## 🚀 Routes at a Glance

```
Dashboard: route('admin.dashboard')
Customers: route('admin.customers')
Packages: route('admin.packages')
Transactions: route('admin.transactions')
Hotspot/Live: route('admin.hotspot')
Devices: route('admin.devices.index')
Logout: route('admin.logout') [POST]
```

## 📱 Mobile Navigation Links

**Bottom Nav (4 sections):**
1. Home → Dashboard
2. Users → Customers
3. Packages → Packages
4. Money → Transactions

**Slide-Over Menu (6 full links):**
- All 6 main navigation routes
- Same styling as desktop sidebar
- Close on navigation click

## 🎨 Color Reference By Component

| Component | Background | Text | Border |
|-----------|-----------|------|--------|
| Cards | bg-slate-50 | text-zinc-900 | border-slate-200 |
| Tables | bg-white | text-zinc-900 | border-slate-200 |
| Buttons (Primary) | bg-accent | text-white | — |
| Buttons (Secondary) | bg-white | text-zinc-700 | border-slate-200 |
| Badge (Active) | bg-green-100 | text-green-700 | — |
| Badge (Pending) | bg-yellow-100 | text-yellow-700 | — |
| Badge (Error) | bg-red-100 | text-red-700 | — |
| Inputs | bg-white | text-zinc-900 | border-slate-200 |
| Inputs (Focus) | bg-white | text-zinc-900 | focus:ring-accent |

## 🔍 Common Issues & Fixes

**Issue:** Bottom nav overlapping content on mobile
- **Fix:** Add `pb-20` to main content container on mobile

**Issue:** Sidebar text not fitting at smaller resolutions
- **Fix:** Use `truncate` class on long text items

**Issue:** Table horizontal scroll on mobile
- **Fix:** Wrap table in `<div class="overflow-x-auto"></div>`

**Issue:** Hamburger menu not closing after click
- **Fix:** Ensure mobile-menu click handler closes overlay

**Issue:** Accent color not consistent
- **Fix:** Check Tailwind config has `accent: '#6366f1'`

## 📚 File Locations

- Layout: `resources/views/layouts/admin.blade.php` (290+ lines)
- Dashboard: `resources/views/admin/dashboard.blade.php`
- Customers: `resources/views/admin/customers.blade.php`
- Other pages: `resources/views/admin/*.blade.php`

---

**Version:** 1.0
**Last Updated:** Current Session
**Status:** Production Ready
