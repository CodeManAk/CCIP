@extends('client.layout')

@section('content')

<h4 class="mb-4 fw-bold">
    <i class="bi bi-folder"></i> All Cases
</h4>

@if($cases->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Case Number</th>
                    <th>Title</th>
                    <th>Case Type</th>
                    <th>Year</th>
                    <th>Filed On</th>
                    <th>Status</th>
                    <th>Public</th>
                    <th width="120">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cases as $index => $case)
                <tr>
                    <td>{{ $cases->firstItem() + $index }}</td>
                    <td>{{ $case->case_number }}</td>
                    <td>{{ $case->title }}</td>
                    <td>{{ $case->caseType->type_name ?? 'N/A' }}</td>
                    <td>{{ $case->year }}</td>
                    <td>{{ \Carbon\Carbon::parse($case->filing_date)->format('d M, Y') }}</td>

                    <td>
                        <span class="badge {{ $case->status == 'Open' ? 'bg-success' : 'bg-danger' }}">
                            {{ $case->status }}
                        </span>
                    </td>

                    <td>
                        @if($case->isPublic)
                            <span class="badge bg-primary">Yes</span>
                        @else
                            <span class="badge bg-secondary">No</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('client.cases.show', $case->id) }}" class="btn btn-sm btn-info">
                            👁 View
                        </a>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3 d-flex justify-content-center">
        {{ $cases->links() }}
    </div>

@else
    <div class="alert alert-warning text-center">
        <i class="bi bi-exclamation-circle"></i> No cases found.
    </div>
@endif

@endsection
