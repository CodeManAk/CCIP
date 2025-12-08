@extends('layouts.admin')

@section('content')
<a href="{{ route('admin.cases.index') }}" class="btn btn-secondary mb-3">⬅ Back</a>
<div class="container col-md-6">

{{-- PARTY DETAILS --}}
<div class="card shadow border-0 mb-4">
    <div class="card-header bg-info text-white">
        <h4 class="mb-0">Party Details</h4>
    </div>
    <div class="card-body">
        <ul class="list-group">
            <li class="list-group-item"><strong>Party Name:</strong> {{ $party->party_name }}</li>
            <li class="list-group-item"><strong>Party Type:</strong> {{ ucfirst($party->party_type) }}</li>
        </ul>
    </div>
</div>

{{-- CASE DETAILS --}}
<div class="card shadow border-0 mb-4">
    <div class="card-header bg-dark text-white">
        <h4 class="mb-0">Case Details</h4>
    </div>
    <div class="card-body">
        <ul class="list-group">
            <li class="list-group-item"><strong>Case Number:</strong> {{ $party->case->case_number }}</li>
            <li class="list-group-item"><strong>Title:</strong> {{ $party->case->title }}</li>
            <li class="list-group-item"><strong>Case Type:</strong> {{ $party->case->caseType->type_name ?? 'N/A' }}</li>
            <li class="list-group-item"><strong>Year:</strong> {{ $party->case->year }}</li>

            <li class="list-group-item"><strong>Court:</strong>
                @forelse($party->case->judges as $judge)
                    {{ $judge->court->court_name ?? ($judge->pivot->court->court_name ?? 'N/A') }}@if(!$loop->last), @endif
                @empty
                    <span class="text-muted">No court assigned</span>
                @endforelse
            </li>

            <li class="list-group-item"><strong>Judges:</strong>
                @forelse($party->case->judges as $judge)
                    {{ $judge->name }}@if(!$loop->last), @endif
                @empty
                    <span class="text-muted">No judge assigned</span>
                @endforelse
            </li>
        </ul>
    </div>
</div>

{{-- PARTIES --}}
<div class="card shadow border-0 mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Parties</h5>
    </div>

    <div class="card-body">
        <div class="row">

            {{-- Petitioner --}}
            <div class="col-md-6">
                <h6 class="fw-bold">Petitioner</h6>
                <ul class="list-group">
                    @php $petitioners = $party->case->parties->where('party_type', 'petitioner'); @endphp

                    @forelse($petitioners as $p)
                        <li class="list-group-item d-flex justify-content-between">
                            {{ $p->party_name }}
                            <a href="{{ route('admin.parties.show', $p->id) }}" class="btn btn-sm btn-outline-dark">View</a>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">No petitioner found</li>
                    @endforelse
                </ul>
            </div>

            {{-- Respondent --}}
            <div class="col-md-6">
                <h6 class="fw-bold">Respondent</h6>
                <ul class="list-group">
                    @php $respondents = $party->case->parties->where('party_type', 'respondent'); @endphp

                    @forelse($respondents as $r)
                        <li class="list-group-item d-flex justify-content-between">
                            {{ $r->party_name }}
                            <a href="{{ route('admin.parties.show', $r->id) }}" class="btn btn-sm btn-primary">View</a>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">No respondent found</li>
                    @endforelse
                </ul>
            </div>

        </div>
    </div>
</div>

{{-- HEARINGS --}}
<div class="card shadow border-0 mb-4">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Hearings</h5>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Notes</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody id="hearingTable">
                @foreach($party->case->hearings as $index => $hearing)
                    <tr class="hearing-row {{ $index > 0 ? 'd-none extra-hearing' : '' }}">
                        <td>{{ $hearing->hearing_date }}</td>
                        <td>{{ $hearing->notes }}</td>
                        <td>
                            <span class="badge {{ $hearing->is_next ? 'bg-warning text-dark' : 'bg-secondary' }}">
                                {{ $hearing->is_next ? 'Next Hearing' : 'Completed' }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if($party->case->hearings->count() > 1)
        <div class="text-center mt-3">
            <button id="toggleHearings" class="btn btn-outline-primary btn-sm">
                Show More Hearings
            </button>
        </div>
        @endif

    </div>
</div>

</div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    let expanded = false;

    $("#toggleHearings").click(function () {

        if (!expanded) {
            $(".extra-hearing").removeClass("d-none").slideDown(300);
            $(this).text("Show Less Hearings");
        } else {
            $(".extra-hearing").slideUp(300, function () {
                $(this).addClass("d-none");
            });
            $(this).text("Show More Hearings");
        }

        expanded = !expanded;
    });
});
</script>
@endsection
