@extends('layouts.admin')

@section('content')

<h3>Add Judgment</h3>

{{-- Case info --}}
<div class="mb-3">
    <strong>Add Judgment For Case No:</strong> {{ $case->case_number }}
</div>

@if(isset($judgment))
    <form method="POST" action="{{ route('admin.judgments.update', $judgment->id) }}">
        @csrf
        @method('PUT')
@else
    <form method="POST" action="{{ route('admin.case.judgment.store', $id ?? encrypt($case->id)) }}">
        @csrf
@endif

    {{-- Hidden case id --}}
    <input type="hidden" name="case_id" value="{{ old('case_id', $judgment->case_id ?? $case->id ?? '') }}">

    <div class="mb-2">
        <label>Judgment Date</label>
        <input type="date" name="judgment_date" class="form-control" required value="{{ old('judgment_date', isset($judgment) ? $judgment->judgment_date : '') }}">
    </div>

        <div class="mb-2">
        <label>Title</label>
        <input type="text" name="title" class="form-control" placeholder="Title" required value="{{ old('title', isset($judgment) ? $judgment->title : ($case->title ?? '')) }}">
    </div>

    <div class="mb-3">
        <label>Summary</label>
        <textarea name="summary" class="form-control" rows="4" placeholder="Summary" required>{{ old('summary', isset($judgment) ? $judgment->summary : '') }}</textarea>
    </div>

    <button type="submit" class="btn btn-success">
        {{ isset($judgment) ? 'Update Judgment' : 'Save Judgment' }}
    </button>
</form>

@endsection
