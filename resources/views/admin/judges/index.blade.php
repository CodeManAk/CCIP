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

    <table class="table table-bordered">
        <thead class="bg-light">
            <tr>
                <th>ID</th>
                <th>Judge Name</th>
                <th>Designation</th>
                <th>Court</th>
                <th width="180px">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($judges as $judge)
        <tr>
            <td>{{ $judge->id }}</td>
            <td>{{ $judge->name }}</td>
            <td>{{ $judge->designation ?? '-' }}</td>
            
            {{-- {{ dd($judge->court_id) }} --}}
            <td>{{ $judge->courts->name ?? '-' }}</td>
           
            <td>
                <a href="{{ route('admin.judges.edit', $judge->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('admin.judges.destroy', $judge->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>

    <div class="paginationDiv">
        {{ $judges->links('pagination::bootstrap-5') }}
    </div>

</div>
@endsection
