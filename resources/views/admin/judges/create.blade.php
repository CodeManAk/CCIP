<div>
@extends('layouts.admin')

@section('content')
<div class="container col-md-6">

    <h2 class="mb-3">Add New Judge</h2>

    @if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.judges.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Judge Name</label>
            <input type="text" name="name" class="form-control" required placeholder="Enter judge name">
        </div>

        <div class="mb-3">
            <label>Designation</label>
            <input type="text" name="designation" class="form-control" placeholder="e.g. Principal Judge">
        </div>

        <div class="mb-3">
            <label>Select Court</label>
            <select name="court_id" class="form-control" required>
                <option disabled selected>-- Choose Court --</option>
                @foreach($courts as $court)
                    <option value="{{ $court->id }}">{{ $court->name }}</option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Create Judge</button>
        <a href="{{ route('admin.judges.index') }}" class="btn btn-secondary">Cancel</a>

    </form>
</div>
@endsection
</div>
