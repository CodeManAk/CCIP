@extends('layouts.admin')

@section('content')
<a href="{{ url('admin/dashboard') }}" class="btn btn-secondary mb-4">Back</a>

<h1 class="mb-4">Cases</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('admin.cases.create') }}" class="btn btn-primary mb-3">Add New Case</a>

<table class="table table-bordered" id="casesTable">
    <thead>
        <tr>
            <th>#</th>
            <th>Case Number</th>
            <th>Title</th>
            <th>Type</th>
            <th>Year</th>
            <th>Status</th>
            <th>Filing Date</th>
            <th>Actions</th>
        </tr>
    </thead>
</table>

@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#casesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.cases.data') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'case_number', name: 'case_number' },
            { data: 'title', name: 'title' },
            { data: 'case_type', name: 'caseType.type_name' },
            { data: 'year', name: 'year' },
            { data: 'status', name: 'status' },
            { data: 'filing_date', name: 'filing_date' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush
