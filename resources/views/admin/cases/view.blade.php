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
    <div class="container col-md-8 ms-0">
        <table class="table table-bordered ">
            <tr>
                <th width="200">ID</th>
                <td>{{ $case->id }}</td>
            </tr>
            <tr>
                <th width="200">Case Title</th>
                <td>{{ $case->title }}</td>
            </tr>
            <tr>
                <th width="200">Description</th>
                <td>{{ $case->description }}</td>
            </tr>
            <tr>
                <th width="200">Status</th>
                <td>{{ $case->status }}</td>
            </tr>
            <tr>
                <th width="200">Created At</th>
                <td>{{ $case->created_at }}</td>
            </tr>
        </table>
    </div>
    <div>
        <h4>Court & Judges</h4>

        <p><strong>Court:</strong>
            @if($case->judges->count())
                {{ $case->judges->first()->court->name ?? 'N/A' }}
            @else
                N/A
            @endif
        </p>

        <p><strong>Judges Assigned:</strong></p>
        <ul>
            @forelse($case->judges as $judge)
                <li>{{ $judge->name }}</li>
            @empty
                <li>No judges assigned.</li>
            @endforelse
        </ul>
    </div>


    <div class="mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal1">
            Add Party
        </button>

        <button type="button" class="btn btn-success " data-bs-toggle="modal" data-bs-target="#exampleModalToggle">
            Add Hearing & Notes
        </button>

        <a href="{{ route('admin.case.judgement.create', Crypt::encrypt($case->id)) }}" class="btn btn-warning ">
            Add Judgement
        </a>
    </div>

    <div class="container p-5">
        <div class="row justify-content-center align-items-center">
            <div class="col-md-8">

                {{-- PARTIES --}}
                <h2>Case {{ strtoupper($case->title) }} : Parties</h2>

                <table class="table table-bordered">

                    @foreach ($parties as $type => $items)
                        <tr>
                            <th colspan="4" class="bg-dark text-white text-center pt-3">
                                {{ strtoupper($type) }}
                            </th>
                        </tr>

                        @forelse ($items as $p)
                            <tr>
                                <td width="200"><b>Name</b></td>
                                <td>{{ $p->party_name }}</td>
                                <td width="50">

                                    <button class="btn btn-outline-warning btn-sm edit-party-btn" data-id="{{ $p->id }}">
                                        Edit
                                    </button>
                                </td>
                                <td width="50">
                                    <form action="{{ route('admin.cases.parties.destroy', ['party' => $p->id]) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this party?');">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-outline-danger btn-sm hearing-btn text-black" type="submit">
                                            delete
                                        </button>
                                    </form>


                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">No {{ $type }} added</td>
                            </tr>
                        @endforelse
                    @endforeach

                </table>
                <h4 class="mt-4">Court</h4>

                @if($case->court)
                    <p>{{ $case->court->name }} ({{ $case->court->type }})</p>
                @else
                    <p class="text-muted">No court assigned to this case.</p>
                @endif


                {{-- HEARINGS --}}
                <h4 class="mt-4">Hearing Details</h4>

                @if ($hearings->count())
                    <div class="mb-3">
                        @foreach ($hearings as $hearing)
                            <button class="btn btn-outline-primary btn-sm hearing-btn" data-target="hearing-{{ $loop->index }}">
                                Hearing {{ $hearings->count() - $loop->index }}
                            </button>
                        @endforeach
                    </div>

                    @foreach ($hearings as $hearing)
                        <div id="hearing-{{ $loop->index }}" class="hearing-box {{ $loop->first ? '' : 'd-none' }}"
                            style="background:#fff; padding:18px; border-radius:10px; border:1px solid #cfcfcf; font-size:15px; line-height:1.6;">
                            <strong class="d-block mb-2" style="font-size:16px;">
                                ━━━ HEARING RECORD ━━━
                            </strong>

                            <p><strong>📌 Hearing No.:</strong> {{ $hearings->count() - $loop->index }}</p>
                            <p><strong>📅 Date:</strong> {{ \Carbon\Carbon::parse($hearing->hearing_date)->format('d M Y') }}</p>
                            <p><strong>🕒 Time:</strong> {{ \Carbon\Carbon::parse($hearing->hearing_date)->format('h:i A') }}</p>
                            <p><strong>⚖ Status:</strong> {{ $hearing->is_next ? 'Next Hearing' : 'Past Hearing' }}</p>

                            <p class="mt-3"><strong>📝 Notes:</strong><br>
                                {{ $hearing->notes ?: 'No notes available.' }}
                            </p>

                            <strong class="d-block mt-2">━━━━━━━━━━━━━━━━━━━━━━━━━━</strong>
                        </div>
                    @endforeach

                @else
                    <p class="text-muted">No hearings available.</p>
                @endif

            </div>
        </div>
    </div>

    {{-- MODALS (UNCHANGED) --}}
    <div class="modal fade" id="editPartyModal">
        <div class="modal-dialog">
            <form method="POST" id="editPartyForm">
                @csrf
                <div class="modal-content">

                    <div class="modal-header bg-warning">
                        <h5 class="modal-title">Edit Party</h5>
                    </div>

                    <div class="modal-body">

                        <input type="hidden" id="edit_party_id">

                        <label>Name</label>
                        <input type="text" class="form-control" name="party_name" id="edit_party_name">

                        <label class="mt-3">Type</label>
                        <select name="party_type" id="edit_party_type" class="form-control">
                            <option value="petitioner">Petitioner</option>
                            <option value="respondent">Respondent</option>
                        </select>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-success" type="submit">Update</button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="modal fade " id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add New Party for :<b>{{ $case->title }}</b></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row justify-content-center align-items-center">
                        <div class="col">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('admin.party.store', $case->id) }}">
                                @csrf

                                <div class="mb-3">
                                    <label for="pName" class="form-label">Party Name</label>
                                    <input type="pName" class="form-control" id="pName" name="pName" required
                                        value="{{ old('pName') }}">
                                </div>

                                <div class="mb-3">
                                    <label for="partyType" class="form-label">Party Type</label>
                                    <select name="partyType" id="partyType" class="form-control" required>
                                        <option value="" disabled>-- Select Party Type --</option>

                                        <option value="petitioner">Petitioner</option>
                                        <option value="respondent">Respondent</option>

                                        </option>

                                    </select>
                                </div>



                                <button type="submit" class="btn btn-primary mt-3">Create Party</button>
                                <a href="{{ route('admin.case.view', Crypt::encrypt($case->id)) }}"
                                    class="btn btn-secondary mt-3">Cancel</a>
                            </form>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
        tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalToggleLabel">Add Notes</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.hearing.old', Crypt::encrypt($case->id)) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" rows="4" required></textarea>
                        </div>

                        <button class="btn btn-primary">Update Old Hearing</button>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" data-bs-target="#exampleModalToggle2" data-bs-toggle="modal"
                        data-bs-dismiss="modal">Add New Hearing</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModalToggle2" aria-hidden="true" aria-labelledby="exampleModalToggleLabel2"
        tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalToggleLabel2">Add New Hearing</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.hearing.new', Crypt::encrypt($case->id)) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Hearing Date</label>
                            <input type="datetime-local" name="hearing_date" class="form-control"
                                value="{{ date('Y-m-d\TH:i') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notes (Required only if old hearing exists)</label>
                            <textarea class="form-control" name="notes" rows="3"></textarea>
                        </div>



                        <button class="btn btn-success">Add New Hearing</button>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" data-bs-target="#exampleModalToggle" data-bs-toggle="modal"
                        data-bs-dismiss="modal">Add Notes </button>
                </div>
            </div>
        </div>
    </div>


@endsection

@section('scripts')
    <script>
        document.querySelectorAll('.edit-party-btn').forEach(btn => {
            btn.addEventListener('click', function () {

                let id = this.getAttribute('data-id');

                // Fetch party details
                fetch('/admin/party/' + id + '/get')
                    .then(res => res.json())
                    .then(data => {

                        // Fill form
                        document.getElementById('edit_party_id').value = data.id;
                        document.getElementById('edit_party_name').value = data.party_name;
                        document.getElementById('edit_party_type').value = data.party_type;

                        // Set form action
                        document.getElementById('editPartyForm').action =
                            '/admin/party/' + data.id + '/update';

                        // Open modal
                        new bootstrap.Modal(document.getElementById('editPartyModal')).show();
                    });
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const buttons = document.querySelectorAll(".hearing-btn");
            const boxes = document.querySelectorAll(".hearing-box");

            buttons.forEach(btn => {
                btn.addEventListener("click", function () {
                    let target = this.getAttribute("data-target");
                    boxes.forEach(b => b.classList.add("d-none"));
                    document.getElementById(target).classList.remove("d-none");
                });
            });
        });
    </script>
@endsection