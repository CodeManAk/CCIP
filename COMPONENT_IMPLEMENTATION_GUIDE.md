# Court Case Information Portal - UI Component & Implementation Guide

## 🎯 Quick Reference

This guide provides practical implementation details for building the CCIP interface according to the design system specifications.

---

## 📦 Component Implementation Guide

### 1. Header / Navigation Bar

**Blade Template Example:**
```blade
<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('public.index') }}">
            <span class="navbar-emblem">⚖️</span>
            CCIP
        </a>
        <div class="nav-links">
            <a href="{{ route('public.index') }}" class="nav-link">Home</a>
            <a href="{{ route('public.judgments') }}" class="nav-link">Judgments</a>
            
            @auth
                <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
                <a href="{{ route('admin.logout') }}" class="nav-link">Logout</a>
            @endauth
            
            @guest
                <a href="{{ route('loginPage') }}" class="nav-link btn-primary">Login</a>
            @endguest
        </div>
    </div>
</nav>
```

**CSS:**
```css
.navbar {
    background-color: #0F172A;
    padding: 16px 40px;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.navbar-brand {
    font-size: 20px;
    font-weight: 700;
    color: white;
    display: flex;
    align-items: center;
    gap: 12px;
}

.navbar-emblem {
    width: 40px;
    height: 40px;
    background: rgba(184, 134, 11, 0.2);
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #B8860B;
    font-size: 20px;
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
    padding: 8px 0;
    border-bottom: 2px solid transparent;
    transition: all 0.2s;
}

.nav-link:hover {
    color: white;
    border-bottom-color: #B8860B;
}
```

---

### 2. Hero Section (Search)

**Blade Template:**
```blade
<div class="hero">
    <div class="container">
        <h1>Court Case Information Portal</h1>
        <p>Search and access public court cases, hearing information, and judgments</p>
        <form action="{{ route('public.search') }}" method="GET" class="search-box">
            <input type="text" name="q" placeholder="Enter Case Number, Party Name, or Court..." required>
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>
</div>
```

**CSS:**
```css
.hero {
    background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
    color: white;
    padding: 60px 40px;
    text-align: center;
    margin-bottom: 32px;
}

.hero h1 {
    font-family: "Georgia", serif;
    font-size: 40px;
    font-weight: 700;
    margin-bottom: 24px;
}

.hero p {
    font-size: 18px;
    margin-bottom: 24px;
    opacity: 0.9;
}

.search-box {
    display: flex;
    gap: 16px;
    max-width: 600px;
    margin: 0 auto;
}

.search-box input {
    flex: 1;
    padding: 12px 16px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
}
```

---

### 3. Case Card

**Blade Template:**
```blade
<div class="card @if($case->status === 'pending') status-pending @elseif($case->status === 'disposed') status-approved @endif">
    <div class="card-header">
        <h3>{{ $case->case_number }}</h3>
    </div>
    <div class="card-body">
        <p><strong>
            @foreach($case->parties as $party)
                @if($party->role === 'plaintiff') {{ $party->name }} v. @endif
            @endforeach
        </strong></p>
        <p class="text-muted text-small">
            Court: {{ $case->court->name }}<br>
            Filed: {{ $case->filing_date->format('M d, Y') }}
        </p>
        <div style="margin-top: 8px;">
            <span class="badge @if($case->status === 'pending') badge-warning @else badge-success @endif">
                {{ ucfirst($case->status) }}
            </span>
        </div>
    </div>
    <div class="card-footer">
        <a href="{{ route('public.case.show', $case->id) }}" class="btn btn-tertiary">
            View Details →
        </a>
    </div>
</div>
```

**CSS:**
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
}

