@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Edit Case Type</h2>

    <form action="{{ route('admin.case-types.update', $caseType->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Case Type Name</label>
            <input type="text" name="type_name" class="form-control"
                   value="{{ $caseType->type_name }}" required>
            @error('type_name') <p class="text-danger">{{ $message }}</p> @enderror
        </div>

        <button class="btn btn-success">Update</button>
        <a href="{{ route('admin.case-types.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
