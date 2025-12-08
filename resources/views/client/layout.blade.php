<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Panel - CCIP</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('assets/css/global.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/client-layout.css') }}">
</head>

<body>

<div class="overlay"></div>

<!-- NAVBAR -->
<div class="top-nav">
    <div class="brand-title">⚖️ CCIP Portal</div>

    <div class="nav-menu d-none d-md-flex">
        <a href="{{ route('client.dashboard') }}" class="{{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
           <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="{{ route('client.cases.index') }}" class="{{ request()->routeIs('client.cases.index') ? 'active' : '' }}">
           <i class="bi bi-folder"></i> My Cases
        </a>

        <a href="{{ route('client.courts.index') }}" class="{{ request()->routeIs('client.courts.index') ? 'active' : '' }}">
           <i class="bi bi-bank"></i> Courts
        </a>
    </div>

    <a href="{{ route('client.logout') }}" class="logout-btn">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>

    <button id="mobile-toggle" class="btn btn-outline-primary d-md-none">☰</button>

</div>

<!-- CONTENT -->
<div class="content-wrapper">
    <div class="card-custom">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
