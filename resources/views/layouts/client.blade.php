<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Client Portal - CCIP')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background: #f8f9fa; font-family: "Inter", sans-serif; }
        .sidebar { width: 250px; position: fixed; height: 100vh; background: #0f172a; color: white; padding: 20px; overflow-y: auto; }
        .sidebar a { color: rgba(255,255,255,0.8); text-decoration: none; display: block; padding: 10px; margin: 5px 0; border-radius: 8px; }
        .sidebar a:hover { background: rgba(255,255,255,0.1); }
        .main-content { margin-left: 250px; padding: 20px; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border-radius: 12px; }
        footer { background: #0f172a; color: white; padding: 20px; margin-top: 50px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h5 class="mb-4"><i class="bi bi-scales"></i> CCIP Client</h5>
        <a href="{{ route('client.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="{{ route('client.cases.index') }}"><i class="bi bi-briefcase"></i> My Cases</a>
        <a href="{{ route('client.messages.index') }}"><i class="bi bi-chat-dots"></i> Messages</a>
        <a href="{{ route('client.courts.index') }}"><i class="bi bi-building"></i> Courts</a>
        <a href="{{ route('client.account') }}"><i class="bi bi-person"></i> My Account</a>
        <a href="{{ route('client.logout') }}" onclick="return confirm('Logout?')"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <footer>
        <p class="text-center text-muted mb-0">&copy; 2026 Court Case Information Portal.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