/* Status Border Variants */
.card.status-pending { border-left: 4px solid #B45309; }
.card.status-approved { border-left: 4px solid #047857; }
.card.status-danger { border-left: 4px solid #DC2626; }
```

---

### 4. Status Badge

**Blade Template:**
```blade
<span class="badge badge-{{ $status === 'pending' ? 'warning' : ($status === 'disposed' ? 'success' : 'danger') }}">
    {{ strtoupper($status) }}
</span>

<!-- Example in table -->
<td>
    @switch($case->status)
        @case('pending')
            <span class="badge badge-warning">Pending</span>
        @break
        @case('disposed')
            <span class="badge badge-success">Disposed</span>
        @break
        @case('closed')
            <span class="badge badge-danger">Closed</span>
        @break
    @endswitch
</td>
```

**CSS:**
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
```

---

### 5. Data Table

**Blade Template:**
```blade
<div class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr>
                <th>Case Number</th>
                <th>Party Names</th>
                <th>Court</th>
                <th>Status</th>
                <th>Filed Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cases as $case)
                <tr>
                    <td><strong>{{ $case->case_number }}</strong></td>
                    <td>
                        @php
                            $plaintiff = $case->parties->where('role', 'plaintiff')->first();
                            $defendant = $case->parties->where('role', 'defendant')->first();
                        @endphp
                        {{ $plaintiff?->name ?? 'N/A' }} v. {{ $defendant?->name ?? 'N/A' }}
                    </td>
                    <td>{{ $case->court->name }}</td>
                    <td>
                        @switch($case->status)
                            @case('pending')
                                <span class="badge badge-warning">Pending</span>
                            @break
                            @case('disposed')
                                <span class="badge badge-success">Disposed</span>
                            @break
                        @endswitch
                    </td>
                    <td>{{ $case->filing_date->format('M d, Y') }}</td>
                    <td><a href="{{ route('public.case.show', $case->id) }}">View</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No cases found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
```

**CSS:**
```css
.table-wrapper {
    overflow-x: auto;
    border: 1px solid #E5E7EB;
    border-radius: 8px;
    margin-top: 16px;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 15px;
    color: #1E293B;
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
```

---

### 6. Form Elements

**Blade Template:**
```blade
<form action="{{ route('case.store') }}" method="POST">
    @csrf
    
    <div class="form-group">
        <label class="form-label form-required">Case Number</label>
        <input type="text" name="case_number" class="form-control @error('case_number') error @enderror" 
               value="{{ old('case_number') }}" required>
        @error('case_number')
            <div class="form-error">{{ $message }}</div>
        @enderror
        <div class="form-help">Format: CR-YYYY-XXXXXX</div>
    </div>
    
    <div class="form-group">
        <label class="form-label form-required">Case Type</label>
        <select name="case_type_id" class="form-select @error('case_type_id') error @enderror" required>
            <option value="">Select a case type...</option>
            @foreach($caseTypes as $type)
                <option value="{{ $type->id }}" @selected(old('case_type_id') == $type->id)>
                    {{ $type->name }}
                </option>
            @endforeach
        </select>
        @error('case_type_id')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="form-group">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-textarea" rows="5">{{ old('description') }}</textarea>
    </div>
    
    <div style="display: flex; gap: 16px;">
        <button type="submit" class="btn btn-primary">Submit Case</button>
        <a href="{{ route('case.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
```

**CSS:**
```css
.form-group {
    margin-bottom: 24px;
}

.form-label {
    display: block;
    font-size: 15px;
    font-weight: 600;
    color: #1E293B;
    margin-bottom: 8px;
}

.form-label.form-required::after {
    content: " *";
    color: #DC2626;
}

.form-control,
.form-select,
.form-textarea {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #D1D5DB;
    border-radius: 6px;
    font-size: 15px;
    font-family: inherit;
    transition: all 0.2s;
}

.form-control:focus,
.form-select:focus,
.form-textarea:focus {
    outline: none;
    border-color: #0F172A;
    box-shadow: 0 0 0 3px rgba(15,23,42,0.1);
}

.form-control.error {
    border-color: #DC2626;
}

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
```

---

### 7. Alert / Notification

**Blade Template:**
```blade
@if(session('success'))
    <div class="alert alert-success">
        ✓ {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        ✕ {{ session('error') }}
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning">
        ⚠ {{ session('warning') }}
    </div>
@endif

@if(session('info'))
    <div class="alert alert-info">
        ℹ {{ session('info') }}
    </div>
@endif
```

**CSS:**
```css
.alert {
    padding: 16px 20px;
    border-radius: 6px;
    border-left: 4px solid;
    margin-bottom: 16px;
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
```

---

### 8. Sidebar Navigation (Client/Admin Portal)

**Blade Template:**
```blade
<div class="sidebar-layout">
    <aside class="sidebar">
        <div class="sidebar-section">
            <div class="sidebar-title">Main</div>
            <a href="{{ route('client.dashboard') }}" 
               class="sidebar-item @active(request()->routeIs('client.dashboard'))">
                📊 Dashboard
            </a>
            <a href="{{ route('client.cases.index') }}" 
               class="sidebar-item @active(request()->routeIs('client.cases.*'))">
                📂 My Cases
            </a>
            <a href="{{ route('client.messages.index') }}" 
               class="sidebar-item @active(request()->routeIs('client.messages.*'))">
                💬 Messages
            </a>
        </div>
        
        <div class="sidebar-section">
            <div class="sidebar-title">Account</div>
            <a href="{{ route('client.account') }}" 
               class="sidebar-item @active(request()->routeIs('client.account'))">
                👤 Profile
            </a>
            <a href="{{ route('client.account') }}#settings" class="sidebar-item">
                ⚙️ Settings
            </a>
            <a href="{{ route('client.logout') }}" class="sidebar-item">
                🚪 Logout
            </a>
        </div>
    </aside>
    
    <main class="main-content">
        @yield('content')
    </main>
</div>
```

**CSS:**
```css
.sidebar-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 32px;
}

.sidebar {
    background-color: #F3F4F6;
    border: 1px solid #E5E7EB;
    border-radius: 8px;
    padding: 24px 0;
    height: fit-content;
    position: sticky;
    top: 80px;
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

@media (max-width: 768px) {
    .sidebar-layout {
        grid-template-columns: 1fr;
    }
    
    .sidebar {
        display: none;
    }
}
```

---

### 9. Breadcrumbs

**Blade Template:**
```blade
<nav class="breadcrumb">
    <span class="breadcrumb-item">
        <a href="{{ route('public.index') }}">Home</a>
    </span>
    <span class="breadcrumb-separator">/</span>
    
    <span class="breadcrumb-item">
        <a href="{{ route('public.cases') }}">Cases</a>
    </span>
    <span class="breadcrumb-separator">/</span>
    
    <span class="breadcrumb-item">
        <a href="{{ route('public.case.show', $case->id) }}">
            {{ $case->case_number }}
        </a>
    </span>
    <span class="breadcrumb-separator">/</span>
    
    <span class="breadcrumb-item active">Details</span>
</nav>
```

**CSS:**
```css
.breadcrumb {
    display: flex;
    gap: 8px;
    align-items: center;
    font-size: 14px;
    margin-bottom: 24px;
    color: #6B7280;
}

.breadcrumb-item a {
    color: #3B82F6;
    text-decoration: none;
}

.breadcrumb-item a:hover {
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

---

### 10. Button Variants

**Blade Template:**
```blade
<!-- Primary Button -->
<button class="btn btn-primary">Primary Action</button>

<!-- Secondary Button -->
<button class="btn btn-secondary">Secondary Action</button>

<!-- Tertiary Button (Subtle) -->
<button class="btn btn-tertiary">Tertiary Action</button>

<!-- Success Button -->
<button class="btn btn-success">Approve</button>

<!-- Danger Button -->
<button class="btn btn-danger">Delete</button>

<!-- Button as Link -->
<a href="#" class="btn btn-primary">Link Button</a>

<!-- With Icon -->
<button class="btn btn-primary">
    📥 Download
</button>

<!-- Disabled State -->
<button class="btn btn-primary" disabled>Disabled</button>
```

**CSS:**
```css
.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border: none;
    border-radius: 6px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
}

.btn-primary {
    background-color: #0F172A;
    color: white;
}

.btn-primary:hover {
    background-color: #1E293B;
    box-shadow: 0 4px 12px rgba(15,23,42,0.2);
}

.btn-secondary {
    background-color: transparent;
    color: #0F172A;
    border: 2px solid #0F172A;
}

.btn-secondary:hover {
    background-color: #F3F4F6;
}

.btn-tertiary {
    background-color: transparent;
    color: #475569;
    border: none;
    padding: 8px 16px;
}

.btn-tertiary:hover {
    background-color: #E5E7EB;
}

.btn-success {
    background-color: #047857;
    color: white;
}

.btn-danger {
    background-color: #DC2626;
    color: white;
}

.btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
```

---

## 🎨 Practical Color Usage Examples

### Case Status Indicators

| Status | Badge Class | Color | Usage |
|--------|------------|-------|-------|
| Pending | badge-warning | #B45309 | Awaiting court action |
| Active | badge-info | #3B82F6 | Ongoing case |
| Disposed | badge-success | #047857 | Judgment issued |
| Closed | badge-danger | #DC2626 | Case concluded |

### Button Usage

| Context | Button Class | Usage |
|---------|-------------|-------|
| Primary Action | btn-primary | Submit, Create, Confirm |
| Secondary | btn-secondary | Cancel, Back |
| Subtle | btn-tertiary | View, Learn More |
| Success | btn-success | Approve, Grant |
| Danger | btn-danger | Delete, Reject |

---

## 📐 Responsive Grid Examples

**Public Portal - Case Cards:**
```blade
<div class="grid-3" style="gap: 24px;">
    @foreach($cases as $case)
        <div class="card">
            <!-- Card content -->
        </div>
    @endforeach
</div>

@media (max-width: 1024px) {
    .grid-3 { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
    .grid-3 { grid-template-columns: 1fr; }
}
```

---

## ✅ Implementation Checklist

- [ ] Header with navigation
- [ ] Hero/search section
- [ ] Case cards with status badges
- [ ] Data tables (sortable, filterable)
- [ ] Forms with validation
- [ ] Alert/notification system
- [ ] Sidebar for authenticated users
- [ ] Buttons (all variants)
- [ ] Breadcrumbs
- [ ] Responsive design (mobile, tablet, desktop)
- [ ] Accessibility (focus states, contrast, ARIA)
- [ ] Color system consistency
- [ ] Typography hierarchy
- [ ] Spacing system (8px grid)

---

**Document Version:** 1.0
**Last Updated:** January 25, 2026
**Status:** Ready for Implementation
