@extends('layouts.admin')

@section('content')
<a href="{{ url('admin/dashboard') }}" class="btn btn-secondary mb-5">Back</a>
<h1>Case Types</h1>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('admin.case-types.create') }}" class="btn btn-primary mb-3">Add Case Type</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Type Name</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($caseTypes as $type)
        <tr>
            <td>{{ $type->id }}</td>
            <td>{{ $type->type_name }}</td>
            <td>{{ $type->created_at }}</td>
            <td>
                <a href="{{ route('admin.case-types.edit', $type->id) }}" class="btn btn-sm btn-warning">Edit</a>
                
                <form action="{{ route('admin.case-types.destroy', $type->id) }}" method="POST" style="display:inline-block">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this Type?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="4">No Case Types found.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="paginationDiv">

    {{ $caseTypes->links('pagination::bootstrap-5') }}
</div>


@endsection
