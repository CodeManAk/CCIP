<div>
    @extends('layouts.admin')

@section('content')
<div class="container col-md-6">

    <h2 class="mb-3">Add New Court</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.courts.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Court Name</label>
            <input type="text" name="name" class="form-control" required placeholder="Enter court name">
        </div>

        <div class="mb-3">
            <label>Type</label>
            <input type="text" name="type" class="form-control" placeholder="District / Taluka / Family Court">
        </div>

        <div class="mb-3">
            <label>Location</label>
            <input type="text" name="location" class="form-control" placeholder="City / District">
        </div>

        <button class="btn btn-primary">Create Court</button>
        <a href="{{ route('admin.courts.index') }}" class="btn btn-secondary">Cancel</a>

    </form>

</div>
@endsection

</div>
