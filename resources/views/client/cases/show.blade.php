@extends('client.layout')

@section('content')
<style>
    .timeline-steps { display: flex; flex-direction: column; position: relative; padding-left: 30px; }
    .timeline-steps::before { content: ""; position: absolute; left: 10px; top: 5px; bottom: 5px; width: 2px; background: #e2e8f0; }
    .step-item { position: relative; padding-bottom: 25px; }
    .step-icon { position: absolute; left: -26px; top: 2px; width: 14px; height: 14px; border-radius: 50%; background: #3b82f6; border: 3px solid white; box-shadow: 0 0 0 2px #3b82f6; }
    .step-item.latest .step-icon { background: #10b981; box-shadow: 0 0 0 2px #10b981; }
    .case-card-header { background: linear-gradient(90deg, #1e293b, #334155); color: white; border-radius: 16px 16px 0 0 !important; }
</style>

<div class="container py-5">
    <a href="{{ route('client.cases.index') }}" class="btn btn-link text-decoration-none text-muted mb-3 p-0">
        <i class="bi bi-arrow-left me-1"></i> Back to List
    </a>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header case-card-header p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="m-0 fw-bold">Case #{{ $case->case_number }}</h4>
                        <span class="badge bg-white text-dark rounded-pill px-3">{{ $case->status }}</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">{{ $case->title }}</h5>
                    <div class="row g-3">
                        <div class="col-6 col-md-4">
                            <small class="text-muted d-block">Type</small>
                            <span class="fw-semibold">{{ $case->caseType->type_name ?? 'N/A' }}</span>
                        </div>
                        <div class="col-6 col-md-4">
                            <small class="text-muted d-block">Filing Date</small>
                            <span class="fw-semibold">{{ $case->filing_date }}</span>
                        </div>
                        <div class="col-6 col-md-4">
                            <small class="text-muted d-block">Year</small>
                            <span class="fw-semibold">{{ $case->year }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Hearing Timeline</h5>
                    <div class="timeline-steps">
                        @foreach($case->hearings as $index => $hearing)
                        <div class="step-item {{ $loop->last ? 'latest' : '' }}">
                            <div class="step-icon"></div>
                            <div class="ms-3">
                                <div class="d-flex justify-content-between">
                                    <h6 class="fw-bold mb-1">{{ \Carbon\Carbon::parse($hearing->hearing_date)->format('d M, Y') }}</h6>
                                    @if($loop->last) <span class="badge bg-success small">Latest</span> @endif
                                </div>
                                <p class="text-muted small mb-0">{{ $hearing->notes ?: 'No notes available for this hearing.' }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-primary text-white">
                <h6 class="fw-bold mb-3 text-uppercase opacity-75">Assigned Court</h6>
                <h5 class="mb-2">Delhi Supreme Court</h5>
                <p class="small opacity-75 mb-0"><i class="bi bi-geo-alt me-1"></i> Block-B, New Delhi, India</p>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6 class="fw-bold mb-3">Parties Involved</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-3 d-flex align-items-center">
                        <div class="rounded-circle bg-light p-2 me-3"><i class="bi bi-person text-primary"></i></div>
                        <div>
                            <small class="text-muted d-block">Petitioner</small>
                            <span class="fw-bold">Rahul Sharma</span>
                        </div>
                    </li>
                    <li class="d-flex align-items-center">
                        <div class="rounded-circle bg-light p-2 me-3"><i class="bi bi-person text-danger"></i></div>
                        <div>
                            <small class="text-muted d-block">Respondent</small>
                            <span class="fw-bold">State of Delhi</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection