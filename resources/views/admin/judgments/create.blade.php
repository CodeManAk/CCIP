@extends('layouts.admin')

@section('content')
<h3>Add Judgment</h3>

<form method="POST" action="{{ route('admin.judgments.store') }}">
@csrf

<select name="case_id" class="form-control mb-2">
@foreach($cases as $case)
<option value="{{ $case->id }}">{{ $case->case_no }}</option>
@endforeach
</select>

<input type="date" name="judgment_date" class="form-control mb-2">
<input type="text" name="title" class="form-control mb-2" placeholder="Title">
<textarea name="summary" class="form-control mb-2" placeholder="Summary"></textarea>

<button class="btn btn-success">Save</button>
</form>
@endsection
