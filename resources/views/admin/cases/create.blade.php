@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold m-0">Add New Case Entry</h5>
        </div>
        <div class="card-body">
            <form id="addCaseForm">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Case Number (Real ID)</label>
                        <input type="text" name="case_number" class="form-control" placeholder="e.g., WP/2026/102" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Assign to Client (Email)</label>
                        <select name="user_id" class="form-select shadow-none" required>
                            <option value="">Select Registered Client</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->name }} ({{ $client->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Case Title</label>
                        <input type="text" name="title" class="form-control" placeholder="Petitioner vs Respondent" required>
                    </div>
                    <div class="col-md-12 mt-4 text-end">
                        <button type="submit" class="btn btn-primary px-5 py-2" id="saveCaseBtn">Save Case & Notify Client</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
$('#addCaseForm').on('submit', function(e) {
    e.preventDefault();
    let btn = $('#saveCaseBtn');
    btn.prop('disabled', true).text('Processing...');

    $.ajax({
        url: "{{ route('admin.cases.store') }}",
        method: "POST",
        data: $(this).serialize(),
        success: function(res) {
            alert('Case added and Client notified!');
            window.location.href = "{{ route('admin.cases.index') }}";
        },
        error: function(err) {
            btn.prop('disabled', false).text('Save Case');
            let errors = err.responseJSON.errors;
            alert(Object.values(errors)[0][0]); // Show validation error
        }
    });
});
</script>
@endsection
@endsection