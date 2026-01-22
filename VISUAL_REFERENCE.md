# 🎨 Dashboard Visual Reference Guide

## Color Palette Reference

### Primary Colors

```
Deep Charcoal (Background)
Hex: #0F1419
RGB: 15, 20, 25
Usage: Main page background, darkest elements

Charcoal Light (Cards)
Hex: #1A1F2E
RGB: 26, 31, 46
Usage: Sidebar, card backgrounds, secondary surface

Charcoal Lighter (Hover)
Hex: #252C3C
RGB: 37, 44, 60
Usage: Hover states, active elements
```

### Accent Colors

```
Electric Blue (Primary Action)
Hex: #00D9FF
RGB: 0, 217, 255
Usage: Links, active states, primary buttons, accents

Electric Blue Light (Highlights)
Hex: #33E5FF
RGB: 51, 229, 255
Usage: Gradient endpoints, light highlights

Electric Blue Dark (Hover)
Hex: #0099CC
RGB: 0, 153, 204
Usage: Button hover states, visited links

Emerald Green (Success)
Hex: #00E5A0
RGB: 0, 229, 160
Usage: Success badges, positive trends, "online" status

Emerald Green Dark (Hover)
Hex: #00B87D
RGB: 0, 184, 125
Usage: Success button hovers
```

### Context Colors

```
Warning Yellow
Hex: #FFB800
RGB: 255, 184, 0
Usage: Pending status, caution alerts

Danger Red
Hex: #FF6B6B
RGB: 255, 107, 107
Usage: Failed status, errors, danger actions

Text Primary (White)
Hex: #FFFFFF
RGB: 255, 255, 255
Usage: Main text on dark backgrounds

Text Secondary
Hex: #B0B8C1
RGB: 176, 184, 193
Usage: Secondary text, descriptions

Text Tertiary (Muted)
Hex: #7A8390
RGB: 122, 131, 144
Usage: Labels, disabled text, hints
```

---

## Typography Scale

```
Display (Page Titles)
Font: Montserrat, Bold (700)
Size: 32px
Line Height: 1.2
Usage: Page titles, main headings
Example: "Network Dashboard"

Section Title
Font: Montserrat, Bold (700)
Size: 18px
Line Height: 1.3
Usage: Card titles, section headers
Example: "Revenue Analytics"

Metric Value
Font: Montserrat, Bold (700)
Size: 32px
Line Height: 1.0
Usage: Large numbers in metric cards
Example: "2,450,000"

Body Large
Font: Inter, Regular (400)
Size: 14px
Line Height: 1.6
Usage: Main content text

Body Small
Font: Inter, Regular (400)
Size: 13px
Line Height: 1.5
Usage: Secondary text, descriptions

Label
Font: Inter, SemiBold (600)
Size: 12px
Line Height: 1.3
Text Transform: UPPERCASE
Letter Spacing: 0.5px
Usage: Metric labels, badge text
Example: "TOTAL CUSTOMERS"

Caption
Font: Inter, Medium (500)
Size: 12px
Line Height: 1.4
Usage: Timestamps, helper text
```

---

## Component Sizes

### Cards
```
Width: 100% (responsive)
Min Height: 120px
Padding: 24px
Border Radius: 16px
Box Shadow: 0 20px 40px rgba(0, 217, 255, 0.1) on hover
```

### Buttons
```
Height: 40px minimum
Padding: 10px 16px
Border Radius: 8px
Font Size: 14px
Font Weight: 500
Gap Between Icon & Text: 8px

States:
- Default: Full opacity
- Hover: Elevated +4px, enhanced shadow
- Active: Pressed effect (1px scale down)
- Disabled: 50% opacity, no pointer
```

### Input Fields
```
Height: 40px
Padding: 12px 16px
Border Radius: 8px
Font Size: 14px
Border: 1px solid rgba(0, 217, 255, 0.1)
Border on Focus: 1px solid #00D9FF
Background on Focus: rgba(0, 217, 255, 0.1)
```

