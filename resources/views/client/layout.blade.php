<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Panel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f7f8fc;
            font-family: 'Inter', sans-serif;
        }

        .navbar {
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .page-wrapper {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
        }

        .card-custom {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 14px rgba(0,0,0,0.05);
        }

        .nav-link.active {
            font-weight: 600;
            color: #0d6efd !important;
        }

        .nav-link:hover {
            color: #0d6efd;
        }

        .logout-btn {
            border: none;
            background: transparent;
            color: #dc3545;
            font-size: 15px;
        }

        .logout-btn:hover {
            color: #b02a37;
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg bg-white px-4">
        <a class="navbar-brand fw-bold" href="#">
            ⚖️ CCIP -  Court Case Information Portal
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse ms-4" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}"
                       href="{{ route('client.dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}"
                       href="{{ route('client.dashboard') }}">
                        <i class="bi bi-speedometer2"></i> option2
                    </a>
                </li>

                {{-- Future Pages --}}
                <!--
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-folder"></i> My Cases</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-calendar-event"></i> Hearings</a></li>
                -->
            </ul>

            <!-- Logout -->
            <a href="{{ route('client.logout') }}" class="logout-btn">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </nav>


    <!-- CONTENT WRAPPER -->
    <div class="page-wrapper">
        <div class="card card-custom p-4">
            @yield('content')
        </div>
    </div>


    <!-- Bootstrap Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
