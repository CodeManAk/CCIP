@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold m-0"><i class="bi bi-file-earmark-pdf text-danger me-2"></i>Upload Final Judgment</h5>
        </div>
        <div class="card-body">
            <form id="judgmentUploadForm" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Select Case</label>
                        <select name="case_id" class="form-select shadow-none" required>
                            <option value="">-- Select Active Case --</option>
                            @foreach($cases as $case)
                                <option value="{{ $case->id }}">{{ $case->case_number }} | {{ $case->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Delivery Date</label>
                        <input type="date" name="delivery_date" class="form-control" required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold">Judgment File (PDF only)</label>
                        <div class="input-group">
                            <input type="file" name="judgment_pdf" class="form-control" accept=".pdf" required>
                            <span class="input-group-text bg-light"><i class="bi bi-cloud-upload"></i></span>
                        </div>
                        <small class="text-muted">Max file size: 5MB</small>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold">Short Summary / Verdict</label>
                        <textarea name="summary" class="form-control" rows="4" placeholder="Briefly explain the court's decision..."></textarea>
                    </div>

                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-danger px-5" id="uploadBtn">
                            <i class="bi bi-check-circle me-2"></i>Publish Judgment
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
$('#judgmentUploadForm').on('submit', function(e) {
    e.preventDefault();
    let formData = new FormData(this);
    let btn = $('#uploadBtn');
    
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Uploading...');

    $.ajax({
        url: "{{ route('admin.judgments.store') }}",
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
            alert('Judgment uploaded and Case closed successfully!');
            window.location.href = "{{ route('admin.judgments.index') }}";
        },
        error: function(err) {
            btn.prop('disabled', false).html('<i class="bi bi-check-circle me-2"></i>Publish Judgment');
            alert('Error: ' + err.responseJSON.message);
        }
    });
});
</script>
@endsection
@endsection