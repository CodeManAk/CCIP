<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CCIP</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.5/css/dataTables.dataTables.css" />
    <!-- Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">


    <style>
        body {
            background: #f4f6f9;
            font-family: "Inter", sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: #1f2937;
            padding-top: 15px;
            transition: all 0.3s;
            overflow: hidden;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar-header {
            color: white;
            text-align: center;
            font-size: 20px;
            font-weight: 600;
            padding: 15px 10px;
            border-bottom: 1px solid #374151;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            margin: 5px 10px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 15px;
            color: #cbd5e1;
            transition: 0.25s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #334155;
            color: white;
        }

        .sidebar.collapsed a span {
            display: none;
        }

        .sidebar.collapsed .sidebar-header {
            font-size: 0;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            transition: 0.3s;
        }

        .main-content.collapsed {
            margin-left: 80px;
        }

        /* HEADER */
        .header {
            background: white;
            padding: 12px 25px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* CARD STYLE */
        .card-dashboard {
            padding: 25px;
            border-radius: 15px;
            border: none;
            background: white;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
            transition: 0.3s;
        }

        .card-dashboard:hover {
            transform: scale(1.03);
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">Admin Panel</div>

        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>

        <a href="{{ route('admin.cases.index') }}" class="{{ request()->routeIs('admin.cases.*') ? 'active' : '' }}">
            <i class="bi bi-folder2-open"></i><span>Manage Cases</span>
        </a>

        <a href="{{ route('admin.case-types.index') }}" class="{{ request()->routeIs('admin.case-types.*') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i><span>Case Types</span>
        </a>

        <a href="{{ route('admin.hearing.index') }}" class="{{ request()->routeIs('admin.hearing.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-event"></i><span>Hearings</span>
        </a>

        <a href="#"><i class="bi bi-file-earmark-text"></i><span>Judgments</span></a>

        <a href="{{ route('admin.parties.index') }}" class="{{ request()->routeIs('admin.parties.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i><span>Parties</span>
        </a>

        <a href="{{ route('admin.courts.index') }}" class="{{ request()->routeIs('admin.courts.*') ? 'active' : '' }}">
            <i class="bi bi-building"></i><span>Courts</span>
        </a>

        <a href="{{ route('admin.judges.index') }}" class="{{ request()->routeIs('admin.judges.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i><span>Judges</span>
        </a>

        <hr style="border-color:#334155;">

        <a href="{{ route('admin.add.form') }}"><i class="bi bi-person-plus"></i><span>Add Admin</span></a>
        <a href="{{ route('admin.logout') }}"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content" id="main-content">

        <!-- HEADER BAR -->
        <div class="header">
<<<<<<< Updated upstream
            <i id="toggle" class="bi bi-list" style="cursor:pointer; font-size:23px;"></i>
            <strong>Administrator</strong>
=======
            <i style="font-size:24px; cursor:pointer;" class="bi bi-list" id="toggle"></i>

            {{-- <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control" placeholder="Search...">
            </div> --}}

            {{-- <div class="d-flex align-items-center gap-2">
                
                <span>Admin</span>
            </div> --}}
>>>>>>> Stashed changes
        </div>

        <div class="content-area p-4">
            @yield('content')
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
    const myModal = document.getElementById('myModal');
    const myInput = document.getElementById('myInput');

    if(myModal){
        myModal.addEventListener('shown.bs.modal', () => {
            myInput?.focus();
        });
    }
});
    </script>


    @yield('scripts')

</body>

</html>