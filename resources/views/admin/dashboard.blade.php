@extends('layouts.admin')

@section('content')
<style>
    .stat-card {
        border: none;
        border-radius: 16px;
        background: white;
        transition: 0.3s;
        border-left: 5px solid #3b82f6;
    }
    .stat-card:hover { transform: translateY(-5px); }
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold m-0">System Overview</h3>
    <span class="text-muted"><i class="bi bi-calendar3 me-2"></i>{{ date('D, d M Y') }}</span>
</div>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card stat-card shadow-sm p-3" style="border-left-color: #3b82f6;">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="text-muted mb-1">Total Cases</h6>
                    <h2 class="fw-bold mb-0">1,284</h2>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-folder2"></i>
                </div>
            </div>
            <div class="mt-3 small text-success"><i class="bi bi-graph-up me-1"></i>+12% this month</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card shadow-sm p-3" style="border-left-color: #ef4444;">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="text-muted mb-1">Today's Hearings</h6>
                    <h2 class="fw-bold mb-0">24</h2>
                </div>
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
            <div class="mt-3 small text-danger"><i class="bi bi-clock me-1"></i>Next: 10:30 AM</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card shadow-sm p-3" style="border-left-color: #10b981;">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="text-muted mb-1">Judgments</h6>
                    <h2 class="fw-bold mb-0">856</h2>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
            </div>
            <div class="mt-3 small text-muted">98% success rate</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card shadow-sm p-3" style="border-left-color: #f59e0b;">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="text-muted mb-1">Active Judges</h6>
                    <h2 class="fw-bold mb-0">42</h2>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-person-badge"></i>
                </div>
            </div>
            <div class="mt-3 small text-muted">Across 12 courts</div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-4">Recent Case Filings</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Case No.</th>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge bg-light text-dark">#CV-2024-001</span></td>
                            <td>State vs. John Doe</td>
                            <td>Jan 15, 2026</td>
                            <td><span class="badge bg-success bg-opacity-10 text-success">Active</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3">Quick Actions</h5>
            <div class="d-grid gap-2">
                <a href="{{ route('admin.cases.create') }}" class="btn btn-primary py-3 rounded-3"><i class="bi bi-plus-circle me-2"></i>New Case Entry</a>
                <a href="{{ route('admin.judgments.create') }}" class="btn btn-dark py-3 rounded-3"><i class="bi bi-file-earmark-plus me-2"></i>Upload Judgment</a>
            </div>
        </div>
    </div>
</div>
@endsection