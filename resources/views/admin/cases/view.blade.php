@extends('layouts.admin')

@section('content')

<a href="{{ route('admin.cases.index') }}" class="btn btn-secondary mb-5">Back</a>
<h3>Case Details</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<table class="table table-bordered">
    <tr><th>ID</th><td>{{ $case->id }}</td></tr>
    <tr><th>Case Title</th><td>{{ $case->title }}</td></tr>
    <tr><th>Description</th><td>{{ $case->description }}</td></tr>
    <tr><th>Status</th><td>{{ $case->status }}</td></tr>
    <tr><th>Created At</th><td>{{ $case->created_at }}</td></tr>
</table>

<div class="mb-3">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal1">
        Add Party
    </button>

    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addHearingModal2">
        Add Hearing
    </button>

    <a href="{{ route('admin.case.judgement.create', Crypt::encrypt($case->id)) }}" class="btn btn-warning">
        Add Judgement
    </a>
</div>


<div class="container p-5">
    <h2>Case {{ strtoupper($case->title) }} : Parties</h2>

    <table class="table table-bordered">
        @foreach ($parties as $type => $items)
            <tr>
                <th colspan="2" class="bg-dark text-white text-center">{{ strtoupper($type) }}</th>
            </tr>

            @forelse ($items as $p)
                <tr>
                    <td width="200"><strong>Name</strong></td>
                    <td>{{ $p->party_name }}</td>
                </tr>
            @empty
                <tr><td colspan="2" class="text-center text-muted">No {{ $type }} added</td></tr>
            @endforelse
        @endforeach
    </table>

    <h4 class="mt-4">Hearing Details</h4>

    @forelse ($hearings as $hearing)
        <pre style="background: #f8f9fa; padding:15px; border-radius:8px; border:1px solid #ddd;">
━━━━━━━━━━━━━━━━━━ HEARING RECORD ━━━━━━━━━━━━━━━━━━
📅 Date        : {{ \Carbon\Carbon::parse($hearing->hearing_date)->format('d M Y h:i A') }}
⚖ Status      : {{ $hearing->is_next ? 'Next Hearing' : 'Completed' }}
📝 Notes       : {{ $hearing->notes ?: 'No additional notes' }}
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
        </pre>
    @empty
        <p>No hearings available.</p>
    @endforelse
</div>


<!-- MODAL: ADD PARTY -->
<div class="modal fade" id="exampleModal1" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add New Party for: <b>{{ $case->title }}</b></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form method="POST" action="{{ route('admin.party.store', $case->id) }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Party Name</label>
                        <input type="text" name="pName" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Party Type</label>
                        <select name="partyType" class="form-control" required>
                            <option value="" disabled selected>-- Select Party Type --</option>
                            <option value="petitioner">Petitioner</option>
                            <option value="respondent">Respondent</option>
                        </select>
                    </div>

                    <button class="btn btn-primary">Create Party</button>
                </form>
            </div>

        </div>
    </div>
</div>


<!-- MODAL: ADD HEARING -->
<div class="modal fade" id="addHearingModal2" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add Hearing for <b>{{ $case->title }}</b></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form action="{{ route('admin.hearing.store', Crypt::encrypt($case->id)) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Hearing Date</label>
                        <input type="datetime-local" name="hearing_date" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control"></textarea>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_next" value="1">
                        <label class="form-check-label">Mark as Next Hearing</label>
                    </div>

                    <button class="btn btn-primary">Add Hearing</button>
                </form>
            </div>

        </div>
    </div>
</div>

@endsection
