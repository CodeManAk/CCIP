<div>
    <!DOCTYPE html>
    <html>

    <head>
        
          <title>Admin Dashboard - CCIP</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
        body {
            background: #f0f2f5;
        }

        .sidebar {
            height: 100vh;
            background: #1f2937;
            color: white;
            padding-top: 20px;
        }

        .sidebar a {
            text-decoration: none;
            color: #cbd5e1;
            display: block;
            padding: 12px 20px;
            font-size: 16px;
        }

        .sidebar a:hover {
            background: #374151;
            color: #fff;
        }

        .header {
            background: #fff;
            padding: 15px 25px;
            border-bottom: 1px solid #ddd;
        }
    </style>
    </head>

    <body>
          <div class="container-fluid">
        <div class="row">
<!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <h4 class="text-center mb-4">Admin Panel</h4>

            <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="{{ route('admin.cases.index') }}"><i class="bi bi-folder2-open me-2"></i> Manage Cases</a>
            <a href="{{ route('admin.case-types.index') }}"><i class="bi bi-journal-text me-2"></i> Case Types</a>
            <a href="#"><i class="bi bi-calendar-event me-2"></i> Hearings</a>
            <a href="#"><i class="bi bi-file-earmark-text me-2"></i> Judgments</a>
            <a href="{{ route('admin.party.index') }}"><i class="bi bi-people me-2"></i> Parties</a>
            <a href="{{ route('admin.courts.index') }}"><i class="bi bi-people me-2"></i> Court</a>
            <a href="{{ route('admin.judges.index') }}"><i class="bi bi-people me-2"></i> Judges</a>

            <a href="{{ route('admin.add.form') }}" class="btn btn-success mt-5"><i class="bi bi-person-plus me-1"></i>
                Add New Admin</a>
            <a href="{{ route('admin.logout') }}" class="btn btn-danger mt-3"
                onclick="return confirm('Are you sure you want to logout?');">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </a>
        </div>
 <!-- Main Content -->
            <div class="col-md-10 p-0">

        <div class="container mt-5">
            @yield('content')
        </div>
    </div>
    </div>
    </div>  

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
        integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
        integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF"
        crossorigin="anonymous"></script>
    <script>
        var myModal = document.getElementById('myModal')
        var myInput = document.getElementById('myInput')

        myModal.addEventListener('shown.bs.modal', function () {
            myInput.focus()
        })
    </script>

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>