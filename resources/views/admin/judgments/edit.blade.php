@extends('layouts.admin')

@section('content')
<h3>Edit Judgment</h3>

<form method="POST" action="{{ route('admin.judgments.update',$judgment->id) }}">
@csrf @method('PUT')

<select name="case_id" class="form-control mb-2">
@foreach($cases as $case)
<option value="{{ $case->id }}" {{ $judgment->case_id==$case->id?'selected':'' }}>
{{ $case->case_no }}
</option>
@endforeach
</select>

<input type="date" name="judgment_date" value="{{ $judgment->judgment_date }}" class="form-control mb-2">
<input type="text" name="title" value="{{ $judgment->title }}" class="form-control mb-2">
<textarea name="summary" class="form-control mb-2">{{ $judgment->summary }}</textarea>

<button class="btn btn-primary">Update</button>
</form>
@endsection
