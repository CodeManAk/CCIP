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

    <style>
        body {
            background: #f4f6f9;
            font-family: "Inter", sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: #1f2937;
            position: fixed;
            transition: 0.3s;
            display: flex;
            flex-direction: column;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar-header {
            padding: 20px;
            color: white;
            font-size: 20px;
            font-weight: 600;
            border-bottom: 1px solid #374151;
            text-align: center;
        }

        .sidebar a {
            padding: 14px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #cbd5e1;
            font-size: 15px;
            transition: 0.3s;
            border-radius: 8px;
            margin: 6px 10px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #334155;
            color: white;
        }

        /* Hide text on collapse */
        .sidebar.collapsed a span {
            display: none;
        }

        .sidebar.collapsed .sidebar-header {
            font-size: 0;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 260px;
            transition: 0.3s;
        }

        .main-content.collapsed {
            margin-left: 80px;
        }

        /* HEADER */
        .header {
            background: white;
            padding: 15px 25px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .search-box {
            position: relative;
            width: 300px;
        }

        .search-box input {
            padding-left: 38px;
        }

        .search-box i {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #6b7280;
        }

        .content-area {
            padding: 30px;
        }

        .card-dashboard {
            padding: 25px;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
            background: white;
            transition: 0.2s;
        }

        .card-dashboard:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">Admin</div>

        <a href="{{ route('admin.dashboard') }}" class="active"><i
                class="bi bi-speedometer2"></i><span>Dashboard</span></a>
        <a href="{{ route('admin.cases.index') }}"><i class="bi bi-folder2-open"></i><span>Manage Cases</span></a>
        <a href="{{ route('admin.case-types.index') }}"><i class="bi bi-journal-text"></i><span>Case Types</span></a>
        <a href="#"><i class="bi bi-calendar-event"></i><span>Hearings</span></a>
        <a href="{{ route('admin.judgment.index') }}"><i class="bi bi-file-earmark-text"></i><span>Judgments</span></a>
        <a href="{{ route('admin.parties.index') }}"><i class="bi bi-people"></i><span>Parties</span></a>
        <a href="{{ route('admin.courts.index') }}"><i class="bi bi-building"></i><span>Courts</span></a>
        <a href="{{ route('admin.judges.index') }}"><i class="bi bi-person-badge"></i><span>Judges</span></a>

        <hr style="border-color:#334155;">

        <a href="{{ route('admin.add.form') }}"><i class="bi bi-person-plus"></i><span>Add Admin</span></a>
        <a href="{{ route('admin.logout') }}"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a>
    </div>


    <!-- MAIN CONTENT -->
    <div class="main-content" id="main-content">

        <!-- HEADER -->
        <div class="header">
            <i style="font-size:24px; cursor:pointer;" class="bi bi-list" id="toggle"></i>

            {{-- <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control" placeholder="Search...">
            </div> --}}

            <div class="d-flex align-items-center gap-2">
                {{-- <img src="https://via.placeholder.com/40" class="rounded-circle"> --}}
                <span>Admin</span>
            </div>
        </div>

        <div class="content-area">
            @yield('content')
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
    <script>
        var myModal = document.getElementById('myModal')
        var myInput = document.getElementById('myInput')

        myModal.addEventListener('shown.bs.modal', function () {
            myInput.focus()
        })
    </script>

    <script>
        const toggle = document.getElementById('toggle');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('main-content');

        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('collapsed');
        });
    </script>

    @yield('scripts')

</body>

</html>