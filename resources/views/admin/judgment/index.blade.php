@extends('layouts.admin')

@section('content')
<h3>Judgments</h3>
<a href="{{ route('admin.judgments.create') }}" class="btn btn-primary mb-2">Add Judgment</a>
<table class="table table-bordered">
<tr>
    <th>Case</th>
    <th>Title</th>
    <th>Summary</th>
    <th>Date</th>
    <th>Action</th>
</tr>

@foreach ($judgments as $judgment)
<tr>
    <td>{{ $judgment->case->case_number ?? $judgment->case_id }}</td>
    <td>{{ $judgment->judgment_title ?? $judgment->title ?? $judgment->summary ?? '' }}</td>
    <td>
        <!-- {{ \Illuminate\Support\Str::limit($judgment->summary ?? $judgment->title ?? '', 120) }} -->
        <button type="button" class="btn btn-sm btn-link text-primary show-summary" data-title="{{ e($judgment->title ?? '') }}" data-summary="{{ e($judgment->summary ?? '') }}" title="View summary">
            <i class="bi bi-chat-dots"></i>
        </button>
    </td>
    <td>{{ $judgment->judgment_date ?? $judgment->delivery_date ?? $judgment->judgment_date }}</td>
    <td>
        <a href="{{ route('admin.judgments.edit',$judgment->id) }}" class="btn btn-sm btn-warning">Edit</a>
        <form action="{{ route('admin.judgments.destroy',$judgment->id) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Delete</button>
        </form>
    </td>
    </tr>
    
@endforeach
</table>

<!-- Summary Modal -->
<div class="modal fade" id="judgmentSummaryModal" tabindex="-1" aria-labelledby="judgmentSummaryLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="judgmentSummaryLabel">Judgment Summary</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 id="judgmentSummaryTitle" class="mb-2"></h5>
                <div id="judgmentSummaryBody"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
        var summaryModal = new bootstrap.Modal(document.getElementById('judgmentSummaryModal'));
        document.querySelectorAll('.show-summary').forEach(function(btn){
                btn.addEventListener('click', function(){
                        var title = this.getAttribute('data-title') || '';
                        var summary = this.getAttribute('data-summary') || 'No summary available.';
                        document.getElementById('judgmentSummaryTitle').textContent = title;
                        document.getElementById('judgmentSummaryBody').innerHTML = '<p>' + summary.replace(/\n/g, '<br>') + '</p>';
                        summaryModal.show();
                });
        });
});
</script>
@endsection
@endsection
