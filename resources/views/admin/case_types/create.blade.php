@extends('layouts.admin')

@section('content')
<h1>Add Case Type</h1>

<form method="POST" action="{{ route('admin.caseTypes.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Case Type Name</label>
        <input type="text" name="type_name" class="form-control" required value="{{ old('type_name') }}">
    </div>
    <button class="btn btn-primary">Save</button>
    <a href="{{ route('admin.caseTypes.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
