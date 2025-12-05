@extends('layouts.admin')

@section('content')
    <div class="container p-4">
        <h2>All Parties</h2>

        <table class="table table-bordered" id="partyTable">
            <thead>
                <tr>
                    {{-- <th>#</th> --}}
                    <th>Party Name</th>
                    <th>Party Type</th>
                    <th>Case ID</th>
                    <th>Case Title</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>

    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            $('#partyTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.parties.data') }}",

                columns: [
                    // { data: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'party_name', orderable: true, searchable: true },
                    { data: 'party_type', orderable: true, searchable: true },
                    { data: 'case_id', orderable: true, searchable: false },
                    { data: 'case_title', orderable: true, searchable: true},
                    { data: 'action', orderable: false, searchable: false },
                ]
            });
        });

    </script>
@endsection