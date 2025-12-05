@extends('layouts.admin')

@section('content')

    <h3 class="mb-4">Welcome, Admin 👋</h3>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="card-dashboard card text-center">
                <i class="bi bi-folder2-open fs-1 mb-2"></i>
                <h6>Total Cases</h6>
                <h2>{{ $totalCases }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-dashboard card text-center">
                <i class="bi bi-hourglass-split fs-1 mb-2"></i>
                <h6>Pending</h6>
                <h2>{{ $pendingCases }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-dashboard card text-center">
                <i class="bi bi-file-earmark-text fs-1 mb-2"></i>
                <h6>Judgments</h6>
                <h2>{{ $totalJudgments }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-dashboard card text-center">
                <i class="bi bi-people fs-1 mb-2"></i>
                <h6>Users</h6>
                <h2>{{ $totalUsers }}</h2>
            </div>
        </div>

    </div>


    <div class="card shadow-sm border-0 mt-5">
        <div class="card-header bg-white">
            <strong>Recent Cases</strong>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0 table-striped">
                <thead class="table-light">
                    <tr>
                        <th>Case No</th>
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
                                <span class="badge {{ $case->status == 'pending' ? 'bg-warning' : 'bg-success' }}">
                                    {{ ucfirst($case->status) }}
                                </span>
                            </td>

                            <td>{{ $case->filing_date }}</td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-3">No recent cases found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection