# CCIP Design System - Quick Reference Card

## 🎨 Color Palette At a Glance

```
PRIMARY COLORS
┌─────────────────────────────────┐
│ Judicial Navy      #0F172A      │ ← Main brand color
│ Slate Gray         #475569      │ ← Secondary text
│ Charcoal           #1E293B      │ ← Dark accents
│ Judicial Gold      #B8860B      │ ← Subtle highlights
└─────────────────────────────────┘

SEMANTIC COLORS (Status Indicators)
┌─────────────────────────────────┐
│ Success (Green)    #047857      │ ← Approved, Disposed
│ Warning (Amber)    #B45309      │ ← Pending, In Progress
│ Danger (Red)       #DC2626      │ ← Rejected, Closed
│ Info (Blue)        #3B82F6      │ ← Information, New
└─────────────────────────────────┘

NEUTRAL COLORS
┌─────────────────────────────────┐
│ Pure White         #FFFFFF      │
│ Light Gray         #F3F4F6      │
│ Medium Gray        #D1D5DB      │
│ Dark Gray          #475569      │
└─────────────────────────────────┘
```

---

## 📝 Typography Rules

```
FONT FAMILIES
Headings:  Georgia, Cambria, Times New Roman (Serif)
Body Text: System fonts (Sans-serif)

SIZE SCALE
H1 (Page Title)     32px | Bold    | Serif
H2 (Section)        24px | Bold    | Serif
H3 (Subsection)     20px | Semi    | Serif
H4 (Minor)          16px | Semi    | Sans
Body                15px | Normal  | Sans
Caption             13px | Normal  | Sans

WEIGHTS
Light:    300
Normal:   400
Medium:   500
Semi:     600
Bold:     700
```

---

## 📐 Spacing System (8px Base)

```
Visual Grid:
xs  =  8px   ◾◾◾◾◾◾◾◾
sm  = 16px   ◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾
md  = 24px   ◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾
lg  = 32px   ◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾
xl  = 40px   ◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾◾

Component Padding:
Buttons:    12px 24px
Cards:      24px
Forms:      12px 16px
Tables:     16px (cells)
```

---

## 🔘 Buttons

```
PRIMARY               SECONDARY              TERTIARY
┌─────────────────┐  ┌─────────────────┐   ┌─────────────────┐
│  Primary Action │  │Secondary Action │   │Tertiary Action  │
└─────────────────┘  └─────────────────┘   └─────────────────┘
Navy bg, white text  Navy border, transparent bg  No border, subtle

SUCCESS               DANGER                 DISABLED
┌─────────────────┐  ┌─────────────────┐   ┌─────────────────┐
│    Approve      │  │     Delete      │   │  Disabled Btn   │
└─────────────────┘  └─────────────────┘   └─────────────────┘
Green bg            Red bg                  50% opacity

Properties:
- Padding: 12px 24px (md), 8px 16px (sm), 16px 32px (lg)
- Border Radius: 6px
- Font Weight: 600 (Semi-bold)
- Transition: 0.2s ease-out
```

---

## 🎭 Status Badges

```
PENDING                DISPOSED               CLOSED
┌─────────────────┐   ┌─────────────────┐   ┌─────────────────┐
│   PENDING      │   │   DISPOSED      │   │      CLOSED     │
└─────────────────┘   └─────────────────┘   └─────────────────┘
Amber bg + border     Green bg + border     Red bg + border

Padding: 6px 12px
Font Size: 12px
Font Weight: 600
Text Transform: UPPERCASE
Border Radius: 4px
```

---

## 📋 Form Elements

```
INPUT FIELD                SELECT DROPDOWN
┌──────────────────────┐   ┌──────────────────────┐
│ Enter text here...   │   │ Select an option... ▼│
└──────────────────────┘   └──────────────────────┘

TEXTAREA                   CHECKBOX
┌──────────────────────┐   ☑ Remember me
│ Multiple lines...    │
│ ...of text here      │
└──────────────────────┘

Properties:
- Padding: 12px 16px
- Border: 1px solid #D1D5DB
- Border Radius: 6px
- Font Size: 15px
- Focus: Navy border + blue shadow
- Error: Red border + red text
```

---

## 📊 Component Specifications

```
┌────────────────────────────────────────────┐
│ CARD COMPONENT                             │
├────────────────────────────────────────────┤
│ Header (bg: light gray)                    │
│   Title: Serif, 20px, bold                 │
├────────────────────────────────────────────┤
│ Body (bg: white)                           │
│   Content with consistent padding          │
├────────────────────────────────────────────┤
│ Footer (bg: light gray)                    │
│   Action buttons right-aligned             │
└────────────────────────────────────────────┘
Shadow:     1px (rest), 4px (hover)
Radius:     8px
Border:     1px light gray
Padding:    24px (body)
Status Bar: 4px left border (colored)

┌────────────────────────────────────────────┐
│ DATA TABLE                                 │
├────────────────────────────────────────────┤
│ Header: Gray bg, Uppercase, Tight spacing  │
├────────────────────────────────────────────┤
│ Row 1:  Data data data | Action links      │
│ Row 2:  Data data data | Action links      │
│ Row 3:  Data data data | Action links      │
├────────────────────────────────────────────┤
│ Pagination controls                        │
└────────────────────────────────────────────┘
Cell Padding:   16px
Row Height:     56px (with padding)
Header Font:    12px, Uppercase, 600 weight
Hover Effect:   Light gray background
Sorting:        Arrow indicators visible
```

---

## 🧭 Layout Grid

