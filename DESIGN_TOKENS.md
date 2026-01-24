# CCIP Design Tokens & CSS Variables Reference

## 🎨 Color Tokens

### Primary Colors
```css
:root {
    --color-primary: #0F172A;           /* Judicial Navy - Main brand color */
    --color-secondary: #475569;         /* Slate Gray - Secondary text/elements */
    --color-tertiary: #1E293B;          /* Charcoal - Dark accents */
    --color-accent: #B8860B;            /* Judicial Gold - Highlight/badge accent */
    --color-accent-light: #F4E4C1;      /* Light Gold - Background tints */
}
```

### Semantic Colors
```css
:root {
    /* SUCCESS */
    --color-success: #047857;           /* Muted Green */
    --color-success-light: #ECFDF5;     /* Light Green background */
    --color-success-dark: #022C1E;      /* Dark Green text */
    
    /* WARNING */
    --color-warning: #B45309;           /* Amber/Golden */
    --color-warning-light: #FFFBEB;     /* Light Amber background */
    --color-warning-dark: #78350F;      /* Dark Amber text */
    
    /* DANGER */
    --color-danger: #DC2626;            /* Deep Red */
    --color-danger-light: #FEE2E2;      /* Light Red background */
    --color-danger-dark: #7F1D1D;       /* Dark Red text */
    
    /* INFO */
    --color-info: #3B82F6;              /* Slate Blue */
    --color-info-light: #EFF6FF;        /* Light Blue background */
    --color-info-dark: #1E40AF;         /* Dark Blue text */
}
```

### Neutral Colors
```css
:root {
    /* Backgrounds */
    --color-bg-white: #FFFFFF;          /* Pure white */
    --color-bg-light: #F3F4F6;          /* Off-white, very light gray */
    --color-bg-lighter: #FAFBFC;        /* Almost white, for alternating rows */
    
    /* Text */
    --color-text-primary: #1E293B;      /* Main text color */
    --color-text-secondary: #475569;    /* Secondary text, lighter emphasis */
    --color-text-muted: #6B7280;        /* Muted text, helper text */
    --color-text-disabled: #9CA3AF;     /* Disabled text */
    
    /* Borders */
    --color-border-light: #E5E7EB;      /* Light borders */
    --color-border: #D1D5DB;            /* Standard borders */
    --color-border-dark: #D1D5DB;       /* Darker borders */
}
```

---

## 🔤 Typography Tokens

### Font Families
```css
:root {
    --font-serif: "Georgia", "Cambria", "Times New Roman", serif;
    --font-sans: -apple-system, BlinkMacSystemFont, "Segoe UI", "Roboto",
                 "Oxygen", "Ubuntu", "Cantarell", "Fira Sans", "Droid Sans",
                 "Helvetica Neue", sans-serif;
}
```

### Font Sizes
```css
:root {
    --text-xs: 12px;        /* Tiny text, captions */
    --text-sm: 13px;        /* Small text, helper text */
    --text-base: 15px;      /* Body text (default) */
    --text-lg: 16px;        /* Slightly larger */
    --text-xl: 18px;        /* Subheading */
    --text-2xl: 20px;       /* Subsection heading */
    --text-3xl: 24px;       /* Section heading */
    --text-4xl: 32px;       /* Page title */
    --text-5xl: 40px;       /* Hero title (rare) */
}
```

### Font Weights
```css
:root {
    --font-light: 300;
    --font-normal: 400;
    --font-medium: 500;
    --font-semibold: 600;
    --font-bold: 700;
}
```

### Line Heights
```css
:root {
    --line-tight: 1.2;      /* Headings */
    --line-snug: 1.3;       /* Subheadings */
    --line-normal: 1.4;     /* Form labels */
    --line-relaxed: 1.5;    /* Body text optimal */
    --line-loose: 1.6;      /* Long form content */
}
```

---

## 📏 Spacing Tokens

### Base Unit: 8px
```css
:root {
    --space-0: 0px;
    --space-xs: 8px;        /* Small padding/margin */
    --space-sm: 16px;       /* Standard padding */
    --space-md: 24px;       /* Standard gap between sections */
    --space-lg: 32px;       /* Large spacing */
    --space-xl: 40px;       /* Extra large spacing */
    --space-2xl: 48px;      /* Full page margin */
    --space-3xl: 64px;      /* Large sections */
}
```

### Padding Presets
```css
:root {
    --p-none: 0;
    --p-xs: 8px;
    --p-sm: 12px;
    --p-md: 16px;
    --p-lg: 24px;
    --p-xl: 32px;
}
```

### Margin Presets
```css
:root {
    --m-none: 0;
    --m-xs: 8px;
    --m-sm: 16px;
    --m-md: 24px;
    --m-lg: 32px;
    --m-xl: 40px;
}
```

---

## 🎭 Border Radius Tokens

