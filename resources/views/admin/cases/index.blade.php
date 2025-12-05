@extends('layouts.admin')

@section('content')
    <div class="container">
        <a href="{{ url('admin/dashboard') }}" class="btn btn-secondary mb-5">Back</a>

        <h1>Cases</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('admin.cases.create') }}" class="btn btn-primary mb-3">Add New Case</a>

        <table id="caseTable" class="table table-bordered table-striped">
            <thead>
                <tr>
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
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {

            $('#caseTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.cases.data') }}",

                columns: [
                    { data: 'case_number', orderable: true, searchable: true },
                    { data: 'title', orderable: false, searchable: true },
                    { data: 'case_type', name: 'caseType.type_name', orderable: false, searchable: true },
                    { data: 'year', orderable: true, searchable: false },
                    { data: 'status', orderable: true, searchable: false },
                    { data: 'filing_date', orderable: true, searchable: true },
                    { data: 'action', orderable: false, searchable: false },
                ],
                order: [[5, 'desc']]
            });

        });
    </script>
@endsection