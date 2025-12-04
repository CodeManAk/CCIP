@extends('layouts.admin')

@section('content')
<div class="container">

    <h2>Add Judge</h2>

    <form action="{{ route('admin.judges.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Select Court</label>
        <select name="court_id" class="form-control">
            @foreach($courts as $court)
                <option value="{{ $court->id }}">{{ $court->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Judge Name</label>
        <input name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Code</label>
        <input name="code" class="form-control">
    </div>

    <div class="mb-3">
        <label>Designation</label>
        <select name="designation" class="form-control" required>
            <option value="" disabled selected>Select Designation</option>

            @php
                $designations = [
                    'District Judge',
                    'Sessions Judge',
                    'Civil Judge',
                    'Senior Civil Judge',
                    'Additional District Judge',
                    'Magistrate',
                    'Chief Judge',
                    'Ad-hoc Judge'
                ];
            @endphp

            @foreach($designations as $designation)
                <option value="{{ $designation }}">{{ $designation }}</option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-success">Save</button>

</form>


</div>
@endsection