```css
:root {
    --radius-none: 0px;
    --radius-sm: 4px;       /* Slight rounding, inputs */
    --radius-md: 6px;       /* Buttons, cards */
    --radius-lg: 8px;       /* Cards, modals */
    --radius-xl: 12px;      /* Large components */
    --radius-full: 9999px;  /* Completely rounded */
}
```

---

## 💫 Shadow Tokens

```css
:root {
    /* Subtle shadows for depth without being intrusive */
    
    --shadow-none: none;
    --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.08);
    --shadow-lg: 0 10px 30px rgba(0, 0, 0, 0.15);
    --shadow-xl: 0 20px 60px rgba(0, 0, 0, 0.2);
    
    /* Elevation shadows for stacking context */
    --shadow-card-rest: var(--shadow-sm);
    --shadow-card-hover: var(--shadow-md);
    --shadow-modal: var(--shadow-xl);
    --shadow-tooltip: var(--shadow-md);
}
```

---

## ⏱️ Transition Tokens

```css
:root {
    --transition-fast: 0.15s ease-out;      /* UI interactions */
    --transition-normal: 0.2s ease-out;     /* Standard transitions */
    --transition-slow: 0.3s ease-out;       /* Important changes */
}
```

---

## 📐 Layout Grid Tokens

```css
:root {
    /* Container widths */
    --container-fluid: 100%;
    --container-sm: 640px;
    --container-md: 768px;
    --container-lg: 1024px;
    --container-xl: 1280px;
    --container-2xl: 1536px;
    
    /* Common gaps */
    --gap-cols-2: 1fr 1fr;
    --gap-cols-3: 1fr 1fr 1fr;
    --gap-cols-4: repeat(4, 1fr);
    --gap-cols-sidebar: 280px 1fr;
    
    /* Standard gaps between elements */
    --gap-component: 16px;
    --gap-section: 24px;
    --gap-major: 32px;
}
```

---

## 🔘 Component-Specific Tokens

### Button
```css
:root {
    --btn-padding-sm: 8px 16px;
    --btn-padding-md: 12px 24px;
    --btn-padding-lg: 16px 32px;
    --btn-radius: var(--radius-md);
    --btn-font-weight: var(--font-semibold);
    --btn-transition: var(--transition-fast);
}
```

### Form
```css
:root {
    --form-padding: 12px 16px;
    --form-radius: var(--radius-md);
    --form-border-width: 1px;
    --form-border-color: var(--color-border);
    --form-focus-outline: 0 0 0 3px rgba(15, 23, 42, 0.1);
    --form-font-size: 15px;
}
```

### Card
```css
:root {
    --card-padding: 24px;
    --card-radius: var(--radius-lg);
    --card-border: 1px solid var(--color-border-light);
    --card-shadow: var(--shadow-sm);
    --card-shadow-hover: var(--shadow-md);
}
```

### Badge
```css
:root {
    --badge-padding: 6px 12px;
    --badge-radius: var(--radius-sm);
    --badge-font-size: 12px;
    --badge-font-weight: var(--font-semibold);
    --badge-text-transform: uppercase;
    --badge-letter-spacing: 0.5px;
}
```

### Table
```css
:root {
    --table-header-bg: var(--color-bg-light);
    --table-header-text: var(--color-text-secondary);
    --table-header-font-weight: var(--font-semibold);
    --table-cell-padding: 16px;
    --table-border: 1px solid var(--color-border-light);
    --table-row-hover-bg: var(--color-bg-lighter);
}
```

### Alert
```css
:root {
    --alert-padding: 16px 20px;
    --alert-radius: var(--radius-md);
    --alert-border-width: 4px;
    --alert-border-position: left;
}
```

---

## 🎯 Usage Examples

### Using Tokens in CSS
```css
/* Button component */
.btn {
    padding: var(--btn-padding-md);
    border-radius: var(--btn-radius);
    font-weight: var(--btn-font-weight);
    transition: var(--btn-transition);
}

/* Card component */
.card {
    padding: var(--card-padding);
    border-radius: var(--card-radius);
    border: var(--card-border);
    box-shadow: var(--card-shadow);
}

.card:hover {
    box-shadow: var(--card-shadow-hover);
}

/* Grid layout */
.grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: var(--gap-section);
}

/* Spacing */
.section {
    padding: var(--space-lg);
    margin-bottom: var(--space-xl);
}
```

### Using Tokens in Blade/HTML
```blade
<!-- Dynamic classes using Tailwind or Bootstrap with tokens -->
<div class="p-md mb-lg">Content here</div>

<!-- Or with inline styles using CSS variables -->
<div style="padding: var(--space-md); margin-bottom: var(--space-lg);">Content</div>

<!-- Card with tokens -->
<div class="card" style="background: var(--color-bg-white); 
                         padding: var(--card-padding);
                         border: var(--card-border);">
    Card content
</div>
```

