
@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-envelope-paper text-primary me-2"></i>Client Inquiries</h3>
    
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3">Client Name</th>
                        <th class="py-3">Subject</th>
                        <th class="py-3 text-center">Date</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3 text-end px-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $msg)
                    <tr>
                        <td class="px-4 py-3 fw-bold">{{ $msg->user->name }}</td>
                        <td>{{ $msg->subject }}</td>
                        <td class="text-center small text-muted">{{ $msg->created_at->format('d M, Y') }}</td>
                        <td class="text-center">
                            <span class="badge {{ $msg->is_replied ? 'bg-success' : 'bg-warning' }} rounded-pill px-3">
                                {{ $msg->is_replied ? 'Replied' : 'Pending' }}
                            </span>
                        </td>
                        <td class="text-end px-4">
                            <a href="{{ route('admin.messages.show', $msg->id) }}" class="btn btn-sm btn-outline-primary">View & Reply</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-5">No messages from clients yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection