@extends('layouts.admin')

@section('content')
<h1>Edit Case Type</h1>

<form method="POST" action="{{ route('admin.caseTypes.update', $caseType->id) }}">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Case Type Name</label>
        <input type="text" name="type_name" class="form-control" value="{{ $caseType->type_name }}" required>
    </div>
    <button class="btn btn-success">Update</button>
    <a href="{{ route('admin.caseTypes.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
