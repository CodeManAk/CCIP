@extends('layouts.admin')

@section('content')
<div class="container">

    <h2 class="mb-4">Edit Hearing</h2>

    <form action="{{ route('admin.hearing.update', $hearing->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- CASE SELECT --}}
        <div class="mb-3">
            <label class="form-label">Select Case</label>
            <select name="case_id" class="form-control" required>
                @foreach($cases as $case)
                    <option value="{{ $case->id }}" 
                        {{ $hearing->case_id == $case->id ? 'selected' : '' }}>
                        {{ $case->case_number }} — {{ $case->title ?? '' }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- HEARING DATE --}}
        <div class="mb-3">
            <label class="form-label">Hearing Date</label>
            <input type="date" name="hearing_date" class="form-control"
                   value="{{ $hearing->hearing_date }}" required>
        </div>

        {{-- IS NEXT --}}
        <div class="mb-3">
            <label class="form-label">Is Next Hearing?</label>
            <select name="is_next" class="form-control">
                <option value="0" {{ $hearing->is_next == 0 ? 'selected' : '' }}>No</option>
                <option value="1" {{ $hearing->is_next == 1 ? 'selected' : '' }}>Yes</option>
            </select>
        </div>

        {{-- NOTES --}}
        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" rows="4" class="form-control">{{ $hearing->notes }}</textarea>
        </div>

        <button class="btn btn-primary">Update Hearing</button>
        <a href="{{ route('admin.hearing.index') }}" class="btn btn-secondary">Back</a>


    </form>

</div>
@endsection