### Badges
```
Height: Auto (min 20px)
Padding: 6px 12px
Border Radius: 20px (pill shape)
Font Size: 12px
Font Weight: 600
Border: 1px solid (context color @ 0.3 opacity)
Background: Context color @ 0.2 opacity
```

### Avatars
```
Standard:
- Width/Height: 32px
- Font Size: 12px
- Border Radius: 50%

Large:
- Width/Height: 48px
- Font Size: 14px
- Border Radius: 50%

Small:
- Width/Height: 24px
- Font Size: 10px
- Border Radius: 50%
```

---

## Spacing Scale (8px base unit)

```
xs: 4px   (0.5 unit)
sm: 8px   (1 unit)
md: 16px  (2 units)
lg: 24px  (3 units)
xl: 32px  (4 units)
2xl: 40px (5 units)

Grid Gap: 20px (2.5 units)
Padding (cards): 24px (3 units)
Padding (page): 40px (5 units)
Margin (sections): 40px (5 units)
```

---

## Border Radius Scale

```
sm: 6px   (buttons, subtle curves)
md: 8px   (inputs, modals)
lg: 12px  (medium elements)
xl: 16px  (main cards)
full: 20px (badges, avatars, pills)
```

---

## Shadow System

```
sm: 0 2px 4px rgba(0, 0, 0, 0.1)
md: 0 4px 8px rgba(0, 0, 0, 0.15)
lg: 0 8px 16px rgba(0, 0, 0, 0.2)
xl: 0 20px 40px rgba(0, 217, 255, 0.1)
glow: 0 20px 40px rgba(0, 217, 255, 0.15)

Usage:
- sm: Small UI elements
- md: Dropdown menus
- lg: Modals, floating elements
- xl: Card hover state
- glow: Electric blue glow effect
```

---

## Animation Timings

```
Fast: 0.15s ease
Base: 0.3s ease (standard transition)
Slow: 0.6s ease (page load animations)

Easing Functions:
- ease: Smooth throughout
- ease-in: Accelerates at end
- ease-out: Decelerates at start
- cubic-bezier(0.4, 0, 0.2, 1): Custom smooth
```

---

## Glassmorphism Recipe

```css
background: rgba(255, 255, 255, 0.05);      /* 5% white overlay */
backdrop-filter: blur(10px);                 /* Frosted glass effect */
border: 1px solid rgba(255, 255, 255, 0.1); /* 10% white border */
```

### When to use:
- Cards and containers
- Modals and dialogs
- Panels and sidebars
- Overlays

### Visual Effect:
- Creates sense of depth
- Looks premium and modern
- Works perfectly with dark mode
- GPU-accelerated on modern browsers

---

## Gradient Colors

### Primary Gradient
```css
background: linear-gradient(135deg, #00D9FF 0%, #00E5A0 100%);
-webkit-background-clip: text;
-webkit-text-fill-color: transparent;
background-clip: text;
```
Usage: Page titles, headings

### Card Hover Gradient
```css
background: linear-gradient(135deg, 
    rgba(0, 217, 255, 0.1) 0%, 
    rgba(0, 229, 160, 0.05) 100%);
```
Usage: Card backgrounds on hover

### Button Gradient
```css
background: linear-gradient(135deg, #00D9FF 0%, #33E5FF 100%);
```
Usage: Primary action buttons

---

## Status Indicators

### Success (Paid/Completed)
```
Badge Background: rgba(0, 229, 160, 0.2)
Badge Text: #00E5A0
Badge Border: rgba(0, 229, 160, 0.3)
Icon: ✓ or ●
```

### Warning (Pending)
```
Badge Background: rgba(255, 184, 0, 0.2)
Badge Text: #FFB800
Badge Border: rgba(255, 184, 0, 0.3)
Icon: ○ or ⏱
```

### Error (Failed)
```
Badge Background: rgba(255, 107, 107, 0.2)
Badge Text: #FF6B6B
Badge Border: rgba(255, 107, 107, 0.3)
Icon: ✕ or ⚠
```

