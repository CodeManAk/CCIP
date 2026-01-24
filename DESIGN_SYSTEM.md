# Court Case Information Portal - Design System & UI/UX Specification
## Professional Judicial Platform Design Guide

---

## 📋 Table of Contents

1. [Design Philosophy](#design-philosophy)
2. [Color Palette & Semantics](#color-palette--semantics)
3. [Typography System](#typography-system)
4. [Spacing & Layout Grid](#spacing--layout-grid)
5. [Component Library](#component-library)
6. [Page Layouts by Role](#page-layouts-by-role)
7. [Accessibility & WCAG Compliance](#accessibility--wcag-compliance)
8. [Responsive Design Breakpoints](#responsive-design-breakpoints)

---

## 🏛️ Design Philosophy

### Core Principles

**Authority & Trust**
- Solid, professional color palette without vibrant hues
- Clean typography hierarchy
- Consistent spacing and alignment
- No playful or casual elements

**Transparency**
- Clear information architecture
- Visible status indicators
- Explicit action outcomes
- Clear form validation

**Accessibility First**
- WCAG 2.1 AA compliance minimum
- Keyboard navigation throughout
- Sufficient color contrast (7:1 for critical elements)
- Clear focus states

**Government-Grade Professionalism**
- Resembles official government portals (PACER, state courts)
- Neutral, unbiased visual presentation
- Serious, calm tone
- Official seal/emblem integration

---

## 🎨 Color Palette & Semantics

### Primary Colors (Trust & Authority)

```
JUDICIAL NAVY (Primary)
HEX: #0F172A
RGB: 15, 23, 42
Usage: Main nav, headers, primary buttons, sidebars
Feeling: Authoritative, trustworthy, formal

SLATE GRAY (Secondary)
HEX: #475569
RGB: 71, 85, 105
Usage: Body text, secondary elements, borders
Feeling: Professional, neutral, readable

CHARCOAL (Tertiary)
HEX: #1E293B
RGB: 30, 41, 59
Usage: Dark accents, emphasis, contrast
Feeling: Serious, official
```

### Accent Colors (Judicial Gold)

```
JUDICIAL GOLD (Accent - Sparingly Used)
HEX: #B8860B
RGB: 184, 134, 11
Usage: Dividers, badges, small highlights, court emblem
Opacity: Typically 30-40% for subtle effect
Feeling: Distinguished, authentic, official seal

LIGHT GOLD (Accent Light)
HEX: #F4E4C1
RGB: 244, 228, 193
Usage: Background tints, very subtle highlights
Opacity: Background only, never text
Feeling: Warm, official, archival paper
```

### Semantic Status Colors

```
SUCCESS - Muted Green
HEX: #047857
RGB: 4, 120, 87
Light: #ECFDF5 (background)
Dark: #022C1E (text)
Usage: Approved, Disposed, Granted, Completed

WARNING - Amber / Golden
HEX: #B45309
RGB: 180, 83, 9
Light: #FFFBEB (background)
Dark: #78350F (text)
Usage: Pending, In Progress, Action Needed, Scheduled

ERROR - Deep Red
HEX: #DC2626
RGB: 220, 38, 38
Light: #FEE2E2 (background)
Dark: #7F1D1D (text)
Usage: Rejected, Closed, Error, Missing Document

INFO - Slate Blue
HEX: #3B82F6
RGB: 59, 130, 246
Light: #EFF6FF (background)
Dark: #1E40AF (text)
Usage: Information, New Item, Notification, Help

NEUTRAL - Gray Scale
#F3F4F6 - Off-white background
#E5E7EB - Light borders
#D1D5DB - Medium borders
#6B7280 - Light text / disabled
#374151 - Placeholder text
```

### Color Contrast Reference

| Element | Color 1 | Color 2 | Contrast Ratio | WCAG |
|---------|---------|---------|----------------|------|
| Primary Button Text | White | Judicial Navy | 11.8:1 | AAA |
| Body Text | Slate Gray | Off-white | 7.2:1 | AAA |
| Link Text | Slate Blue | Off-white | 6.8:1 | AA |
| Disabled Text | Light Gray | Off-white | 4.5:1 | AA |
| Gold Badge | Judicial Gold | Off-white | 3.2:1 | AA |

---

## 📝 Typography System

### Font Families

**Serif Stack (Headings - Authority & Formality)**
```css
font-family: "Georgia", "Cambria", "Times New Roman", serif;
```
Usage: Page titles, case numbers, section headers
Reason: Traditional, official, law-like feel

**Sans-Serif Stack (Body - Modern & Readable)**
```css
font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", 
             "Roboto", "Oxygen", "Ubuntu", "Cantarell", 
             "Fira Sans", "Droid Sans", "Helvetica Neue", 
             sans-serif;
```
Usage: Body text, labels, UI elements
Reason: Highly readable, modern, accessible

### Type Scale

| Level | Element | Size | Weight | Line Height | Letter Spacing | Usage |
|-------|---------|------|--------|-------------|----------------|-------|
| H1 | Page Title | 32px | 700 (Bold) | 1.2 | -0.5px | Portal main title |
| H2 | Section Header | 24px | 700 (Bold) | 1.3 | -0.3px | Major sections |
| H3 | Subsection | 20px | 600 (Semi-Bold) | 1.4 | 0px | Case details |
| H4 | Minor Heading | 16px | 600 (Semi-Bold) | 1.5 | 0px | Form labels |
| H5 | Tag / Badge | 12px | 600 (Semi-Bold) | 1.4 | 0.5px | Status labels |
| Body | Default Text | 15px | 400 (Regular) | 1.6 | 0px | Case info, descriptions |
| Caption | Small Text | 13px | 400 (Regular) | 1.5 | 0.25px | Helper text, dates |
| Code | Monospace | 14px | 400 (Regular) | 1.5 | 0px | Document references |

### Typography Hierarchy Examples

```
[H1 - Serif, Bold, 32px]
Court Case Information Portal

[H2 - Serif, Bold, 24px, Gold underline]
My Cases

[H3 - Sans, Semi-Bold, 20px]
Case No. CR-2026-001234

[Body - Sans, Regular, 15px]
This is the body text for case descriptions and information.
High readability with 1.6 line height for accessibility.

[Caption - Sans, Regular, 13px, Gray]
Last updated: January 25, 2026 | Status: Active
```

---

## 📐 Spacing & Layout Grid

### Base Spacing Unit: 8px

All spacing should be multiples of 8px for consistency.

```
8px    - xs  (small gaps, component padding)
16px   - sm  (standard padding, margins)
24px   - md  (section spacing)
32px   - lg  (major sections)
40px   - xl  (full page margins)
48px   - 2xl (large gaps)
```

### Container & Grid System

```css
/* Max-width containers */
.container-fluid { width: 100%; }
.container-xl     { max-width: 1280px; margin: 0 auto; }
.container-lg     { max-width: 1024px; margin: 0 auto; }
.container-md     { max-width: 768px; margin: 0 auto; }

/* Grid system */
.grid {
  display: grid;
  gap: 24px;
  grid-template-columns: repeat(12, 1fr);
}

/* Common layouts */
.grid-2-col   { grid-template-columns: 1fr 1fr; gap: 24px; }
.grid-3-col   { grid-template-columns: 1fr 1fr 1fr; gap: 24px; }
.grid-4-col   { grid-template-columns: repeat(4, 1fr); gap: 16px; }
.grid-sidebar { grid-template-columns: 280px 1fr; gap: 32px; }
```

### Padding & Margin Scale

```
Elements:
- Small cards:    16px padding
- Standard cards: 24px padding
- Forms:          24px-32px padding
- Containers:     40px-48px padding

Vertical rhythm:
- Section spacing: 32px
- Subsection:      24px
- Component gap:   16px
```

---

## 🧩 Component Library

### 1. Header / Navigation Bar

```css
.navbar {
  background-color: #0F172A;
  color: white;
  padding: 16px 40px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  position: sticky;
  top: 0;
  z-index: 100;
}

.navbar-brand {
  font-size: 20px;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 12px;
}

.navbar-emblem {
  width: 40px;
  height: 40px;
  background: rgba(184, 134, 11, 0.2);
  border-radius: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #B8860B;
}

.nav-links {
  display: flex;
  gap: 32px;
  margin-left: auto;
  align-items: center;
}

.nav-link {
  color: rgba(255, 255, 255, 0.8);
  text-decoration: none;
  font-weight: 500;
  transition: color 0.2s;
  padding: 8px 0;
  border-bottom: 2px solid transparent;
}

.nav-link:hover {
  color: white;
  border-bottom-color: #B8860B;
}

.nav-link.active {
  color: white;
  border-bottom-color: #B8860B;
}

.user-menu {
  display: flex;
  align-items: center;
  gap: 16px;
  padding-left: 16px;
  border-left: 1px solid rgba(255, 255, 255, 0.2);
}
```

**Header Component Specifications**
- Height: 64px
- Sticky positioning at top
- Always visible across all pages
- Includes: Logo, Navigation, User Menu
- Shadow: Subtle (0 2px 8px)
- Contains: Search bar (on public page), User dropdown (authenticated)

### 2. Sidebar Navigation

```css
.sidebar {
  width: 280px;
  background-color: #F3F4F6;
  border-right: 1px solid #E5E7EB;
  padding: 32px 0;
  height: calc(100vh - 64px);
  position: sticky;
  top: 64px;
  overflow-y: auto;
}

.sidebar-section {
  padding: 0 16px 24px;
}

.sidebar-title {
  font-size: 12px;
  font-weight: 600;
  color: #6B7280;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin-bottom: 12px;
  padding: 0 16px;
}

.sidebar-item {
  padding: 12px 16px;
  margin: 4px 8px;
  color: #475569;
  text-decoration: none;
  border-radius: 6px;
  display: flex;
  align-items: center;
  gap: 12px;
  transition: all 0.2s;
}

.sidebar-item:hover {
  background-color: #E5E7EB;
  color: #0F172A;
}

.sidebar-item.active {
  background-color: #DBEAFE;
  color: #1E40AF;
  border-left: 4px solid #3B82F6;
  padding-left: 12px;
}

.sidebar-icon {
  width: 20px;
  height: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
}
```

**Sidebar Specifications**
- Width: 280px (fixed)
- Sticky position below header
- Max height: viewport - header
- Sections: Clear grouping with titles
- Icons: 20x20px, left-aligned
- Active state: Left border + background color
- Collapsible on mobile (< 768px)

### 3. Card Component

```css
.card {
  background: white;
  border: 1px solid #E5E7EB;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  transition: all 0.2s;
}

.card:hover {
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  border-color: #D1D5DB;
}

.card-header {
  padding: 24px;
  border-bottom: 1px solid #F3F4F6;
  background-color: #FAFBFC;
}

.card-body {
  padding: 24px;
}

.card-footer {
  padding: 16px 24px;
  border-top: 1px solid #F3F4F6;
  background-color: #FAFBFC;
  display: flex;
  gap: 12px;
  justify-content: flex-end;
}

/* Card Variants */
.card-primary { border-left: 4px solid #3B82F6; }
.card-success { border-left: 4px solid #047857; }
.card-warning { border-left: 4px solid #B45309; }
.card-danger  { border-left: 4px solid #DC2626; }
.card-neutral { border-left: 4px solid #D1D5DB; }
```

**Card Specifications**
- Corner radius: 8px
- Default padding: 24px
- Border: 1px light gray
- Subtle shadow on rest, elevated on hover
- Status indicator: Left border (4px)
- No transition animation, instant state changes

### 4. Buttons

```css
/* Primary Button */
.btn-primary {
  background-color: #0F172A;
  color: white;
  padding: 12px 24px;
  border: none;
  border-radius: 6px;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.btn-primary:hover {
  background-color: #1E293B;
  box-shadow: 0 4px 12px rgba(15,23,42,0.2);
}

.btn-primary:active {
  transform: translateY(1px);
}

.btn-primary:disabled {
  background-color: #D1D5DB;
  cursor: not-allowed;
  box-shadow: none;
}

/* Secondary Button */
.btn-secondary {
  background-color: transparent;
  color: #0F172A;
  border: 2px solid #0F172A;
  padding: 10px 22px;
  border-radius: 6px;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-secondary:hover {
  background-color: #F3F4F6;
  border-color: #1E293B;
}

/* Tertiary Button (Subtle) */
.btn-tertiary {
  background-color: transparent;
  color: #475569;
  border: none;
  padding: 8px 16px;
  border-radius: 4px;
  font-size: 15px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-tertiary:hover {
  background-color: #E5E7EB;
  color: #1E293B;
}

/* Size Variants */
.btn-lg { padding: 16px 32px; font-size: 16px; }
.btn-sm { padding: 8px 16px; font-size: 13px; }
.btn-xs { padding: 6px 12px; font-size: 12px; }

/* Status Buttons */
.btn-success { background-color: #047857; }
.btn-warning { background-color: #B45309; }
.btn-danger  { background-color: #DC2626; }
```

**Button Specifications**
- Primary: Dark navy, white text, hover shadow
- Secondary: Navy border, transparent bg
- Tertiary: No border, subtle background
- Padding: 12px 24px (standard)
- Border radius: 6px
- Font weight: 600 (semi-bold)
- No all-caps text

### 5. Form Elements

```css
/* Input Fields */
.form-group {
  margin-bottom: 24px;
  display: flex;
  flex-direction: column;
}

.form-label {
  font-size: 15px;
  font-weight: 600;
  color: #1E293B;
  margin-bottom: 8px;
  display: flex;
  align-items: center;
  gap: 4px;
}

.form-label-required::after {
  content: "*";
  color: #DC2626;
}

.form-control {
  padding: 12px 16px;
  border: 1px solid #D1D5DB;
  border-radius: 6px;
  font-size: 15px;
  font-family: inherit;
  transition: all 0.2s;
  background-color: white;
}

.form-control:focus {
  outline: none;
  border-color: #0F172A;
  box-shadow: 0 0 0 3px rgba(15,23,42,0.1);
}

.form-control:disabled {
  background-color: #F3F4F6;
  color: #9CA3AF;
  cursor: not-allowed;
}

.form-control::placeholder {
  color: #9CA3AF;
}

/* Text Area */
.form-textarea {
  min-height: 120px;
  resize: vertical;
}

/* Select */
.form-select {
  appearance: none;
  padding-right: 40px;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23475569' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 12px center;
  padding-right: 36px;
}

/* Checkbox & Radio */
.form-checkbox,
.form-radio {
  width: 18px;
  height: 18px;
  cursor: pointer;
  accent-color: #0F172A;
}

/* Help Text */
.form-help {
  font-size: 13px;
  color: #6B7280;
  margin-top: 6px;
}

.form-error {
  font-size: 13px;
  color: #DC2626;
  margin-top: 6px;
}

.form-success {
  font-size: 13px;
  color: #047857;
  margin-top: 6px;
}

/* Error State */
.form-control.error {
  border-color: #DC2626;
  box-shadow: 0 0 0 3px rgba(220,38,38,0.1);
}
```

**Form Specifications**
- Label: Semi-bold, 15px
- Input padding: 12px 16px
- Border radius: 6px
- Focus: Navy border + subtle shadow
- Error: Red border + red text
- Spacing: 24px between groups
- Required indicator: Red asterisk

### 6. Status Badges

```css
.badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 12px;
  border-radius: 4px;
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.badge-success {
  background-color: #ECFDF5;
  color: #022C1E;
  border: 1px solid #A7F3D0;
}

.badge-warning {
  background-color: #FFFBEB;
  color: #78350F;
  border: 1px solid #FCD34D;
}

.badge-danger {
  background-color: #FEE2E2;
  color: #7F1D1D;
  border: 1px solid #FECACA;
}

.badge-info {
  background-color: #EFF6FF;
  color: #1E40AF;
  border: 1px solid #BFDBFE;
}

.badge-neutral {
  background-color: #F3F4F6;
  color: #374151;
  border: 1px solid #D1D5DB;
}
```

**Badge Specifications**
- Padding: 6px 12px
- Font size: 12px (tiny)
- Font weight: 600
- Text transform: Uppercase
- Colored border + background combination
- Common usage: Case status, hearing status

### 7. Data Table

```css
.data-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 15px;
  color: #1E293B;
  margin-top: 16px;
}

.data-table thead {
  background-color: #F3F4F6;
  border-bottom: 2px solid #E5E7EB;
}

.data-table th {
  padding: 16px;
  text-align: left;
  font-weight: 600;
  color: #374151;
  font-size: 13px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.data-table td {
  padding: 16px;
  border-bottom: 1px solid #E5E7EB;
}

.data-table tbody tr:hover {
  background-color: #F9FAFB;
}

.data-table tbody tr:last-child td {
  border-bottom: none;
}

/* Sortable Header */
.data-table th.sortable {
  cursor: pointer;
  user-select: none;
  position: relative;
  padding-right: 24px;
}

.data-table th.sortable::after {
  content: "⇅";
  position: absolute;
  right: 8px;
  opacity: 0.3;
}

.data-table th.sort-asc::after {
  content: "↑";
  opacity: 1;
}

.data-table th.sort-desc::after {
  content: "↓";
  opacity: 1;
}

/* Alternating rows */
.data-table tbody tr:nth-child(even) {
  background-color: #FAFBFC;
}

/* Table wrapper for horizontal scroll */
.table-wrapper {
  overflow-x: auto;
  border: 1px solid #E5E7EB;
  border-radius: 8px;
}
```

**Table Specifications**
- Header: Gray background, uppercase labels
- Row height: 56px (with 16px padding top/bottom)
- Hover: Very subtle background change
- Sortable columns: Visual indicator (arrow)
- Alternating rows: Subtle striping for readability
- Responsive: Horizontal scroll on mobile

### 8. Modals & Dialogs

```css
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.modal {
  background: white;
  border-radius: 12px;
  box-shadow: 0 20px 60px rgba(0,0,0,0.2);
  max-width: 600px;
  width: 90%;
  max-height: 90vh;
  overflow-y: auto;
  animation: slideUp 0.3s ease-out;
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.modal-header {
  padding: 24px;
  border-bottom: 1px solid #E5E7EB;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.modal-title {
  font-size: 20px;
  font-weight: 700;
  color: #0F172A;
}

.modal-close {
  background: none;
  border: none;
  font-size: 24px;
  cursor: pointer;
  color: #6B7280;
}

.modal-body {
  padding: 24px;
}

.modal-footer {
  padding: 16px 24px;
  border-top: 1px solid #E5E7EB;
  background-color: #FAFBFC;
  display: flex;
  gap: 12px;
  justify-content: flex-end;
}
```

**Modal Specifications**
- Max width: 600px
- Overlay: 50% dark overlay
- Animation: Slide up from bottom
- Close button: Top right corner
- Footer: Right-aligned buttons

### 9. Alerts & Notifications

```css
.alert {
  padding: 16px 20px;
  border-radius: 6px;
  border-left: 4px solid;
  margin-bottom: 16px;
  display: flex;
  gap: 12px;
  align-items: flex-start;
}

.alert-success {
  background-color: #ECFDF5;
  border-left-color: #047857;
  color: #022C1E;
}

.alert-warning {
  background-color: #FFFBEB;
  border-left-color: #B45309;
  color: #78350F;
}

.alert-danger {
  background-color: #FEE2E2;
  border-left-color: #DC2626;
  color: #7F1D1D;
}

.alert-info {
  background-color: #EFF6FF;
  border-left-color: #3B82F6;
  color: #1E40AF;
}

.alert-icon {
  font-size: 20px;
  flex-shrink: 0;
}

.alert-content {
  flex: 1;
}

.alert-title {
  font-weight: 600;
  margin-bottom: 4px;
}

.alert-message {
  font-size: 14px;
  line-height: 1.5;
}

/* Toast Notification */
.toast {
  position: fixed;
  bottom: 24px;
  right: 24px;
  background: white;
  border-radius: 8px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
  padding: 16px 20px;
  max-width: 400px;
  z-index: 2000;
  animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateX(20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}
```

**Alert Specifications**
- Padding: 16px 20px
- Left border: 4px (colored by type)
- Icons: 20px size
- Toast position: Bottom right
- Auto-dismiss: 4-5 seconds

### 10. Breadcrumbs

```css
.breadcrumb {
  display: flex;
  gap: 8px;
  align-items: center;
  font-size: 14px;
  margin-bottom: 24px;
  color: #6B7280;
}

.breadcrumb-item {
  display: flex;
  align-items: center;
  gap: 8px;
}

.breadcrumb-item a {
  color: #3B82F6;
  text-decoration: none;
}

.breadcrumb-item a:hover {
  color: #1E40AF;
  text-decoration: underline;
}

.breadcrumb-separator {
  color: #D1D5DB;
}

.breadcrumb-item.active {
  color: #1E293B;
  font-weight: 600;
}
```

**Breadcrumb Specifications**
- Font size: 14px
- Link color: Blue
- Separator: Light gray slash
- Current page: Bold, dark gray

---

## 🎯 Page Layouts by Role

### PUBLIC CITIZEN PORTAL

#### Layout Structure
```
┌─────────────────────────────────────────┐
│ HEADER: Logo, Search, Login Button      │
├─────────────────────────────────────────┤
│                                         │
│ HERO SECTION:                           │
│ "Search Court Cases"                    │
│ [Search Input] [Search Button]          │
│                                         │
├─────────────────────────────────────────┤
│                                         │
│ CONTENT GRID (2 cols on desktop):       │
│                                         │
│ ┌──────────────┐  ┌──────────────┐     │
│ │ Recent Cases │  │ Recent Orders│     │
│ │              │  │              │     │
│ └──────────────┘  └──────────────┘     │
│                                         │
├─────────────────────────────────────────┤
│ FOOTER: Links, About, Contact           │
└─────────────────────────────────────────┘
```

#### Hero Section
- Full-width background: Light gray (#F3F4F6)
- Heading: "Search Court Cases" (H1, serif)
- Search input: Large, 400px wide
- Subtext: "Enter Case Number, Party Name, or Court"
- Search button: Primary Navy button

#### Recent Cases Card Grid
```
┌─ Case Card (Responsive: 1-2-3 cols) ──┐
│ Case Number:    CR-2026-001234         │
│ Status Badge:   [PENDING]              │
│                                        │
│ Court:          Supreme Court          │
│ Filing Date:    Jan 15, 2026           │
│                                        │
│ Parties:        Smith v. Johnson       │
│                                        │
│ [View Details →]                       │
└────────────────────────────────────────┘
```

#### Search Results Layout
```
[Breadcrumb: Home > Search > Results]

[Filter Options - Collapsible on Mobile]
- Court: [Select]
- Case Type: [Select]
- Status: [Select]
- Date Range: [Date] to [Date]

[Sort By: Most Recent / Name / Case No.]

[Data Table with Results]
- Case Number (Sortable)
- Party Names
- Court
- Status
- Date Filed
- Actions

[Pagination: 1 2 3 ... Last]
```

#### Case Details Page
```
[Breadcrumb: Home > Cases > CR-2026-001234]

┌─ Case Header Card ─────────────────────┐
│ Case Number: CR-2026-001234            │
│ Status: [PENDING]                      │
│                                        │
│ Court: Supreme Court                   │
│ Judge: Hon. Michael Johnson            │
│ Case Type: Criminal                    │
│ Filing Date: Jan 15, 2026              │
│ Updated: Jan 25, 2026                  │
└────────────────────────────────────────┘

┌─ Case Parties ────────────────────┐
│ Plaintiff: State of [State]       │
│ Defendant: James Smith            │
└──────────────────────────────────┘

┌─ Case Timeline ────────────────────┐
│ ↓ Jan 25, 2026 - Hearing Scheduled │
│ ↓ Jan 10, 2026 - Motion Filed      │
│ ↓ Jan 1, 2026 - Case Created       │
└──────────────────────────────────┘

┌─ Documents ────────────────────────┐
│ [📄] Case Filing.pdf   (150 KB)    │
│ [📄] Hearing Order.pdf (85 KB)     │
│ [📄] Evidence List.pdf (120 KB)    │
└────────────────────────────────────┘

[If Judgment Available]
┌─ Judgment ─────────────────────────┐
│ Date: Jan 20, 2026                 │
│ Judgment: GRANTED                  │
│                                    │
│ [📥 Download PDF]                  │
│                                    │
│ Summary: [First 100 chars...]      │
│ [Read Full Judgment →]             │
└────────────────────────────────────┘
```

---

### REGISTERED CLIENT PORTAL

#### Layout: Sidebar + Content
```
┌─────────────────────────────────────────┐
│ HEADER: Logo, Notifications, User Menu  │
├─────────┬─────────────────────────────┤
│ SIDEBAR │ MAIN CONTENT                │
│         │                             │
│ - Cases │ DASHBOARD WIDGETS:          │
│ - Msgs  │ [Active Cases] [Upcoming]   │
│ - Acct  │ [Pending Actions]           │
│         │                             │
├─────────┤─────────────────────────────┤
│         │ RECENT ACTIVITY             │
│         │ Timeline / Cards            │
│         │                             │
└─────────┴─────────────────────────────┘
```

#### Dashboard Overview
```
┌─ Summary Widgets (4 cols grid) ────────┐
│ ┌──────────┐ ┌──────────────────────┐  │
│ │ Cases    │ │ Pending Actions      │  │
│ │ Active   │ │                  2   │  │
│ │    3     │ │ [View Details →]     │  │
│ └──────────┘ └──────────────────────┘  │
│                                        │
│ ┌──────────────────┐ ┌──────────────┐ │
│ │ Next Hearing     │ │ Messages     │ │
│ │ Feb 5, 2026      │ │ Unread: 3    │ │
│ │ Hall 201         │ │ [View →]     │ │
│ └──────────────────┘ └──────────────┘ │
└────────────────────────────────────────┘

┌─ My Active Cases (List) ───────────────┐
│ ┌─────────────────────────────────────┐│
│ │ CR-2026-001234 | Smith v. Johnson   ││
│ │ Status: PENDING | Next: Feb 5, 2026 ││
│ │ [View Details →]                    ││
│ └─────────────────────────────────────┘│
│                                        │
│ ┌─────────────────────────────────────┐│
│ │ CR-2025-000567 | Case Title         ││
│ │ Status: DISPOSED | Judgment: Jan 15 ││
│ │ [View Judgment →]                   ││
│ └─────────────────────────────────────┘│
└────────────────────────────────────────┘

┌─ Recent Messages (List) ───────────────┐
│ ┌─────────────────────────────────────┐│
│ │ ● Court Staff  "Update on hearing"  ││
│ │   Jan 24, 2026 - Unread             ││
│ └─────────────────────────────────────┘│
│                                        │
│ ┌─────────────────────────────────────┐│
│ │ ○ Your Lawyer  "Documents ready"    ││
│ │   Jan 22, 2026 - Read               ││
│ └─────────────────────────────────────┘│
│                                        │
│ [View All Messages →]                  │
└────────────────────────────────────────┘
```

#### Case Details Page (Client View)
```
[Breadcrumb: Dashboard > Cases > CR-2026-001234]

┌─ Case Header ──────────────────────────┐
│ CR-2026-001234                         │
│ Smith v. Johnson                       │
│ Status: [PENDING]                      │
└────────────────────────────────────────┘

[Tabs: Overview | Timeline | Documents | Messaging]

--- OVERVIEW TAB ---

┌─ Case Information ─────────────────────┐
│ Court:          Supreme Court          │
│ Judge:          Hon. Michael Johnson   │
│ Case Type:      Criminal Case          │
│ Filing Date:    Jan 15, 2026           │
│ Last Updated:   Jan 25, 2026           │
│ Assigned Lawyer:[Your Lawyer Name]     │
└────────────────────────────────────────┘

┌─ Next Hearing ─────────────────────────┐
│ Date:       Feb 5, 2026, 10:00 AM      │
│ Location:   Supreme Court, Hall 201    │
│ Judge:      Hon. Michael Johnson       │
│ Status:     SCHEDULED                  │
│                                        │
│ [📅 Add to Calendar] [📧 Email Notice] │
└────────────────────────────────────────┘

--- TIMELINE TAB ---

┌─ Case Timeline ────────────────────────┐
│ ↓ Feb 5, 2026 10:00 AM - SCHEDULED    │
│   Next Hearing                         │
│                                        │
│ ↓ Jan 25, 2026 - COMPLETED            │
│   Motion Reviewed                      │
│                                        │
│ ↓ Jan 20, 2026 - PENDING              │
│   Additional Documents Requested       │
│   [→ Upload Documents]                 │
│                                        │
│ ↓ Jan 15, 2026 - CREATED              │
│   Case Filed                           │
└────────────────────────────────────────┘

--- DOCUMENTS TAB ---

┌─ Case Documents ───────────────────────┐
│ Required Documents:                    │
│ ✓ [📄] Case Filing.pdf    (150 KB)     │
│ ✓ [📄] Affidavit.pdf      (200 KB)     │
│ ✗ [📄] Tax Return.pdf     (Needed)     │
│   [Upload →]                           │
│                                        │
│ All Documents:                         │
│ [📄] Hearing Order.pdf    (Jan 15)     │
│ [📄] Motion.pdf           (Jan 18)     │
│ [📄] Reply.pdf            (Jan 22)     │
│                                        │
│ [📥 Download All as ZIP]               │
└────────────────────────────────────────┘

--- MESSAGING TAB ---

┌─ Communication with Court/Lawyer ──────┐
│ [Message thread display]               │
│                                        │
│ Jan 24, 8:30 AM - Court Staff          │
│ "Your hearing has been confirmed for   │
│  Feb 5, 2026..."                       │
│                                        │
│ Jan 22, 2:15 PM - Your Message (You)   │
│ "Is there anything else needed for     │
│  the hearing?"                         │
│                                        │
│ [Text input for reply...]              │
│ [📎 Attach] [Send]                     │
└────────────────────────────────────────┘
```

#### Messaging Page
```
[Breadcrumb: Dashboard > Messages]

┌─ Message Inbox ────────────────────────┐
│ Filter: [All ▼] Sort: [Newest ▼]       │
│                                        │
│ ┌────────────────────────────────────┐ │
│ │● Court Staff (Jan 24)              │ │
│ │   "Update on hearing schedule"     │ │
│ │   Unread, 3:45 PM                  │ │
│ │ [Open Conversation →]              │ │
│ └────────────────────────────────────┘ │
│                                        │
│ ┌────────────────────────────────────┐ │
│ │○ Your Lawyer (Jan 22)              │ │
│ │   "Documents received and reviewed"│ │
│ │   Read                             │ │
│ │ [Open Conversation →]              │ │
│ └────────────────────────────────────┘ │
│                                        │
│ ┌────────────────────────────────────┐ │
│ │○ Court Clerk (Jan 15)              │ │
│ │   "Welcome to the system..."       │ │
│ │   Read                             │ │
│ │ [Open Conversation →]              │ │
│ └────────────────────────────────────┘ │
└────────────────────────────────────────┘

--- CONVERSATION VIEW ---

[Participant: Court Staff | Jan 24, 3:45 PM]

┌─ Message Thread ───────────────────────┐
│                                        │
│ Court Staff (Jan 24, 3:45 PM)          │
│ ┌────────────────────────────────────┐ │
│ │ "Your hearing has been confirmed   │ │
│ │  for February 5, 2026 at 10:00 AM  │ │
│ │  in Hall 201. Please arrive 15     │ │
│ │  minutes early. All required       │ │
│ │  documents must be submitted by    │ │
│ │  January 31."                      │ │
│ └────────────────────────────────────┘ │
│                                        │
│ You (Jan 24, 4:20 PM)                  │
│ ┌────────────────────────────────────┐ │
│ │ "Thank you for the update. All     │ │
│ │  documents will be submitted on    │ │
│ │  time."                            │ │
│ └────────────────────────────────────┘ │
│                                        │
│ [Type message...                    ] │
│ [📎 Attach File] [Send]                │
└────────────────────────────────────────┘
```

#### Account Settings Page
```
[Breadcrumb: Dashboard > Account Settings]

┌─ Profile Information ──────────────────┐
│ Name:           [John Smith]           │
│ Email:          john@email.com         │
│ Phone:          +1 (555) 123-4567      │
│ Address:        123 Main St, City, ST  │
│                                        │
│ [Edit Profile] [Save]                  │
└────────────────────────────────────────┘

┌─ Security ────────────────────────────┐
│ Password:       ••••••••               │
│ [Change Password]                      │
│                                        │
│ Last Login:     Jan 25, 2026, 10:30 AM│
│ Active Sessions: 1                     │
└────────────────────────────────────────┘

┌─ Notifications ────────────────────────┐
│ ☑ Email: Case Updates                  │
│ ☑ Email: Hearing Reminders             │
│ ☑ Email: Messages                      │
│ ☑ SMS: Urgent Alerts Only              │
│                                        │
│ [Save Preferences]                     │
└────────────────────────────────────────┘

┌─ Danger Zone ──────────────────────────┐
│ [Delete Account]                       │
│ This action cannot be undone.          │
└────────────────────────────────────────┘
```

---

### ADMINISTRATOR PORTAL

#### Layout: Full-Width with Sidebar
```
┌───────────────────────────────────────────┐
│ ADMIN HEADER: Logo, Notifications, User   │
├──────────┬───────────────────────────────┤
│ SIDEBAR  │ MAIN CONTENT                  │
│          │                               │
│ ▾ Cases  │ [Admin Dashboard / Section]   │
│ ▾ Users  │                               │
│ ▾ Court  │                               │
│ ▾ Audit  │                               │
│          │                               │
└──────────┴───────────────────────────────┘
```

#### Admin Dashboard
```
[Admin Dashboard]

┌─ System Health (4 cols) ───────────────┐
│ ┌──────────┐ ┌──────────────────────┐  │
│ │ Cases    │ │ Users                │  │
│ │ 1,245    │ │ Clients: 342         │  │
│ │ ↑ 12 New │ │ Admins: 5            │  │
│ └──────────┘ └──────────────────────┘  │
│                                        │
│ ┌──────────────────┐ ┌──────────────┐ │
│ │ Active Hearings  │ │ Documents    │ │
│ │ Today: 3         │ │ Pending: 47  │ │
│ │ This Week: 12    │ │ Processed: 2│ │
│ └──────────────────┘ └──────────────┘ │
└────────────────────────────────────────┘

┌─ Recent Activity (All Systems) ────────┐
│ Jan 25, 10:30 - Case CR-001245 Updated │
│ Jan 25, 10:15 - Client Message Sent    │
│ Jan 25, 10:00 - Hearing Scheduled      │
│ Jan 25, 09:45 - Document Approved      │
│ Jan 25, 09:30 - User Created           │
│                                        │
│ [View Full Audit Log →]                │
└────────────────────────────────────────┘

┌─ Pending Actions ──────────────────────┐
│ ⚠ 3 documents waiting for approval     │
│ ⚠ 2 cases missing judge assignment     │
│ ⚠ 1 client account requires verification
│ ⚠ 5 hearing rooms not assigned         │
│                                        │
│ [View All Alerts →]                    │
└────────────────────────────────────────┘
```

#### Case Management Page
```
[Breadcrumb: Admin > Cases Management]

[Filters & Search]
Search: [Case Number, Party Name...] [Search]

Filter:
- Status: [All ▼] | Court: [All ▼] | Type: [All ▼]
- Date Range: [From] to [To]
- Judge: [All ▼]
- [Apply Filters]

[Sort By: Most Recent ▼]

[Data Table]
┌─────────────────────────────────────────┐
│ Case #  │ Parties        │ Status  │ ... │
├─────────────────────────────────────────┤
│ CR-001  │ Smith v. John  │ PENDING │ ⋯  │
│ CR-002  │ State v. Brown │ ACTIVE  │ ⋯  │
│ CR-003  │ Case Title     │ DISPOSED│ ⋯  │
├─────────────────────────────────────────┤
│ [+ New Case] [Export CSV]               │
└─────────────────────────────────────────┘

[Pagination: 1 2 3 ... Next]
```

#### Case Editor Modal
```
┌─ CREATE/EDIT CASE ─────────────────────┐
│                                        │
│ Case Information                       │
│ ┌────────────────────────────────────┐ │
│ │ Case Number: [______________]      │ │
│ │ Case Type:   [Select ▼]            │ │
│ │ Court:       [Select ▼]            │ │
│ │                                    │ │
│ │ Primary Plaintiff:                 │ │
│ │ Name:        [______________]      │ │
│ │ Email:       [______________]      │ │
│ │ Phone:       [______________]      │ │
│ │                                    │ │
│ │ Primary Defendant:                 │ │
│ │ Name:        [______________]      │ │
│ │ Email:       [______________]      │ │
│ │                                    │ │
│ │ Assigned Judge: [Select ▼]         │ │
│ │                                    │ │
│ │ Filing Date:    [Date Picker]      │ │
│ │ Status:         [Select ▼]         │ │
│ │                                    │ │
│ │ Description:                       │ │
│ │ [Large text area for details...] │ │
│ │                                    │ │
│ │ [Cancel] [Save Case]               │ │
│ └────────────────────────────────────┘ │
└────────────────────────────────────────┘
```

#### Judgment Management
```
[Breadcrumb: Admin > Cases > CR-001245 > Judgments]

┌─ Add New Judgment ────────────────────┐
│ [+ Add Judgment Button]               │
└───────────────────────────────────────┘

┌─ Judgment Records ────────────────────┐
│                                       │
│ ┌─────────────────────────────────┐  │
│ │ Judgment Date: Jan 20, 2026      │  │
│ │ Judge: Hon. Michael Johnson      │  │
│ │ Status: [GRANTED]                │  │
│ │                                  │  │
│ │ Summary: [First 100 chars...]    │  │
│ │                                  │  │
│ │ [View PDF] [Edit] [Delete]       │  │
│ └─────────────────────────────────┘  │
│                                       │
└───────────────────────────────────────┘
```

#### User Management
```
[Breadcrumb: Admin > User Management]

[Filters & Actions]
Role: [All ▼] | Status: [Active ▼]
Search: [Search users...] [Search]

[+ New User Button] [Export CSV]

┌─ User Table ───────────────────────────┐
│ Name      │ Email           │ Role  │ ..│
├────────────────────────────────────────┤
│ John Smith│ john@email.com  │Client │ ⋯ │
│ Mary Jones│ mary@email.com  │Client │ ⋯ │
│ Admin User│ admin@ccip.gov  │Admin  │ ⋯ │
├────────────────────────────────────────┤
│ [Pagination]                           │
└────────────────────────────────────────┘
```

#### Audit Log Page
```
[Breadcrumb: Admin > Audit Logs]

[Filters]
Date Range: [From] to [To]
User: [Select...] | Action: [All ▼] | Resource: [All ▼]
[Filter]

┌─ Activity Log ─────────────────────────┐
│ Time        │ User      │ Action     │...│
├─────────────────────────────────────────┤
│ Jan 25 10:30│ Admin Joe │ Case Updated  │
│ Jan 25 10:15│ Client SMS│ Message Sent   │
│ Jan 25 10:00│ Admin Sue │ Hearing Sched  │
├─────────────────────────────────────────┤
│ [Previous 100]  [Next 100]             │
└────────────────────────────────────────┘
```

---

## ♿ Accessibility & WCAG Compliance

### Color Contrast Ratios

```
✓ AAA Compliance (7:1 ratio minimum for critical elements):
  - Primary Navy text on Off-white: 11.8:1
  - Slate Gray text on Off-white: 7.2:1
  - Success Green text on white: 6.8:1

✓ AA Compliance (4.5:1 ratio minimum):
  - All body text
  - Form labels
  - Navigation links

⚠ AA Large text (3:1 ratio):
  - Gold badge on white: 3.2:1 (acceptable for decorative)
  - Light gray text: 4.5:1 (acceptable for secondary)
```

### Keyboard Navigation

```
- Tab key: Navigate between focusable elements
- Shift+Tab: Navigate backwards
- Enter: Activate buttons/links
- Space: Toggle checkboxes/radio buttons
- Arrow keys: Navigate within dropdowns/tabs
- Escape: Close modals/dropdowns

Focus indicators:
- Visible outline: 2px solid Judicial Navy
- Offset: 2px from element
- Maintained in all components
```

### Screen Reader Support

```
- Semantic HTML: <button>, <nav>, <main>, <article>, <aside>
- ARIA labels: aria-label, aria-labelledby for icons
- ARIA live: aria-live="polite" for status updates
- Form validation: aria-describedby for error messages
- Tables: <thead>, <tbody>, <th scope="row/col">
- Skip links: Jump to main content
```

### Text & Visual Clarity

```
✓ Font sizes: Minimum 14px for body, 16px on mobile
✓ Line height: 1.5-1.6 for body text
✓ Letter spacing: Not compressed
✓ Text justification: Left-aligned (not justified)
✓ Color not alone: Always paired with icons/text
✓ Icons: Always have text labels or aria-labels
✓ Links: Underlined or obviously styled (not color alone)
✓ Buttons: Clear, obvious affordance (not just text)
```

### Form Accessibility

```
✓ Labels: Every input has associated <label>
✓ Required: Visual indicator (*) + aria-required="true"
✓ Errors: aria-describedby linked to error text
✓ Placeholders: NOT used as labels
✓ Validation: Real-time feedback, clear messages
✓ Focus: Moves to error field automatically
✓ Spacing: Clickable area minimum 44x44px
```

### Mobile Accessibility

```
✓ Touch targets: Minimum 44x44px
✓ Responsive: No horizontal scrolling (except tables)
✓ Zoom: Never disabled (viewport-fit="cover" only)
✓ Orientation: Supports portrait and landscape
✓ Text resize: Works with 200% zoom
✓ Safe areas: Respects notches/safe areas
```

---

## 📱 Responsive Design Breakpoints

### Breakpoint Strategy

```css
/* Mobile First Approach */

/* Small (Mobile): 320px - 640px */
@media (min-width: 320px) {
  /* Single column layout */
  /* Touch-friendly spacing */
  /* Collapsed navigation */
}

/* Medium (Tablet): 641px - 1024px */
@media (min-width: 641px) {
  /* 2-column layouts */
  /* Expanded navigation */
  /* Larger spacing */
}

/* Large (Desktop): 1025px+ */
@media (min-width: 1025px) {
  /* 3+ column layouts */
  /* Sidebar navigation */
  /* Full spacing */
  /* Max-width containers */
}
```

### Layout Adaptations

| Component | Mobile | Tablet | Desktop |
|-----------|--------|--------|---------|
| Header | Full width | Full width | Full width |
| Sidebar | Hidden, Hamburger menu | Visible, Collapsible | Fixed, Visible |
| Grid | 1 column | 2 columns | 3-4 columns |
| Cards | Full width, Stacked | 2 per row | 3 per row |
| Table | Horizontal scroll | Partial columns | All columns |
| Search | Full width input | 300px | 400px |
| Buttons | Full width | Auto width | Auto width |
| Modals | Full screen or 90% | 80% width | 600px max |
| Padding | 16px | 24px | 32-40px |

### Navigation Responsiveness

**Mobile (< 641px)**
```
┌──────────────────┐
│ ☰ Menu | Logo    │  ← Hamburger menu
├──────────────────┤
│ [Single Column]  │
│ Content          │
└──────────────────┘

[Hamburger Menu Opens]
┌──────────────────┐
│ [Close X]        │
│ - Dashboard      │
│ - Cases          │
│ - Messages       │
│ - Account        │
└──────────────────┘
```

**Tablet (641px - 1024px)**
```
┌──────────────────────────┐
│ Logo        Nav   User ☰  │
├──────────────────────────┤
│ Sidebar    │ Content      │
│ (or toggle)│              │
└──────────────────────────┘
```

**Desktop (> 1024px)**
```
┌─────────────────────────────────┐
│ Logo        Nav              User│
├──────┬──────────────────────────┤
│Sidedr│          Content         │
│  Bar │                          │
│      │                          │
└──────┴──────────────────────────┘
```

---

## 🎯 Implementation Checklist

### Phase 1: Foundation
- [ ] Establish color palette & variable system
- [ ] Define typography scales
- [ ] Create spacing/grid system
- [ ] Set up CSS custom properties

### Phase 2: Components
- [ ] Build header navigation
- [ ] Create sidebar navigation
- [ ] Design card component
- [ ] Build form elements
- [ ] Create button variants
- [ ] Design badge/status indicators
- [ ] Create alert/notification styles

### Phase 3: Layouts
- [ ] Public portal layout
- [ ] Client portal layout
- [ ] Admin portal layout
- [ ] Responsive breakpoints

### Phase 4: Polish
- [ ] Accessibility audit
- [ ] Color contrast testing
- [ ] Keyboard navigation testing
- [ ] Screen reader testing
- [ ] Mobile responsiveness testing

### Phase 5: Refinement
- [ ] User testing
- [ ] A/B testing on key flows
- [ ] Performance optimization
- [ ] Documentation finalization

---

## 📖 Design Tokens

### CSS Variables Template

```css
:root {
  /* Colors */
  --color-primary: #0F172A;
  --color-secondary: #475569;
  --color-accent: #B8860B;
  --color-accent-light: #F4E4C1;
  
  --color-success: #047857;
  --color-success-light: #ECFDF5;
  --color-warning: #B45309;
  --color-warning-light: #FFFBEB;
  --color-danger: #DC2626;
  --color-danger-light: #FEE2E2;
  --color-info: #3B82F6;
  --color-info-light: #EFF6FF;
  
  --color-bg-primary: #FFFFFF;
  --color-bg-secondary: #F3F4F6;
  --color-bg-tertiary: #FAFBFC;
  
  --color-text-primary: #1E293B;
  --color-text-secondary: #475569;
  --color-text-tertiary: #6B7280;
  --color-text-disabled: #D1D5DB;
  
  --color-border: #E5E7EB;
  --color-border-dark: #D1D5DB;
  
  /* Typography */
  --font-serif: "Georgia", "Cambria", "Times New Roman", serif;
  --font-sans: -apple-system, BlinkMacSystemFont, "Segoe UI", "Roboto", sans-serif;
  
  --font-size-h1: 32px;
  --font-size-h2: 24px;
  --font-size-h3: 20px;
  --font-size-h4: 16px;
  --font-size-body: 15px;
  --font-size-caption: 13px;
  
  --font-weight-regular: 400;
  --font-weight-semibold: 600;
  --font-weight-bold: 700;
  
  /* Spacing */
  --space-xs: 8px;
  --space-sm: 16px;
  --space-md: 24px;
  --space-lg: 32px;
  --space-xl: 40px;
  --space-2xl: 48px;
  
  /* Border Radius */
  --radius-sm: 4px;
  --radius-md: 6px;
  --radius-lg: 8px;
  --radius-xl: 12px;
  
  /* Shadows */
  --shadow-sm: 0 1px 3px rgba(0,0,0,0.05);
  --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
  --shadow-lg: 0 10px 30px rgba(0,0,0,0.15);
  --shadow-xl: 0 20px 60px rgba(0,0,0,0.2);
  
  /* Transitions */
  --transition-fast: 0.15s ease-out;
  --transition-normal: 0.2s ease-out;
  --transition-slow: 0.3s ease-out;
}
```

---

## 🎨 Design Inspirations & References

For maintaining this professional, trustworthy aesthetic:

1. **PACER (Public Access to Court Electronic Records)** - Federal court system design
2. **State Court Portals** - Official government case management systems
3. **Legal Document Sites** - Law.com, LexisNexis design patterns
4. **Government Portals** - USA.gov, GSA design system
5. **Judicial Organization Websites** - Supreme court official sites

**Avoid:**
- Startup/SaaS color gradients
- Playful animations or casual tone
- Bright, saturated colors
- Sans-serif only (lack of authority)
- Excessive white space (feels empty)
- Trendy design patterns

---

## ✅ Design Quality Checklist

Before implementation:

- [ ] Colors convey trust and authority
- [ ] Typography hierarchy is clear
- [ ] Spacing is consistent (multiples of 8px)
- [ ] Interactive elements are obviously clickable
- [ ] Focus states are visible and distinct
- [ ] Error states are clear and helpful
- [ ] Success states are affirmed
- [ ] Responsive design covers all breakpoints
- [ ] Accessibility standards are met
- [ ] Tone is serious, calm, and professional
- [ ] No flashy or casual elements
- [ ] Consistent with government/judicial aesthetic
- [ ] All information is scannable
- [ ] Navigation is intuitive
- [ ] Forms guide users clearly
- [ ] Data tables are readable and sortable

---

**Design System Version**: 1.0
**Last Updated**: January 25, 2026
**Status**: Ready for Implementation
