@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-envelope-open"></i> Message Details</h3>
    
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <div class="mb-4">
                <h5 class="fw-bold">{{ $message->subject }}</h5>
                <p class="text-muted">
                    From: <strong>{{ $message->user->name }}</strong> ({{ $message->user->email }})
                    <br>
                    Date: {{ $message->created_at->format('M d, Y H:i') }}
                </p>
            </div>

            <div class="bg-light p-3 rounded mb-4">
                <h6 class="fw-bold">Message:</h6>
                <p>{{ $message->message }}</p>
            </div>

            @if($message->is_replied)
                <div class="bg-success bg-opacity-10 p-3 rounded mb-4 border border-success">
                    <h6 class="fw-bold text-success">Your Reply:</h6>
                    <p>{{ $message->reply_message }}</p>
                    <small class="text-muted">Replied on: {{ $message->updated_at->format('M d, Y H:i') }}</small>
                </div>
            @else
                <form action="{{ route('admin.messages.reply', $message->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Send Reply</label>
                        <textarea name="reply_message" class="form-control" rows="4" required placeholder="Write your reply here..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-send"></i> Send Reply
                    </button>
                    <a href="{{ route('admin.messages.index') }}" class="btn btn-secondary">Back</a>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
