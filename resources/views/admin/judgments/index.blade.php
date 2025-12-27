@extends('layouts.admin')

@section('content')
<h3>Judgments</h3>
<a href="{{ route('admin.judgments.create') }}" class="btn btn-primary mb-2">Add Judgment</a>

<table class="table table-bordered">
<tr>
    <th>Case</th>
    <th>Title</th>
    <th>Date</th>
    <th>Action</th>
</tr>

@foreach($judgments as $j)
<tr>
    <td>{{ $j->case->case_no ?? '' }}</td>
    <td>{{ $j->title }}</td>
    <td>{{ $j->judgment_date }}</td>
    <td>
        <a href="{{ route('admin.judgments.edit',$j->id) }}" class="btn btn-sm btn-warning">Edit</a>
        <form action="{{ route('admin.judgments.destroy',$j->id) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Delete</button>
        </form>
    </td>
</tr>
@endforeach
</table>
@endsection
