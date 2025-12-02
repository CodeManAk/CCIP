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
            <tr>
                <th>Case Title</th>
                <td>{{ $case->title }}</td>
            </tr>
            <tr>
                <th>Description</th>
                <td>{{ $case->description }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ $case->status }}</td>
            </tr>
            <tr>
                <th>Created At</th>
                <td>{{ $case->created_at }}</td>
            </tr>
        </table>
        <div class="mb-3">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal1">
                {{-- {{ route('admin.party.create', Crypt::encrypt($case->id)) }} --}}
                Add Party
            </button>
            <button type="button" class="btn btn-success " data-bs-toggle="modal" data-bs-target="#exampleModalToggle">
                {{-- {{ route('admin.party.create', Crypt::encrypt($case->id)) }} --}}
                Add Hearing & Notes
            </button>
            {{-- <a href="{{ route('admin.case.hearing.create', Crypt::encrypt($case->id)) }}"
                class="btn btn-success btn-sm">
                Add Hearing
            </a> --}}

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

                        {{-- Loop through main array --}}
                        @foreach ($parties as $type => $items)

                            <tr class="">
                                <th colspan="2" class="bg-dark text-white text-center pt-3 justify-text-center">
                                    {{ strtoupper($type) }}
                                </th>
                            </tr>

                            @forelse ($items as $p)
                                <tr>
                                    <td width="200"><b>Name</b></td>
                                    <td>{{ $p->party_name }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">No {{ $type }} added</td>
                                </tr>
                            @endforelse

                        @endforeach

                    </table>

                    <h4 class="mt-4">Hearing Details</h4>

                    @forelse ($hearings as $hearing)
<pre style="
    background: #ffffff;
    padding:18px;
    border-radius:10px;
    border:1px solid #cfcfcf;
    font-size:15px;
    line-height:1.6;
    white-space:pre-wrap;
">
━━━━━━━━━━━━━━━━━━ HEARING RECORD ━━━━━━━━━━━━━━━━━━
📌 Hearing No. : {{ $hearings->count() - $loop->index }}
📅 Date        : {{ \Carbon\Carbon::parse($hearing->hearing_date)->format('d M Y') }}
🕒 Time        : {{ \Carbon\Carbon::parse($hearing->hearing_date)->format('h:i A') }}
⚖ Status      : {{ $hearing->is_next ? 'Next Hearing' : 'Past Hearing' }}

📝 Notes :
{{ $hearing->notes ?: 'No notes available.' }}
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
</pre>
@empty
<p class="text-muted">No hearings available.</p>
@endforelse



                </div>
            </div>


        </div>
        <!-- Vertically centered scrollable modal for add party-->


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

        <!-- Vertically centered scrollable modal for add hearing-->
        {{-- <div class="modal fade" id="addHearingModal2" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Add Hearing for: <b>{{ $case->title }}</b></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <form action="{{ route('admin.hearing.create', Crypt::encrypt($case->id)) }}" method="POST">
                            @csrf

                            <!-- Hearing Date -->
                            <div class="mb-3">
                                <label for="hearing_date" class="form-label">Hearing Date</label>
                                <input type="datetime-local" class="form-control" name="hearing_date"
                                    value="{{ old('hearing_date', date('Y-m-d\TH:i')) }}" required>
                            </div>

                            <!-- Notes -->
                            <div class="mb-3">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control" name="notes" rows="3"></textarea>
                            </div>

                            <!-- Switch for Next Hearing -->
                            <div class="mb-3 form-check form-switch">
                                <input class="form-check-input " type="checkbox" id="is_next" name="is_next" value="1">
                                <label class="form-check-label " for="is_next">Mark as Next Hearing</label>
                            </div>

                            <button class="btn btn-primary mt-2 ">Add Hearing</button>
                        </form>
                    </div>

                </div>
            </div>
        </div> --}}

{{-- model temp --}}
        {{-- <div class="modal fade" id="oldHearingModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Add Hearing Note (Previous Hearing)</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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

                </div>
            </div>
        </div> --}}
        {{-- <div class="modal fade" id="newHearingModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Add New Hearing for <b>{{ $case->title }}</b></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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

                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="is_next" name="is_next" value="1">
                                <label class="form-check-label" for="is_next">Mark as Next Hearing</label>
                            </div>

                            <button class="btn btn-success">Add New Hearing</button>
                        </form>
                    </div>

                </div>
            </div>
        </div> --}}








        <div class="modal fade" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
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
        <button class="btn btn-primary" data-bs-target="#exampleModalToggle2" data-bs-toggle="modal" data-bs-dismiss="modal">Add New Hearing</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="exampleModalToggle2" aria-hidden="true" aria-labelledby="exampleModalToggleLabel2" tabindex="-1">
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
        <button class="btn btn-primary" data-bs-target="#exampleModalToggle" data-bs-toggle="modal" data-bs-dismiss="modal">Add Notes </button>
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
