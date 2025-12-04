@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Create Case Type</h2>

    <form action="{{ route('admin.case-types.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Case Type Name</label>
            <input type="text" name="type_name" class="form-control" required>
            @error('type_name') <p class="text-danger">{{ $message }}</p> @enderror
        </div>

        <button class="btn btn-success">Save</button>
        <a href="{{ route('admin.case-types.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