### Info (Neutral)
```
Badge Background: rgba(0, 217, 255, 0.2)
Badge Text: #00D9FF
Badge Border: rgba(0, 217, 255, 0.3)
Icon: ℹ or ●
```

---

## Animation Reference

### Pulse Animation
```css
@keyframes pulse {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.5;
        transform: scale(1.2);
    }
}
```
Duration: 2s, Infinite
Usage: Active users indicator, live status

### Fade-In Animation
```css
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
```
Duration: 0.6s
Delay: Staggered 0.1s-0.4s per element
Usage: Page load, card entrance

### Hover Elevation
```css
transition: transform 0.3s ease, box-shadow 0.3s ease;

:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 40px rgba(0, 217, 255, 0.1);
}
```
Usage: Card hover, button hover

---

## Chart Styling

### Line Chart (Revenue)
```
Line Color: #00D9FF (Electric Blue)
Line Width: 3px
Fill Color: rgba(0, 217, 255, 0.1)
Point Radius: 6px
Point Hover Radius: 8px
Tension: 0.4 (smooth curves)
```

### Bar Chart
```
Bar Fill: rgba(0, 217, 255, 0.2)
Bar Border: #00D9FF
Bar Border Width: 2px
```

### Grid Lines
```
Grid Color: rgba(0, 217, 255, 0.05)
Grid Width: 1px
```

### Axes Text
```
Color: #7A8390 (Text Tertiary)
Font: Inter, 12px
Font Weight: 400
```

---

## Icon Guidelines

### Size Scale
```
xs: 16px  (small labels)
sm: 18px  (menu items, inline)
md: 24px  (buttons, headers)
lg: 32px  (icons only)
xl: 48px  (hero/large displays)
```

### Color Usage
```
Primary: #00D9FF (Electric Blue)
Success: #00E5A0 (Emerald Green)
Warning: #FFB800 (Yellow)
Error: #FF6B6B (Red)
Text: #B0B8C1 (Text Secondary)
Disabled: #7A8390 (Text Tertiary)
```

### Recommended Icons
- Dashboard: 📊
- Connections: 🌐
- Users: 👥
- Packages: 📦
- Transactions: 💳
- Activity: 📋
- Settings: ⚙️
- Alert: ⚠️
- Success: ✓
- Error: ✕

---

## Responsive Breakpoints

```
4K / Extra Large: 1400px+
└─ 4 metric columns
└─ 2 column chart layout
└─ Full table visible

Desktop: 1024px - 1399px
└─ 2 metric columns
└─ 1 column charts
└─ Full table visible

Tablet: 768px - 1023px
└─ 1 metric column
└─ 1 column layout
└─ Table scrolls horizontally

Mobile: <768px
└─ Single column everything
└─ Sidebar becomes menu
└─ Touch-friendly sizes (48px min)
```

---

## Dark Mode Implementation

All colors designed for dark backgrounds. Light mode variant available via CSS variable override:

```css
:root.light-mode {
    --charcoal: #FFFFFF;
    --charcoal-light: #F5F7FA;
    --text-primary: #0F1419;
    --text-secondary: #4A5568;
    --border-color: rgba(0, 0, 0, 0.1);
    --glass-bg: rgba(0, 0, 0, 0.02);
}
```

---

## Quick Implementation Checklist

When creating new components, ensure:

- [ ] Colors from palette only
- [ ] Spacing in multiples of 8px
- [ ] Border radius follows scale
- [ ] Font sizes match typography
- [ ] Shadows use standard system
- [ ] Animations use base 0.3s timing
- [ ] Hover states defined
- [ ] Mobile responsive layout
- [ ] Glassmorphism on cards
- [ ] High contrast for accessibility
- [ ] Consistent spacing (24px padding)
- [ ] Proper status badge colors

---

**Visual Reference v1.0 | Production Ready | Last Updated: January 14, 2026**
