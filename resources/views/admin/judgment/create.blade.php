@extends('layouts.admin')

@section('content')

<h3>Add Judgment</h3>

{{-- Case info --}}
<div class="mb-3">
    <strong>Add Judgment For Case No:</strong> {{ $case->case_number }}
</div>

<form method="POST" action="{{ route('admin.case.judgment.store', $id) }}">
    @csrf

    {{-- Hidden case id --}}
    <input type="hidden" name="case_id" value="{{ $case->id }}">

    <div class="mb-2">
        <label>Judgment Date</label>
        <input type="date" name="judgment_date" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Title</label>
        <input type="text" name="title" class="form-control" placeholder="Title" required>
    </div>

    <div class="mb-3">
        <label>Summary</label>
        <textarea name="summary" class="form-control" rows="4" placeholder="Summary" required></textarea>
    </div>

    <button type="submit" class="btn btn-success">
        Save Judgment
    </button>
</form>

@endsection
