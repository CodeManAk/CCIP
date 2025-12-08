@extends('layouts.admin')

@section('content')
    <div class="container col-md-4">
        <h1>Add New Case</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.cases.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Case Number</label>
                <input type="text" name="case_number" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Case Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Case Type</label>
                <select name="case_type_id" class="form-control" required>
                    <option value="">-- Select Case Type --</option>
                    @foreach($caseTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->type_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Year</label>
                <input type="number" name="year" class="form-control" value="{{ date('Y') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Filing Date</label>
                <input type="date" name="filing_date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="pending">Pending</option>
                    <option value="disposed">Disposed</option>
                </select>
            </div>

            {{-- <div class="mb-3">
                <label class="form-label d-block">Is Public</label>

                <label class="form-check-label me-2">
                    <input type="radio" name="isPublic" value="1" checked> True
                </label>

                <label class="form-check-label">
                    <input type="radio" name="isPublic" value="0"> False
                </label>
            </div> --}}
            <div class="form-check form-switch pb-1">
                <input class="form-check-input" type="checkbox" name="isPublic" role="switch" id="flexSwitchCheckChecked" checked>
                <label class="form-check-label" for="flexSwitchCheckChecked">Is Public</label>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4"></textarea>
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


            <button type="submit" class="btn btn-primary">Add Case</button>
            <a href="{{ route('admin.cases.index') }}" class="btn btn-secondary">Cancel</a>

        </form>
    </div>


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