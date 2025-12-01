<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CCIP</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

                <a href="/admin/dashboard">📊 Dashboard</a>
                <a href="/admin/cases">📁 Manage Cases</a>
                <a href="/admin/case-types">📝 Case Types</a>
                <a href="/admin/hearings">📅 Hearings</a>
                <a href="/admin/judgments">⚖ Judgments</a>
                <a href="/admin/parties">👥 Parties</a>
                <a href="{{ route('admin.add.form') }}" class="btn btn-success mb-3">Add New Admin</a>
                <a href="{{ route('admin.logout') }}" class="btn btn-danger mt-auto"
                    onclick="return confirm('Are you sure you want to logout?');">
                    Logout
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
                                    <h5>Total Cases</h5>
                                    <h2>120</h2>
                                </div>
                            </div>
                        </div>

                        <!-- Pending -->
                        <div class="col-md-3">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h5>Pending Cases</h5>
                                    <h2>45</h2>
                                </div>
                            </div>
                        </div>

                        <!-- Judgments -->
                        <div class="col-md-3">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h5>Judgments</h5>
                                    <h2>75</h2>
                                </div>
                            </div>
                        </div>

                        <!-- Users -->
                        <div class="col-md-3">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h5>Users</h5>
                                    <h2>340</h2>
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
                                    <tr>
                                        <td>2024/CR/0012</td>
                                        <td>State vs John Doe</td>
                                        <td>Criminal</td>
                                        <td><span class="badge bg-warning">Pending</span></td>
                                        <td>2024</td>
                                    </tr>

                                    <tr>
                                        <td>2024/CI/0058</td>
                                        <td>ABC Corp vs XYZ Ltd</td>
                                        <td>Civil</td>
                                        <td><span class="badge bg-success">Disposed</span></td>
                                        <td>2024</td>
                                    </tr>

                                    <tr>
                                        <td>2023/CR/0114</td>
                                        <td>State vs Rahul Patil</td>
                                        <td>Criminal</td>
                                        <td><span class="badge bg-warning">Pending</span></td>
                                        <td>2023</td>
                                    </tr>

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