---

## 🔄 Breakpoint Tokens

```css
:root {
    /* Mobile First Approach */
    --breakpoint-sm: 640px;     /* Small devices */
    --breakpoint-md: 768px;     /* Tablets */
    --breakpoint-lg: 1024px;    /* Desktops */
    --breakpoint-xl: 1280px;    /* Large desktops */
    --breakpoint-2xl: 1536px;   /* Extra large */
}

/* Media query usage */
@media (min-width: var(--breakpoint-md)) {
    .sidebar-layout {
        grid-template-columns: 280px 1fr;
    }
}
```

---

## 🎨 Complete CSS Variables Reference

```css
:root {
    /* ===== COLORS ===== */
    
    /* Primary */
    --color-primary: #0F172A;
    --color-secondary: #475569;
    --color-tertiary: #1E293B;
    --color-accent: #B8860B;
    --color-accent-light: #F4E4C1;
    
    /* Semantic */
    --color-success: #047857;
    --color-success-light: #ECFDF5;
    --color-success-dark: #022C1E;
    --color-warning: #B45309;
    --color-warning-light: #FFFBEB;
    --color-warning-dark: #78350F;
    --color-danger: #DC2626;
    --color-danger-light: #FEE2E2;
    --color-danger-dark: #7F1D1D;
    --color-info: #3B82F6;
    --color-info-light: #EFF6FF;
    --color-info-dark: #1E40AF;
    
    /* Neutral */
    --color-bg-white: #FFFFFF;
    --color-bg-light: #F3F4F6;
    --color-bg-lighter: #FAFBFC;
    --color-text-primary: #1E293B;
    --color-text-secondary: #475569;
    --color-text-muted: #6B7280;
    --color-text-disabled: #9CA3AF;
    --color-border-light: #E5E7EB;
    --color-border: #D1D5DB;
    
    /* ===== TYPOGRAPHY ===== */
    --font-serif: "Georgia", serif;
    --font-sans: -apple-system, BlinkMacSystemFont, "Segoe UI", "Roboto", sans-serif;
    --text-xs: 12px;
    --text-sm: 13px;
    --text-base: 15px;
    --text-lg: 16px;
    --text-xl: 18px;
    --text-2xl: 20px;
    --text-3xl: 24px;
    --text-4xl: 32px;
    --font-light: 300;
    --font-normal: 400;
    --font-medium: 500;
    --font-semibold: 600;
    --font-bold: 700;
    --line-tight: 1.2;
    --line-normal: 1.4;
    --line-relaxed: 1.5;
    --line-loose: 1.6;
    
    /* ===== SPACING ===== */
    --space-0: 0px;
    --space-xs: 8px;
    --space-sm: 16px;
    --space-md: 24px;
    --space-lg: 32px;
    --space-xl: 40px;
    --space-2xl: 48px;
    --space-3xl: 64px;
    
    /* ===== BORDERS & RADIUS ===== */
    --radius-none: 0px;
    --radius-sm: 4px;
    --radius-md: 6px;
    --radius-lg: 8px;
    --radius-xl: 12px;
    --radius-full: 9999px;
    
    /* ===== SHADOWS ===== */
    --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.08);
    --shadow-lg: 0 10px 30px rgba(0, 0, 0, 0.15);
    --shadow-xl: 0 20px 60px rgba(0, 0, 0, 0.2);
    
    /* ===== TRANSITIONS ===== */
    --transition-fast: 0.15s ease-out;
    --transition-normal: 0.2s ease-out;
    --transition-slow: 0.3s ease-out;
    
    /* ===== BREAKPOINTS ===== */
    --breakpoint-sm: 640px;
    --breakpoint-md: 768px;
    --breakpoint-lg: 1024px;
    --breakpoint-xl: 1280px;
    --breakpoint-2xl: 1536px;
    
    /* ===== COMPONENT SIZES ===== */
    --container-xl: 1280px;
    --sidebar-width: 280px;
    --header-height: 64px;
    --btn-padding-sm: 8px 16px;
    --btn-padding-md: 12px 24px;
    --btn-padding-lg: 16px 32px;
    --form-padding: 12px 16px;
    --card-padding: 24px;
    --badge-padding: 6px 12px;
    --table-cell-padding: 16px;
    --alert-padding: 16px 20px;
}
```

---

## 📝 Implementation Notes

1. **Use CSS variables everywhere** - Enables theme switching and maintenance
2. **Mobile-first approach** - Start with mobile tokens, adjust for larger screens
3. **8px base unit** - All spacing should be multiples of 8px
4. **Color contrast** - Always verify WCAG AA minimum (4.5:1 for body text)
5. **Accessibility** - Include focus states and sufficient visual feedback
6. **Consistency** - Use the same tokens across all components

---

**Document Version:** 1.0
**Last Updated:** January 25, 2026
**Status:** Ready for Implementation
