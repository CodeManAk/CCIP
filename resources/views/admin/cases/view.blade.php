<div>
    
    @extends('layouts.admin')

@section('content')

<a href="{{ url()->previous() }}" class="btn btn-secondary mb-5">Back</a>
<h3>Case Details</h3>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <td>{{ $case->id }}</td>
    </tr>
    <tr>
        <th>Case Title</th>
        <td>{{ $case->title }}</td>
    </tr>
    <tr>
        <th>Description</th>
        <td>{{ $case->description }}</td>
    </tr>
    <tr>
        <th>Status</th>
        <td>{{ $case->status }}</td>
    </tr>
    <tr>
        <th>Created At</th>
        <td>{{ $case->created_at }}</td>
    </tr>
</table>
<div class="mb-3">
    <a href="{{ route('admin.party.create', $case->id) }}" class="btn btn-primary btn-sm">
        Add Party
    </a>

    <a href="{{ route('admin.case.hearing.create', $case->id) }}" class="btn btn-success btn-sm">
        Add Hearing
    </a>

    <a href="{{ route('admin.case.judgement.create', $case->id) }}" class="btn btn-warning btn-sm">
        Add Judgement
    </a>
</div>


@endsection

</div>
