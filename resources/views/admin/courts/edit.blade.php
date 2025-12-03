<div>
    @extends('layouts.admin')

    @section('content')
        <div class="container col-md-6">

            <h2 class="mb-3">Edit Court</h2>

            <form action="{{ route('admin.courts.update', $court->id) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label>Court Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $court->name }}" required>
                </div>

                <div class="mb-3">
                    <label>Type</label>
                    <input type="text" name="type" class="form-control" value="{{ $court->type }}">
                </div>

                <div class="mb-3">
                    <label>Location</label>
                    <input type="text" name="location" class="form-control" value="{{ $court->location }}">
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="{{ route('admin.courts.index') }}" class="btn btn-secondary">Cancel</a>

            </form>
        </div>
    @endsection
</div>