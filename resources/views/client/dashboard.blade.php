@extends('client.layout')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 text-center rounded-4">
                <img src="https://ui-avatars.com/api/?name={{ optional(Auth::user())->name ?? session('client_name') ?? ($client->name ?? '') }}" class="rounded-circle mx-auto mb-3" width="80">
                <h6 class="fw-bold">{{ optional(Auth::user())->name ?? session('client_name') ?? ($client->name ?? '') }}</h6>
                <p class="small text-muted">{{ optional(Auth::user())->email ?? ($client->email ?? '') }}</p>
                <hr>
                <button class="btn btn-sm btn-outline-dark w-100 mb-2">Message Admin</button>
            </div>
            
            <div class="card border-0 shadow-sm mt-4 rounded-4 p-3">
                <h6 class="fw-bold">Notifications</h6>
                <div class="list-group list-group-flush">
                    @foreach($notifications as $n)
                    <div class="list-group-item px-0 py-2 border-0">
                        <small class="{{ $n->is_read ? 'text-muted' : 'fw-bold' }}">{{ $n->message }}</small>
                        <br><small class="text-muted" style="font-size: 10px;">{{ $n->created_at->diffForHumans() }}</small>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <h4 class="fw-bold mb-4">My Legal Dashboard</h4>
            
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3 text-primary">Active Cases</h6>
                    <table class="table align-middle">
                        <thead>
                            <tr class="small text-uppercase">
                                <th>Case Details</th>
                                <th>Next Hearing</th>
                                <th>Judgment</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($myCases as $case)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $case->case_number }}</div>
                                    <div class="small text-muted">{{ $case->title }}</div>
                                </td>
                                <td>{{ $case->hearings->last()->hearing_date ?? 'N/A' }}</td>
                                <td>
                                    @if($case->judgment)
                                        <a href="{{ asset('storage/'.$case->judgment->pdf) }}" class="btn btn-sm btn-danger"><i class="bi bi-file-pdf"></i> PDF</a>
                                    @else
                                        <span class="badge bg-light text-dark">Pending</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="contactAdminModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-chat-dots me-2"></i>Contact Legal Admin</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="sendMessageForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Message Subject</label>
                        <input type="text" name="subject" class="form-control rounded-3" placeholder="e.g., Query about Case #102" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Describe your issue</label>
                        <textarea name="message" class="form-control rounded-3" rows="5" placeholder="Write your message here..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4" id="sendMsgBtn">Send Message</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$('#sendMessageForm').on('submit', function(e) {
    e.preventDefault();
    let btn = $('#sendMsgBtn');
    btn.prop('disabled', true).text('Sending...');

    $.ajax({
        url: "{{ route('client.messages.store') }}", // Client side route
        method: "POST",
        data: $(this).serialize(),
        success: function(res) {
            alert('Your message has been sent to the Admin!');
            $('#contactAdminModal').modal('hide');
            btn.prop('disabled', false).text('Send Message');
            $('#sendMessageForm')[0].reset();
        },
        error: function() {
            alert('Something went wrong!');
            btn.prop('disabled', false).text('Send Message');
        }
    });
});
</script>
@endsection