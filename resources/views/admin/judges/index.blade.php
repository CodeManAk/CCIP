@extends('layouts.admin')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h2>Judges List</h2>
        <a href="{{ route('admin.judges.create') }}" class="btn btn-primary">Add Judge</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered" id="judgeTable">
        <thead class="bg-light">
            <tr>
                {{-- <th>ID</th> --}}
                <th>Judge Name</th>
                <th>Designation</th>
                <th>Court</th>
                <th width="180px">Actions</th>
            </tr>
        </thead>
    </table>

</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {

    $('#judgeTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.judges.index') }}",
        columns: [
            // { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'designation', name: 'designation' },
            { data: 'court_name', name: 'court_name' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ]
    });

});

// delete function
function deleteJudge(id) {
    if (confirm("Are you sure?")) {
        $.ajax({
            url: "/admin/judges/" + id,
            type: "DELETE",
            data: {_token: "{{ csrf_token() }}"},
            success: function() {
                $('#judgeTable').DataTable().ajax.reload();
            }
        });
    }
}
</script>
@endsection
