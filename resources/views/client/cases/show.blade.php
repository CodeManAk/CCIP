@extends('client.layout')

@section('content')
<div class="container py-3">

    <h3 class="fw-bold mb-3">📄 Case Details</h3>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">
            Case Information
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr><th>Case Number:</th><td>{{ $case->case_number }}</td></tr>
                <tr><th>Title:</th><td>{{ $case->title }}</td></tr>
                <tr><th>Case Type:</th><td>{{ $case->caseType->type_name ?? 'N/A' }}</td></tr>
                <tr><th>Filed Date:</th><td>{{ $case->filing_date }}</td></tr>
                <tr><th>Status:</th>
                    <td>
                        <span class="badge {{ $case->status == 'Open' ? 'bg-success' : 'bg-danger' }}">
                            {{ $case->status }}
                        </span>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Hearings Section -->
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white fw-bold">
            Hearings History  
        </div>

        <div class="card-body">
            @if($case->hearings->count() > 0)

            <button class="btn btn-outline-dark mb-3" id="toggleAll">Expand All</button>

            <table class="table table-bordered table-hover" id="hearingTable">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Notes</th>
                        <th>Next Hearing?</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach($case->hearings as $index => $hearing)
                    <tr class="hearing-row {{ !$loop->last ? 'hidden-row' : 'latest' }}">
                        <td>{{ $index + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($hearing->hearing_date)->format('d M, Y') }}</td>
                        <td>{{ $hearing->notes ?? '—' }}</td>
                        <td>{{ $hearing->is_next ? '✔ Yes' : '❌ No' }}</td>
                        <td>
                            @if(!$loop->last)
                            <button class="btn btn-sm btn-light border toggle-btn">
                                <span class="arrow">▼</span>
                            </button>
                            @else
                            <span class="badge bg-warning">Latest</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach

                </tbody>
            </table>
            @else
            <div class="alert alert-warning text-center">
                ⚠ No hearings recorded yet.
            </div>
            @endif
        </div>
    </div>

    <a href="{{ route('client.cases.index') }}" class="btn btn-secondary mt-4">
        ← Back to Cases
    </a>
</div>

{{-- JS --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
    .hidden-row { 
        display: none; 
        transition: all 0.4s ease;
    }

    .latest { 
        background: #e6ffe6; 
        font-weight: bold;
    }

    .hearing-row:hover {
        background: #f7f9ff;
        transition: 0.3s;
    }

    .arrow {
        font-size: 14px;
        transition: transform .3s ease;
    }

    .rotated {
        transform: rotate(180deg);
    }
</style>

<script>
$(document).ready(function () {

    $(".toggle-btn").click(function () {
        let row = $(this).closest("tr");
        let arrow = $(this).find(".arrow");

        if (row.is(":visible")) {
            row.slideUp(300);
            arrow.removeClass("rotated");
        } else {
            row.slideDown(300);
            arrow.addClass("rotated");

            // Smooth scroll to newly opened row
            $('html, body').animate({
                scrollTop: row.offset().top - 100
            }, 400);
        }
    });

    // Expand/Collapse All Button
    $("#toggleAll").click(function () {
        let hiddenExists = $(".hidden-row:hidden").length > 0;

        if (hiddenExists) {
            $(".hidden-row").slideDown(400);
            $(".arrow").addClass("rotated");
            $(this).text("Collapse All");
        } else {
            $(".hidden-row").slideUp(400);
            $(".arrow").removeClass("rotated");
            $(this).text("Expand All");
        }
    });

});
</script>

@endsection
