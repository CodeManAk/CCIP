@extends('layouts.admin')

@section('content')
<a href="{{ url('admin/dashboard') }}" class="btn btn-secondary mb-5">Back</a>

<h1>Cases</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('admin.cases.create') }}" class="btn btn-primary mb-3">Add New Case</a>

<table id="caseTable" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Case Number</th>
            <th>Title</th>
            <th>Type</th>
            <th>Year</th>
            <th>Status</th>
            <th>Filing Date</th>
            <th>Action</th>
        </tr>
    </thead>
</table>

@endsection

@section('scripts')
<script>
$(document).ready(function () {

    $('#caseTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.cases.data') }}",

        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'case_number' },
            { data: 'title' },
            { data: 'case_type', name: 'caseType.type_name' }, 
            { data: 'year' },
            { data: 'status' },
            { data: 'filing_date' },
            { data: 'action', orderable: false, searchable: false },
        ]
    });

});
</script>
@endsection
