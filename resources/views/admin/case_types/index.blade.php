@extends('layouts.admin')

@section('content')
    <div class="container mt-4">

        <h2>Case Types</h2>
        <a href="{{ route('admin.case-types.create') }}" class="btn btn-primary mb-3">Add Case Type</a>

        <table id="caseTypeTable" class="table table-bordered">
            <thead>
                <tr>
                    {{-- <th>#</th> --}}
                    <th>Type Name</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>

    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            $('#caseTypeTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('admin.case-types.data') }}",
                    type: "POST",
                    data: { _token: "{{ csrf_token() }}" }
                },
                columns: [
                    // { data: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'type_name', orderable: true, searchable: true },
                    { data: 'created_at', className: 'dt-body-left', orderable: true, searchable: false },
                    { data: 'actions', orderable: false, searchable: false }
                ]
            });
        });
    </script>
@endsection