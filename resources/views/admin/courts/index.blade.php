@extends('layouts.admin')

@section('content')
<div class="container">

    <h2>Court List</h2>
    <a href="{{ route('admin.courts.create') }}" class="btn btn-primary mb-2">Add Court</a>

    <table class="table table-bordered" id="courtTable">
        <thead>
            <tr>
                {{-- <th>ID</th> --}}
                <th>Name</th>
                <th>Type</th>
                <th>Location</th>
                <th>Judges</th>
                <th width="150">Actions</th>
            </tr>
        </thead>
    </table>

</div>
@endsection

@section('scripts')
<script>
$(function(){

    $('#courtTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.courts.index') }}",
        columns: [
            // {data:'id'},
            {data:'name'},
            {data:'type'},
            {data:'location'},
            {data:'judges', orderable:false, searchable:false},
            {data:'action', orderable:false, searchable:false},
        ]
    });

});

// delete court
function deleteCourt(id) {
    if (confirm("Are you sure?")) {
        $.ajax({
            url: "/admin/courts/" + id,
            type: "DELETE",
            data: {_token: "{{ csrf_token() }}"},
            success: function(){
                $('#courtTable').DataTable().ajax.reload();
            }
        });
    }
}
</script>
@endsection
