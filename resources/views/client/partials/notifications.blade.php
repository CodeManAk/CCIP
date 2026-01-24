<div class="notification-box p-3 bg-white rounded-4 shadow-sm">
    <h6 class="fw-bold d-flex justify-content-between">
        Notifications
        @if($notifications->where('is_read', false)->count() > 0)
            <span class="badge bg-danger rounded-pill" style="font-size: 10px;">New</span>
        @endif
    </h6>
    <div class="mt-3 overflow-auto" style="max-height: 300px;">
        @forelse($notifications as $notif)
            <div class="p-2 mb-2 rounded-3 {{ $notif->is_read ? 'bg-light' : 'border-start border-4 border-primary bg-blue-50' }}" style="font-size: 13px;">
                <p class="mb-1 text-dark">{{ $notif->message }}</p>
                <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ $notif->created_at->diffForHumans() }}</small>
            </div>
        @empty
            <p class="text-center text-muted small py-3">No new updates.</p>
        @endforelse
    </div>
</div>