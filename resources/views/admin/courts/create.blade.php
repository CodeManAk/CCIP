@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Add Court</h2>

    <form action="{{ route('admin.courts.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="mb-3">
            <label>Type</label>
            <input type="text" name="type" class="form-control">
        </div>

        <div class="mb-3">
            <label>Location</label>
            <input type="text" name="location" class="form-control">
        </div>

        <button class="btn btn-success">Save</button>
    </form>

</div>
@endsection
