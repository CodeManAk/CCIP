<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CCIP</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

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

                <a href="{{ route('admin.add.form') }}" class="btn btn-success mt-5"><i class="bi bi-person-plus me-1"></i> Add New Admin</a>
                <a href="{{ route('admin.logout') }}" class="btn btn-danger mt-3" onclick="return confirm('Are you sure you want to logout?');">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-0">

                <!-- Header -->
                <div class="header">
                    <h3>Welcome, Admin</h3>
                </div>

                <!-- Dashboard Content -->
                <div class="container mt-4">
                    <div class="row g-4">

                        <!-- Total Cases -->
                        <div class="col-md-3">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <i class="bi bi-folder2-open fs-1 mb-2"></i>
                                    <h5>Total Cases</h5>
                                    <h2>{{ $totalCases }}</h2>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Cases -->
                        <div class="col-md-3">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <i class="bi bi-hourglass-split fs-1 mb-2"></i>
                                    <h5>Pending Cases</h5>
                                    <h2>{{ $pendingCases }}</h2>
                                </div>
                            </div>
                        </div>

                        <!-- Judgments -->
                        <div class="col-md-3">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <i class="bi bi-file-earmark-text fs-1 mb-2"></i>
                                    <h5>Judgments</h5>
                                    <h2>{{ $totalJudgments }}</h2>
                                </div>
                            </div>
                        </div>

                        <!-- Users -->
                        <div class="col-md-3">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <i class="bi bi-people fs-1 mb-2"></i>
                                    <h5>Users</h5>
                                    <h2>{{ $totalUsers }}</h2>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Recent Cases List -->
                    <div class="card shadow-sm border-0 mt-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Recent Cases</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Case No.</th>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Year</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentCases as $case)
                                        <tr>
                                            <td>{{ $case->case_number }}</td>
                                            <td>{{ $case->title }}</td>
                                            <td>{{ $case->caseType->type_name ?? 'N/A' }}</td>
                                            <td>
                                                @if($case->status === 'Pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                @else
                                                    <span class="badge bg-success">Disposed</span>
                                                @endif
                                            </td>
                                            <td>{{ $case->year }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">No recent cases found</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
