@extends('layouts.admin')

@section('content')
    <div class="container col-md-3">
        <h1>Edit Case</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.cases.update', $case->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- CASE NUMBER --}}
            <div class="mb-3">
                <label for="case_number" class="form-label">Case Number</label>
                <input type="text" name="case_number" id="case_number" class="form-control"
                    value="{{ old('case_number', $case->case_number) }}" required>
            </div>

            {{-- CASE TITLE --}}
            <div class="mb-3">
                <label for="title" class="form-label">Case Title</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $case->title) }}"
                    required>
            </div>

            {{-- CASE TYPE --}}
            <div class="mb-3">
                <label for="case_type_id" class="form-label">Case Type</label>
                <select name="case_type_id" id="case_type_id" class="form-control" required>
                    <option value="">-- Select Case Type --</option>
                    @foreach($caseTypes as $type)
                        <option value="{{ $type->id }}" {{ old('case_type_id', $case->case_type_id) == $type->id ? 'selected' : '' }}>
                            {{ $type->type_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- YEAR --}}
            <div class="mb-3">
                <label for="year" class="form-label">Year</label>
                <input type="number" name="year" id="year" class="form-control" value="{{ old('year', $case->year) }}"
                    required>
            </div>

            {{-- FILING DATE --}}
            <div class="mb-3">
                <label for="filing_date" class="form-label">Filing Date</label>
                <input type="date" name="filing_date" id="filing_date" class="form-control"
                    value="{{ old('filing_date', $case->filing_date) }}" required>
            </div>

            {{-- STATUS --}}
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="pending" {{ old('status', $case->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="disposed" {{ old('status', $case->status) == 'disposed' ? 'selected' : '' }}>Disposed
                    </option>
                </select>
            </div>

            {{-- IS PUBLIC --}}
            {{-- <div class="mb-3">
                <label class="form-label d-block">Is Public</label>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="isPublic" id="isPublicTrue" value="1" {{
                        old('isPublic', $case->isPublic) == '1' ? 'checked' : '' }}>
                    <label class="form-check-label" for="isPublicTrue">True</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="isPublic" id="isPublicFalse" value="0" {{
                        old('isPublic', $case->isPublic) == '0' ? 'checked' : '' }}>
                    <label class="form-check-label" for="isPublicFalse">False</label>
                </div>
            </div> --}}
            <div class="form-check form-switch pb-1">
                <input class="form-check-input" type="checkbox" name="isPublic" role="switch" id="flexSwitchCheckChecked"
                    checked>
                <label class="form-check-label" for="flexSwitchCheckChecked">Is Public</label>
            </div>


            {{-- DESCRIPTION --}}
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" rows="4" class="form-control">
                    {{ old('description', $case->description) }}
                </textarea>
            </div>

            <!-- ------------------------- -->
            <!-- NEW: Court Select -->
            <!-- ------------------------- -->
            <div class="mb-3">
                <label class="form-label">Select Court</label>
                <select name="court_id" id="court_id" class="form-control" required>
                    <option value="">-- Select Court --</option>
                    @foreach($courts as $court)
                        <option value="{{ $court->id }}">{{ $court->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- ---------------------------------------------- -->
            <!-- NEW: Judges Multi-Select (Pivot) -->
            <!-- ---------------------------------------------- -->
            <div class="mb-3">
                <label class="form-label">Assign Judges</label>
                <select name="judge_ids[]" id="judge_ids" class="form-control" multiple required>
                    <!-- Judges will load by AJAX when court selected -->
                </select>
                <small class="text-muted">Hold CTRL to select multiple judges</small>
            </div>


            <button type="submit" class="btn btn-primary">Update Case</button>
            <a href="{{ route('admin.cases.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
@section('scripts')
    {{-- AJAX FOR LOADING JUDGES BASED ON COURT --}}
    <script>
        document.getElementById('court_id').addEventListener('change', function () {

            let courtId = this.value;
            let judgeSelect = document.getElementById('judge_ids');

            judgeSelect.innerHTML = "<option>Loading...</option>";

            fetch("/admin/get-judges/" + courtId)
                .then(res => res.json())
                .then(data => {
                    judgeSelect.innerHTML = "";
                    data.forEach(judge => {
                        judgeSelect.innerHTML += `<option value="${judge.id}">${judge.name}</option>`;
                    });
                });
        });
    </script>
@endsection