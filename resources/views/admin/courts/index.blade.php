<div>
    @extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Court List</h2>
        <a href="{{ route('admin.courts.create') }}" class="btn btn-primary">Add Court</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="bg-light">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Type</th>
                <th>Location</th>
                <th>Judges</th>
                <th width="180px">Actions</th>
            </tr>
        </thead>

        @foreach($courts as $court)
        <tr>
            <td>{{ $court->id }}</td>
            <td>{{ $court->name }}</td>
            <td>{{ $court->type ?? '-' }}</td>
            <td>{{ $court->location ?? '-' }}</td>
            <td>
                @foreach($court->judges as $judge)
                    <span class="badge bg-info">{{ $judge->name }}</span>
                @endforeach
            </td>
            <td>
                <a href="{{ route('admin.courts.edit', $court->id) }}" class="btn btn-warning btn-sm">Edit</a>
                
                <form action="{{ route('admin.courts.destroy', $court->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

    <div class="paginationDiv">

    {{ $courts->links('pagination::bootstrap-5') }}
</div>
</div>
@endsection

</div>
