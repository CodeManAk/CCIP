@extends('client.layout')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="bi bi-folder2-open text-primary me-2"></i>Legal Records</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item active">Cases</li>
            </ol>
        </nav>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 text-uppercase small fw-bold">Case Info</th>
                        <th class="py-3 text-uppercase small fw-bold">Category</th>
                        <th class="py-3 text-uppercase small fw-bold">Filing Date</th>
                        <th class="py-3 text-uppercase small fw-bold text-center">Status</th>
                        <th class="py-3 text-uppercase small fw-bold text-end px-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cases as $case)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="fw-bold text-dark">{{ $case->case_number }}</div>
                            <div class="small text-muted">{{ Str::limit($case->title, 40) }}</div>
                        </td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">
                                {{ $case->caseType->type_name ?? 'General' }}
                            </span>
                        </td>
                        <td class="text-muted">{{ \Carbon\Carbon::parse($case->filing_date)->format('M d, Y') }}</td>
                        <td class="text-center">
                            @if($case->status == 'Open')
                                <span class="badge bg-success rounded-circle p-1 me-1"><i class="bi bi-check"></i></span>
                                <small class="fw-medium text-success">Active</small>
                            @else
                                <span class="badge bg-secondary rounded-circle p-1 me-1"><i class="bi bi-lock"></i></span>
                                <small class="fw-medium text-muted">Closed</small>
                            @endif
                        </td>
                        <td class="text-end px-4">
                            <a href="{{ route('client.cases.show', $case->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                View Details
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-search display-4 text-muted mb-3 d-block"></i>
                            <p class="text-muted">No cases found matching your criteria.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-4 d-flex justify-content-center">
        {{ $cases->links() }}
    </div>
</div>
@endsection