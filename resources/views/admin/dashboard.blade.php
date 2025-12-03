{{-- <!DOCTYPE html>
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
  
             --}}
             @extends('layouts.admin')

@section('content')
           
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
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentCases as $case)
                                        <tr>
                                            <td>{{ $case->case_number }}</td>
                                            <td>{{ $case->title }}</td>
                                            <td>{{ $case->caseType->type_name ?? 'N/A' }}</td>
                                            <td>
                                                @if($case->status === 'pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                @else
                                                    <span class="badge bg-success">Disposed</span>
                                                @endif
                                            </td>
                                            <td>{{ $case->filing_date }}</td>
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
@endsection
    <!-- Bootstrap JS -->
   
