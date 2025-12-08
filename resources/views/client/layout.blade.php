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

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/client-layout.css') }}">
</head>

<body>

<!-- NAVBAR -->
<nav class="main-nav shadow-sm">
    <div class="brand">
        ⚖️ <span>CCIP Portal</span>
    </div>

    <button id="mobile-toggle" class="d-md-none nav-toggle">
        <i class="bi bi-list"></i>
    </button>

    <div class="nav-links">
        <a href="{{ route('client.dashboard') }}" class="{{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="{{ route('client.cases.index') }}" class="{{ request()->routeIs('client.cases.index') ? 'active' : '' }}">
            <i class="bi bi-folder"></i> My Cases
        </a>

        <a href="{{ route('client.courts.index') }}" class="{{ request()->routeIs('client.courts.index') ? 'active' : '' }}">
            <i class="bi bi-bank"></i> Courts
        </a>

        <a href="{{ route('client.logout') }}" class="logout-btn">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</nav>

<!-- PAGE CONTENT -->
<div class="content-wrapper">
    <div class="content-container">
        @yield('content')
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">
    <p class="m-0 fw-semibold">⚖ Court Case Information Portal</p>
    <small class="text-muted">Providing secure and transparent legal access.</small>
    <div class="footer-links mt-2">
        <a href="#">About</a> ·
        <a href="#">Help</a> ·
        <a href="#">Privacy Policy</a>
    </div>
    <p class="small text-secondary mt-2">&copy; {{ date('Y') }} CCIP. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('mobile-toggle').addEventListener('click', () => {
    document.querySelector('.nav-links').classList.toggle('show');
});
</script>

</body>
</html>
