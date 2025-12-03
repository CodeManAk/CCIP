<div>
@extends('layouts.admin')

@section('content')
<div class="container col-md-6">

    <h2 class="mb-3">Edit Judge</h2>

    <form action="{{ route('admin.judges.update', $judge->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Judge Name</label>
            <input type="text" name="name" class="form-control" 
                   value="{{ $judge->name }}" required>
        </div>

        <div class="mb-3">
            <label>Designation</label>
            <input type="text" name="designation" class="form-control" 
                   value="{{ $judge->designation }}">
        </div>

        <div class="mb-3">
            <label>Select Court</label>
            <select name="court_id" class="form-control" required>
                @foreach($courts as $court)
                    <option value="{{ $court->id }}" 
                        {{ $judge->court_id == $court->id ? 'selected' : '' }}>
                        {{ $court->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('admin.judges.index') }}" class="btn btn-secondary">Cancel</a>

    </form>
</div>
@endsection
</div>
