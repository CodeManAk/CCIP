@extends('layouts.admin')

@section('content')
<h3>Judgments</h3>
@foreach ($judgments as $judgment)

<a href="{{ route('admin.judgment.create', $judgment->id) }}" class="btn btn-primary mb-2">Add Judgment</a>
@endforeach
<table class="table table-bordered">
<tr>
    <th>Case</th>
    <th>Title</th>
    <th>Date</th>
    <th>Action</th>
</tr>

@foreach ($judgments as $judgment)
<tr>
    <td>{{ $judgment->case_id}}</td>
    <td>{{ $judgment->title }}</td>
    <td>{{ $judgment->judgment_date }}</td>
    <td>
        <a href="{{ route('admin.judgment.edit',$judgment->id) }}" class="btn btn-sm btn-warning">Edit</a>
        <form action="{{ route('admin.judgment.destroy',$judgment->id) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Delete</button>
        </form>
    </td>
</tr>

</table>
@endsection