```
DESKTOP (1025px+)
┌────────────────────────────────────────────────────────────┐
│ HEADER (64px)                                              │
├───────────┬──────────────────────────────────────────────┤
│           │                                              │
│ SIDEBAR   │  MAIN CONTENT (Responsive grid: 1-4 cols)   │
│ (280px)   │                                              │
│           │                                              │
│           ├──────────────────────────────────────────────┤
│           │ FOOTER                                       │
└───────────┴──────────────────────────────────────────────┘

TABLET (641px - 1024px)
┌────────────────────────────────────────────────────────────┐
│ HEADER (64px) + Hamburger Menu                             │
├────────────────────────────────────────────────────────────┤
│                                                            │
│  MAIN CONTENT (2 columns)                                  │
│                                                            │
├────────────────────────────────────────────────────────────┤
│ FOOTER                                                     │
└────────────────────────────────────────────────────────────┘

MOBILE (320px - 640px)
┌──────────────────────────────────────────┐
│ HEADER (56px) + Menu                     │
├──────────────────────────────────────────┤
│                                          │
│  MAIN CONTENT (Single column)            │
│                                          │
├──────────────────────────────────────────┤
│ FOOTER                                   │
└──────────────────────────────────────────┘
```

---

## ♿ Accessibility Checklist

```
COLOR CONTRAST
✓ 7:1 ratio for critical text (AAA)
✓ 4.5:1 ratio for body text (AA)
✓ Color not used alone as indicator

TYPOGRAPHY
✓ Minimum 14px for body text
✓ Line height 1.5 or higher
✓ Text not justified (left-aligned)
✓ Sufficient letter spacing

INTERACTIVE ELEMENTS
✓ Visible focus states (outline or border)
✓ Clickable area minimum 44x44px
✓ Keyboard accessible (Tab, Enter, Escape)
✓ Icons have text labels or aria-labels

FORMS
✓ Every input has <label>
✓ Required fields marked with asterisk
✓ Error messages clear and red
✓ Validation feedback immediate

IMAGES & ICONS
✓ All icons have aria-labels
✓ Images have alt text
✓ Icons + text pairs (not alone)

RESPONSIVE
✓ Works at 320px (mobile)
✓ No horizontal scrolling
✓ Touch targets appropriately sized
✓ Supports 200% zoom
```

---

## 🎯 Common Patterns

```
ALERT MESSAGE
┌───────────────────────────────────────────┐
│ ✓ Success: This action was completed      │
├───────────────────────────────────────────┤
│ ⚠ Warning: Please review before confirming│
├───────────────────────────────────────────┤
│ ✕ Error: This field is required           │
├───────────────────────────────────────────┤
│ ℹ Info: Additional information available  │
└───────────────────────────────────────────┘

BREADCRUMB TRAIL
Home / Cases / CR-2026-001234 / Details

SIDEBAR NAVIGATION
- Main
  📊 Dashboard (active)
  📂 My Cases
  💬 Messages
- Account
  👤 Profile
  ⚙️ Settings
  🚪 Logout

CARD WITH STATUS
┌──────────────────┐
│ Case CR-001234   │
│ [PENDING]        │ ← Badge
├──────────────────┤
│ Smith v. Johnson │
│ Filed: Jan 15    │
└──────────────────┘
```

---

## 📱 Responsive Breakpoints

```
Mobile    < 640px   → 1 column, touch-friendly spacing
Tablet    641-1024  → 2 columns, sidebar collapsible
Desktop   > 1024px  → 3-4 columns, fixed sidebar

Font Sizes by Device:
Mobile:   16px+
Tablet:   15px+
Desktop:  15px+ (can use smaller for captions)

Grid Columns by Device:
Mobile:   1 column (full width)
Tablet:   2 columns
Desktop:  3-4 columns (as space allows)
```

---

## 🚀 Implementation Checklist

```
BEFORE BUILDING
□ Read DESIGN_SYSTEM.md completely
□ Understand color psychology & usage
□ Review all component specifications
□ Check accessibility requirements

BUILDING
□ Use CSS variables for all colors/spacing
□ Follow 8px grid system
□ Test on mobile (320px minimum)
□ Verify keyboard navigation works
□ Check color contrast ratios
□ Ensure focus states visible
□ Test form validation
□ Verify responsive design

FINISHING
□ Test with screen reader
□ Test on multiple browsers
□ Verify all interactive elements
□ Check loading performance
□ Mobile viewport configured
□ Cross-browser compatibility
□ Ready for production

LIVE PREVIEW
View: http://localhost:8000/design-system-demo.html
Test: All colors, buttons, forms, tables, cards
```

---

## 📞 Quick Help

**Q: Which color for pending cases?**
A: Use Amber (#B45309) with badge-warning class

**Q: Default button padding?**
A: 12px 24px (use --btn-padding-md token)

**Q: Form input styling?**
A: Use form-control class with form-label + form-help/error

**Q: How many columns on mobile?**
A: Always 1 column on mobile (< 640px)

**Q: Can I use bright colors?**
A: No. Stick to judicial navy, slate gray, and semantic colors only.

**Q: Minimum font size?**
A: Body text 14px minimum (15px preferred)

**Q: What about animations?**
A: Subtle transitions only (0.15s-0.3s). No flashy effects.

**Q: Custom colors allowed?**
A: No. Use CSS variables from DESIGN_TOKENS.md

---

## 📚 Full Documentation

- **DESIGN_SYSTEM.md** - Complete specifications
- **COMPONENT_IMPLEMENTATION_GUIDE.md** - Code examples
- **DESIGN_TOKENS.md** - All CSS variables
- **public/design-system-demo.html** - Visual reference

---

**Quick Reference Version:** 1.0
**Design System Status:** ✅ Complete
**Ready to Implement:** YES
